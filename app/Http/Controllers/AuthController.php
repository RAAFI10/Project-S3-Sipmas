<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     public function username()
    {
        return 'username';
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Find user by email
        $user = User::where('email', $credentials['email'])->first();

        // Verify password
        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            $role = $user->role;
            if ($role === 'admin') return redirect()->route('admin.dashboard');
            if ($role === 'petugas') return redirect()->route('petugas.dashboard');
            return redirect()->route('masyarakat.dashboard');
        }

        return back()->withErrors(['login' => 'Email atau password salah'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:60|unique:user,email',
            'password' => 'required|string|confirmed|min:6',
        ]);

        User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => $data['password'],  // Let the model's setPasswordAttribute hash it
            'role' => 'masyarakat',
        ]);

        return redirect()->route('login')->with('success','Akun berhasil dibuat. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success','Anda berhasil logout');
    }
}
