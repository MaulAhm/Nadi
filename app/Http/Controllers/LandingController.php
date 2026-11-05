<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

/** Beranda publik. Pengguna yang sudah masuk langsung diarahkan ke halaman kerjanya. */
class LandingController extends Controller
{
    public function __invoke()
    {
        if ($user = auth()->user()) {
            return redirect()->route($user->isEmployee() ? 'assessment.show' : 'dashboard');
        }

        return Inertia::render('Landing');
    }
}
