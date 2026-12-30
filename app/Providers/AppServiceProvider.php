<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Di balik proxy hosting, bila header X-Forwarded-Proto tidak diteruskan, Laravel mengira
        // permintaan itu http dan menulis alamat aset http:// di halaman https://. Browser memblokirnya
        // (mixed content) sehingga halaman kosong. APP_URL berawalan https:// berarti situs memang https.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
