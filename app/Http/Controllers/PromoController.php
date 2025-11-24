<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        // Kalau request datang dari DataTables (AJAX)
        if ($request->ajax()) {
            $data = Promo::query();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('formatted_discount', function ($row) {
                    if ($row->type === 'rupiah') {
                        return 'Rp ' . number_format($row->discount, 0, ',', '.');
                    }
                    return $row->discount . ' %';
                })
                ->addColumn('action', function ($row) {
                    $edit = route('staff.promo.edit', $row->id);
                    $delete = route('staff.promo.delete', $row->id);
                    return '
                        <div class="d-flex gap-2">
                            <a href="'.$edit.'" class="btn btn-primary">EDIT</a>
                            <form action="'.$delete.'" method="POST" style="display:inline-block;">
                                '.csrf_field().method_field('DELETE').'
                                <button type="submit" class="btn btn-danger" onclick="return confirm(\'Yakin ingin hapus?\')">HAPUS</button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        // Jika bukan AJAX, render Blade biasa
        return view('staff.promo.index');
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code',
            'type'       => 'required|in:percent,rupiah',
            'discount'   => 'required|numeric|min:1',
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Diskon dalam persen tidak boleh lebih dari 100'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 500) {
            return back()->withErrors(['discount' => 'Diskon dalam rupiah minimal Rp 500'])->withInput();
        }

        Promo::create([
            'promo_code' => $request->promo_code,
            'type'       => $request->type,
            'discount'   => $request->discount,
            'activated'  => 1
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil ditambahkan');
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code,' . $id,
            'discount'   => 'required|numeric|min:1',
            'type'       => 'required|in:percent,rupiah',
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Diskon dalam persen tidak boleh lebih dari 100'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 500) {
            return back()->withErrors(['discount' => 'Diskon dalam rupiah minimal Rp 500'])->withInput();
        }

        $promo = Promo::findOrFail($id);
        $promo->update([
            'promo_code' => $request->promo_code,
            'discount'   => $request->discount,
            'type'       => $request->type,
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil diperbarui');
    }

    public function delete($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dihapus');
    }

    public function export()
    {
        $fileName = "data-Promo.xlsx";
        return Excel::download(new PromoExport, $fileName);
    }

    public function datatables()
{
    $promos = Promo::query();

    return DataTables::of($promos)
        ->addIndexColumn()

        // Kolom type biar kelihatan formatnya
        ->addColumn('type_badge', function ($promo) {
            if ($promo->type == 'rupiah') {
                return '<span class="badge bg-primary">Rupiah</span>';
            } else {
                return '<span class="badge bg-info">Persen</span>';
            }
        })

        // Kolom discount biar kelihatan sesuai tipe
        ->addColumn('discount_value', function ($promo) {
            if ($promo->type == 'rupiah') {
                return 'Rp ' . number_format($promo->discount, 0, ',', '.');
            } else {
                return $promo->discount . ' %';
            }
        })

        // Kolom activated pakai badge juga
        ->addColumn('activated_badge', function ($promo) {
            if ($promo->activated) {
                return '<span class="badge bg-success">Aktif</span>';
            } else {
                return '<span class="badge bg-danger">Non aktif</span>';
            }
        })

        // Kolom action (edit, hapus, nonaktifkan)
        ->addColumn('action', function ($promo) {
            $btnEdit = '<a href="' . route('staff.promo.edit', $promo->id) . '" class="btn btn-primary me-2">Edit</a>';

            $btnDelete = '<form action="' . route('staff.promo.delete', $promo->id) . '" method="POST" style="display:inline-block;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger me-2" onclick="return confirm(\'Yakin mau hapus promo ini?\')">Hapus</button>
                          </form>';

            $btnNonaktif = '';
            if ($promo->activated) {
                $btnNonaktif = '<form action="' . route('staff.promo.update', $promo->id) . '" method="POST" style="display:inline-block;">
                            ' . csrf_field() . method_field('PUT') . '
                            <input type="hidden" name="activated" value="0">
                            <button type="submit" class="btn btn-warning me-2">Nonaktifkan</button>
                          </form>';
            }

            return '<div class="d-flex justify-content-center align-items-center gap-2">' 
                    . $btnEdit . $btnNonaktif . $btnDelete . 
                   '</div>';
        })

        ->rawColumns(['type_badge', 'discount_value', 'activated_badge', 'action'])
        ->make(true);
}


}
