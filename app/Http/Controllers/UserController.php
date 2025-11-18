<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use App\Exports\UserExport;

use Maatwebsite\Excel\Facades\Excel;


class UserController extends Controller
{
    public function store(Request $request)
    {
        //

        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',

            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ],[
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
        ]);

        $createUser = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,

            'password' => hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createUser) {
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun! silahkan login');
        }else{
             return redirect()->back()->with('error', 'gagal! silahkan coba lagi');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);

        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            // $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Login berhasil dilakukan!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.promos.index')
                    ->with('success', 'Login berhasil dilakukan!');
            } else {
                return redirect()->route('home')
                    ->with('success', 'Login berhasil dilakukan!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal login! coba lagi');
        }
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silahkan login kembali untuk akses lenkap');
    }

      public function index()
    {
        //mengambil data dari modelnya
        //all mengambil semua data di model table cinemas
        $users = User::all();
        //mengirim data ke blade -> compact ('nama variable')
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    // simpan petugas baru
    public function storeAdmin(Request $request) {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin'
        ]);

        return redirect()->route('admin.users.index')->with('success','Admin berhasil ditambahkan');
 }

        public function edit($id)
    {
        //id ngambil data ke id routenya
        //find mencari data cinema yang id nya sesuai dengan isi $id
        $user =User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $users, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'email.required' => 'Email harus diisi',
            'password' => 'password harus diisi',
        ]);

        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);

        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhsil mengubah data!');
        } else{
            return redirect()->back()->with('Failed', 'Gagal! silahkan coba lagi');
        }
    }

      public function destroy(User $user, $id)
    {
        $deleteData = User::where('id', $id)->delete();
        if($deleteData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus Data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan coba lagi');
        }
    }

     public function exportExcel()
    {
        $fileName = 'data-user.xlsx';
        return Excel::download(new UserExport, $fileName);
    }



}
