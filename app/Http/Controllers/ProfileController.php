<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('admin.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:60|unique:user,email,'.$user->id_user.',id_user',
        ]);

        $user->update($data);
        return back()->with('success','Profil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6'
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        $user->update(['password' => Hash::make($data['password'])]);
        return back()->with('success','Password diubah');
    }
}
