<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_landing_page(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Landing'));
    }

    public function test_signed_in_owner_is_sent_to_the_dashboard(): void
    {
        $owner = User::create(['username' => 'pemilik', 'password' => 'rahasia123', 'role' => 'owner']);

        $this->actingAs($owner)->get('/')->assertRedirect('/ringkasan');
    }

    public function test_signed_in_employee_is_sent_to_the_assessment(): void
    {
        $employee = User::create(['username' => 'karyawan', 'password' => 'rahasia123', 'role' => 'employee']);

        $this->actingAs($employee)->get('/')->assertRedirect('/asesmen');
    }

    public function test_logout_returns_to_the_landing_page(): void
    {
        $owner = User::create(['username' => 'pemilik', 'password' => 'rahasia123', 'role' => 'owner']);

        $this->actingAs($owner)->post('/keluar')->assertRedirect('/');
    }
}
