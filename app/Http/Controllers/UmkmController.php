<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UmkmController extends Controller
{
    public function index()
    {
        $umkm = $this->ownUmkm();

        return Inertia::render('Umkm/Index', [
            'umkm' => $umkm ? [
                'name' => $umkm->name,
                'industry' => config('nadi.industries')[$umkm->industry] ?? '-',
                'age' => config('nadi.ages')[$umkm->age_bracket] ?? '-',
                'created' => $umkm->created_at->translatedFormat('j F Y'),
                'employees' => $umkm->employees()->count(),
            ] : null,
        ]);
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->umkm_id) {
            return redirect()->route('umkm.index');
        }

        return Inertia::render('Umkm/Create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        abort_if($user->isAdmin(), 403);

        if ($user->umkm_id) {
            return redirect()->route('umkm.index')->with('error', 'Satu akun hanya dapat mendaftarkan satu usaha.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'industry' => ['required', Rule::in(array_keys(config('nadi.industries')))],
            'age_bracket' => ['required', Rule::in(array_keys(config('nadi.ages')))],
        ], [
            'name.required' => 'Nama usaha wajib diisi.',
            'industry.required' => 'Pilih industri usaha.',
            'age_bracket.required' => 'Pilih usia usaha.',
        ]);

        $umkm = Umkm::create([...$data, 'owner_id' => $user->id]);
        $user->update(['umkm_id' => $umkm->id]);

        return redirect()->route('assessment.show')->with('success', 'Usaha terdaftar. Silakan isi asesmen.');
    }
}
