<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function register()
    {
        return view('auth.register');    
    }
    public function registerPost(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'username.required' => 'Username harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password harus memiliki minimal 6 karakter.',
        ]);
        $user = new UserModel;

        $user->username = $request->username;
        
        $user->password = Hash::make($request->password);

        $user->levell = 'user';
        $user->email = $request->email;
        $user->save();

        // return back()->with('success', 'Register successfully');
        // return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
        return redirect()->route('register')->with('success', 'Registrasi berhasil. Apakah Anda ingin login sekarang?');
    }


    public function login()
    {
        return view('auth.login');
    }

    public function postlogin(Request $request)
    {
        $request->validate([
            'username' => 'required', // Validasi jika username harus diisi
            'password' => 'required', // Validasi jika password harus diisi
        ], [
            'username.required' => 'Username harus diisi.', // Pesan kesalahan untuk username
            'password.required' => 'Password harus diisi.', // Pesan kesalahan untuk password
        ]);

        $levell = UserModel::where('username', $request->username)->get();
        foreach ($levell as $lev) {
            $level = $lev->levell;
        }

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            if ($level == 'user') {
                return redirect('/user/home')->with('success', 'Login Success');
            } elseif ($level != 'user') {
                return redirect('/admin/dashboard')->with('success', 'Login Success');
            }
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
