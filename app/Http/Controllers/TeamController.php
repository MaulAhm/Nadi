<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AssessmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function __construct(private AssessmentService $assessments)
    {
    }

    public function index()
    {
        $umkm = $this->ownUmkm();
        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $current = $this->assessments->current($umkm);
        $doneIds = $current
            ? DB::table('responses')->where('assessment_id', $current->id)->distinct()->pluck('user_id')->all()
            : [];

        return Inertia::render('Employees/Index', [
            'umkm' => $umkm->name,
            'employees' => $umkm->employees()->orderBy('username')->get()->map(fn ($e) => [
                'id' => $e->id,
                'username' => $e->username,
                'gender' => (int) $e->gender === 1 ? 'Laki-laki' : 'Perempuan',
                'age' => $e->age,
                'done' => in_array($e->id, $doneIds, true),
            ]),
            'progress' => $this->assessments->progress($umkm, $current),
        ]);
    }

    public function create()
    {
        return $this->ownUmkm()
            ? Inertia::render('Employees/Create')
            : $this->withoutUmkm();
    }

    public function store(Request $request)
    {
        $umkm = $this->ownUmkm();
        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $data = $request->validate([
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'gender' => ['required', 'in:1,2'],
            'age' => ['required', 'integer', 'between:15,90'],
            'password' => ['required', 'string', Password::min(8)],
        ], [
            'username.unique' => 'Nama pengguna ini sudah dipakai.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($data, $umkm) {
            User::create([...$data, 'role' => 'employee', 'umkm_id' => $umkm->id]);
            // Karyawan baru perlu ikut mengisi, jadi asesmen yang sudah selesai dibuka kembali.
            $this->assessments->reopenIfFinished($umkm);
        });

        return redirect()->route('team.index')->with('success', 'Akun karyawan dibuat. Berikan nama pengguna dan kata sandinya kepada yang bersangkutan.');
    }
}
