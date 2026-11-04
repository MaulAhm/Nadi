<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Karyawan hanya boleh membuka halaman asesmen. */
class NotEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isEmployee()) {
            return redirect()->route('assessment.show')
                ->with('error', 'Sebagai karyawan, Anda hanya dapat mengisi asesmen.');
        }

        return $next($request);
    }
}
