<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'first_name'    => 'required|min:3',
            'last_name'     => 'required|min:3',
            'email'         => 'required|email:dns',
            'password'      => 'required|min:8'
        ],[
            'first_name.required' => 'Nama depan harus diisi.',
            'first_name.min'      => 'Nama depan harus terdiri dari minimal 3 karakter.',
            'last_name.required'  => 'Nama belakang harus diisi.',
            'last_name.min'       => 'Nama belakang harus terdiri dari minimal 3 karakter.',
            'email.required'      => 'Email harus diisi.',
            'email.email'         => 'Format email tidak valid.',
            'password.required'   => 'Password harus diisi.',
            'password.min'        => 'Password harus terdiri dari minimal 8 karakter.',
        ]);

        $createData = User::create([
            'name'     => $request->first_name . ' ' . $request->last_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('sucsess','Berhasil membuat akun, silahkan login');
        }else{
            return redirect()->route('signup')->with('failed', 'Gagal memproses data!, silahkan coba lagi');

        }

    }

    public function loginAuth(request $request)
{
    $request->validate([
        'email' => 'required',
        'password' => 'required',
    ],[
        'email.required' => 'email harus diisi',
        'password.required' => 'password harus diisi',
    ]);

    $data = $request->only(['email', 'password']);

        if (Auth::attempt($data))
        if (Auth::user()->role == 'admin'){
            return redirect()->route('admin.dashboard')->with('success',
            'Berhasil login!');
        } elseif (Auth::user()->role == 'staff') {
            return redirect()->route('staff.dashboard')->with('success', 'berhasil login');
        }
        else {
            return redirect()->route('home')->with('success', 'berhasil login!');
        } else {
            return redirect()->back()->with('error','gagal! pastikan email dan password benar');
        }
}

public function logout()
{
    Auth::logout();
    return redirect()->route('home')->with('logout', 'Anda telah logout!
    Silahkan login kembali untuk akses lengkap');
}


  public function index()
    {
        $users = User::whereIn('role', ['admin', 'staff'])->get();
        return view('admin.staff.staff1', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.staff2');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => hash::make($request->password),
            'role' => 'staff'
        ]);
        if ($createData) {
            return redirect()->route('admin.users.staff1')->with('success', 'Berhasil Menambah Data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $users = User::find($id);
        return view('admin.staff.staff3', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi'
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.staff1')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.staff1')->with('success', 'Berhasil hapus data');
    }

        public function export()
    {
        //nama file yang akna di download
        // ekstensi antara xlsx/ccv
        $fileName = "data-Staff.xlsx";
        //proses download
        return Excel::download(new UserExport, $fileName);
    }

         public function trash()
    {
        $staffTrash = User::onlyTrashed()->get();
        return view('admin.staff.trash', compact('staffTrash'));


    }

     public function restore($id)
    {
        $staff = User::onlyTrashed()->find($id);
        $staff->restore();
        return redirect()->route('admin.staff.index')->with('success','Berhasil Mengembalikan data!');
    }

    public function deletePermanent ($id)
    {
        $staff = User::onlyTrashed()->find($id);
        $staff ->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

    public function datatables()
    {
        $users = User::whereIn('role', ['admin', 'staff'])->get();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('role_badge', function ($user) {
                if ($user->role == 'admin') {
                    return '<span class="badge badge-primary">Admin</span>';
                } elseif ($user->role == 'staff') {
                    return '<span class="badge badge-success">Staff</span>';
                }
                return '';
            })
            ->addColumn('action', function ($user) {
                $btnEdit = '<a href="' . route('admin.users.staff3', $user->id) . '" class="btn btn-secondary me-2">Edit</a>';
                $btnDelete = '
                    <form action="' . route('admin.users.dstaf', $user->id) . '" method="POST">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['role_badge', 'action'])
            ->make(true);
    }
}
