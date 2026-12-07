<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Batasi akses route hanya untuk pengguna internal dengan role tertentu.
     *
     * Pemakaian: ->middleware('role:admin') atau ->middleware('role:admin,teknisi')
     * Route yang memakai middleware ini harus juga memakai middleware 'auth'.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->user()?->role;

        if ($role === null || ! in_array($role->value, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
