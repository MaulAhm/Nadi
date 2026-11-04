<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    protected function ownUmkm(): ?Umkm
    {
        return auth()->user()->umkm;
    }

    /** Arahkan pengguna yang belum punya usaha ke langkah yang tepat. */
    protected function withoutUmkm(): RedirectResponse
    {
        return auth()->user()->isAdmin()
            ? redirect()->route('dashboard')->with('error', 'Halaman ini hanya tersedia untuk pemilik usaha.')
            : redirect()->route('umkm.create')->with('error', 'Daftarkan usaha Anda terlebih dahulu.');
    }
}
