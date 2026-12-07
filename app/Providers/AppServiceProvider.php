<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Format rupiah: @rp($angka) -> Rp12.500
        Blade::directive('rp', fn ($expression) => "<?php echo 'Rp'.number_format((float) ({$expression}), 0, ',', '.'); ?>");

        // Angka stok tanpa nol belakang koma: @qty($angka)
        Blade::directive('qty', fn ($expression) => "<?php echo \\App\\Models\\StockItem::formatNumber({$expression}); ?>");

        Paginator::defaultView('partials.pagination');
    }
}
