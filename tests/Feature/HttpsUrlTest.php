<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Tests\TestCase;

class HttpsUrlTest extends TestCase
{
    public function test_https_app_url_makes_asset_and_route_links_https(): void
    {
        config(['app.url' => 'https://nadi.contoh.app']);
        (new AppServiceProvider($this->app))->boot();

        $this->assertStringStartsWith('https://', asset('build/assets/app.js'));
        $this->assertStringStartsWith('https://', route('login'));
    }

    public function test_http_app_url_is_left_alone_for_local_development(): void
    {
        config(['app.url' => 'http://localhost:8000']);
        (new AppServiceProvider($this->app))->boot();

        $this->assertStringStartsWith('http://', asset('build/assets/app.js'));
    }
}
