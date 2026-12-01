<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = $request->user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            $redirectRoute = $user->isAdmin() ? 'admin.dashboard' : 'peserta.dashboard';

            return redirect()->route($redirectRoute)
                ->with('error', 'Akses ditolak. Anda tidak memiliki hak akses untuk halaman tersebut.');
        }

        return $next($request);
    }
}
