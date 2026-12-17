<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    /**
     * Memastikan pengguna terautentikasi dan memiliki hak akses admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (bool) $user->is_admin !== true) {
            if ($request->expectsJson()) {
                abort(403, 'Akses ditolak.');
            }

            if ($user) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Akses ditolak. Silakan login sebagai administrator.']);
        }

        return $next($request);
    }
}
