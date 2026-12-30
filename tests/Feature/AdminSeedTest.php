<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AdminSeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_refuses_to_create_admin_without_password(): void
    {
        $this->app['env'] = 'production';
        config(['nadi.admin_password' => null]);

        $this->expectException(RuntimeException::class);

        try {
            (new DatabaseSeeder)->run();
        } finally {
            $this->assertDatabaseMissing('users', ['username' => 'admin']);
        }
    }

    public function test_production_creates_admin_with_given_password(): void
    {
        $this->app['env'] = 'production';
        config(['nadi.admin_password' => 'rahasia-kuat-123']);

        (new DatabaseSeeder)->run();

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(password_verify('rahasia-kuat-123', $admin->password));
    }

    public function test_existing_admin_is_left_alone_and_needs_no_password(): void
    {
        $this->app['env'] = 'production';
        config(['nadi.admin_password' => 'kata-sandi-pertama']);
        (new DatabaseSeeder)->run();

        config(['nadi.admin_password' => null]);
        (new DatabaseSeeder)->run(); // deploy ulang: tidak boleh gagal

        $this->assertSame(1, User::where('username', 'admin')->count());
    }

    public function test_local_environment_still_gets_a_dev_default(): void
    {
        config(['nadi.admin_password' => null]);

        (new DatabaseSeeder)->run();

        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => 'admin']);
    }
}
