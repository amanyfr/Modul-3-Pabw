<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('Login');
    }

    // Menerima input username dan password
    public function login(Request $request)
    {
        // Validasi agar tidak kosong
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Daftar user lokal
        $users = [
            ['username' => 'admin', 'password' => '12345'],
            ['username' => 'amany', 'password' => '123'],
        ];

        // Cek kecocokan username dan password
        foreach ($users as $user) {
            if ($request->username == $user['username'] && $request->password == $user['password']) {
                // Jika cocok, arahkan ke dashboard
                return view('Dashboard', ['username' => $request->username]);
            }
        }

        // Jika tidak cocok
        return redirect()->route('login.show')->with('error', 'Username atau Password salah!');
    }
}
