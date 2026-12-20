<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {
        if (!$request->user()) {
            return redirect('/login');
        }

        $activeRole = $request->session()->get('active_role');
        if (!in_array($activeRole, ['pembeli', 'penjual'], true)) {

            $activeRole = $request->user()->role;
            if (!in_array($activeRole, ['pembeli', 'penjual'], true)) {
                $activeRole = 'pembeli';
            }

            $request->session()->put('active_role', $activeRole);
        }

        if ($activeRole !== $role) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
