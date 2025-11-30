<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->cookie('is_login')) {
            return redirect('/login')->with('error', 'Waktu login habis, silakan login lagi.');
        }

        $userRole = $request->cookie('role');

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        abort('Akses Ditolak. Role Anda: ' . $userRole);
    }
}
