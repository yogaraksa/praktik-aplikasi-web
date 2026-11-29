<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Otorisasi tingkat PERAN (role): "boleh masuk ke area ini atau tidak?"
 * Contoh pemakaian di route: ->middleware(['auth', 'role:pj_kelas'])
 * Pengguna yang perannya tidak termasuk daftar mendapat 403 Forbidden.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
