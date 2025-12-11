<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{

    // REGISTER

    public function register(Request $request)
    {
        session()->flash('open_signup', true);

        $validator = Validator::make($request->all(), [
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8'
        ], [
            'email.required' => 'email wajib diisi',
            'email.email' => 'email tidak valid',
            'email.unique' => 'email sudah terdaftar',
            'password.required' => 'password wajib di isi',
            'password.min' => 'password minimal 8 karakter'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'register')
                ->withInput()
                ->with('open_signup', true);
        }

        // Registrasi user
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createData) {
            return redirect()->route('auth')
                ->with('success', 'Berhasil membuat akun, silahkan login')
                ->with('open_login', true);
        }

        return redirect()->route('auth')
            ->with('failed', 'Gagal memproses data, silahkan coba lagi')
            ->with('open_signup', true);
    }


    // LOGIN

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required|min:8'
        ], [
            'email.required' => 'email wajib diisi',
            'email.email' => 'email wajib berformat valid',
            'password.required' => 'password wajib diisi',
        ]);

        // Cek user termasuk yg soft delete
        $user = User::withTrashed()->where('email', $request->email)->first();

        // Cek jika user ditemukan
        if ($user) {

            // Cek soft delete
            if ($user->trashed()) {
                return back()->with('error', 'Akun Anda telah dihapus. Hubungi admin untuk mengembalikannya.')->with('open_login', true);
            }

            //Cek jika diblokir
            if ($user->is_blocked) {
                return back()->with('error', 'Akun Anda telah diblokir oleh admin.')->with('open_login', true);
            }
        }

        // Lanjut cek Auth
        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            }

            if (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login');
            }

            return redirect()->route('savingGoals.index')->with('success', 'Berhasil login');
        }

        return back() ->with('error', 'Email atau password salah.') ->with('open_login', true);
    }

    // LOGOUT

    public function logout()
    {
        Auth::logout();

        return redirect()->route('index')
            ->with('success', 'Berhasil logout');
    }
}
