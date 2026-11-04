<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => $user ? [
                'username' => $user->username,
                'role' => $user->role,
                'umkm' => $user->umkm?->name,
                'hasUmkm' => (bool) $user->umkm_id,
            ] : null,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'config' => [
                'industries' => config('nadi.industries'),
                'ages' => config('nadi.ages'),
            ],
        ];
    }
}
