<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $userId = session('user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user || $user->status !== 'AKTIF') {
            $request->session()->flush();

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Sesi login tidak valid.'
                );
        }

        if ($user->role !== 'ADMIN') {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Anda tidak memiliki akses ke halaman admin.'
                );
        }

        return $next($request);
    }
}