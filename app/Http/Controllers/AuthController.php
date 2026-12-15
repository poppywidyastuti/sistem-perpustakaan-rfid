<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('katalog');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where(
            'username',
            $request->username
        )->first();

        if (
            !$user ||
            !Hash::check($request->password, $user->password)
        ) {
            return back()
                ->withInput(
                    $request->only('username')
                )
                ->with(
                    'error',
                    'Username atau password salah.'
                );
        }

        if ($user->status !== 'AKTIF') {
            return back()
                ->withInput(
                    $request->only('username')
                )
                ->with(
                    'error',
                    'Akun sedang tidak aktif.'
                );
        }

        $request->session()->regenerate();

        session([
            'user_id' => $user->id_user,
            'user_nama' => $user->nama,
            'user_username' => $user->username,
            'user_role' => $user->role,
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();

        $request->session()->regenerateToken();

        return redirect()
            ->route('katalog')
            ->with(
                'success',
                'Anda berhasil logout.'
            );
    }
}