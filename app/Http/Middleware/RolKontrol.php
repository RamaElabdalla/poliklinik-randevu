<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolKontrol
{
    public function handle(Request $request, Closure $next, string ...$roller): Response
    {
        $kullanici = $request->user();

        if (!$kullanici || !in_array($kullanici->rol, $roller, true)) {
            abort(403, 'Bu sayfaya erisim yetkiniz yok.');
        }

        return $next($request);
    }
}