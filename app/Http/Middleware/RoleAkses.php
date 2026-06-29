<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleAkses
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
{
    
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    if (!in_array($user->role, $roles)) {
        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
 
    if ($user->status === 'verify' && !$request->routeIs('password.change')) {
        return redirect()->route('password.change')
            ->with('info', 'Silakan perbarui password Anda untuk mengaktifkan akun.');
    }

    if ($user->status === 'inactive') {
        Auth::logout();
        return redirect()->route('login')->with('error', 'Akun Anda telah dinonaktifkan.');
    }

    return $next($request);
}
protected function redirectTo(Request $request): ?string
{
    return $request->expectsJson() ? null : route('login');
}

}
