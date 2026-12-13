<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian: ->middleware('role:owner') atau 'role:kasir,dapur'.
 * Dipasang setelah middleware 'auth'.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Akun yang dinonaktifkan saat sedang login langsung dikeluarkan.
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Akun ini sudah dinonaktifkan. Hubungi owner.']);
        }

        if (! $user->hasRole(...$roles)) {
            abort(403, 'Role Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
