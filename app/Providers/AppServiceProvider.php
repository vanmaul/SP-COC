<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\AliasLoader;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register QrCode service & alias
        $this->app->register(\SimpleSoftware\QrCode\QrCodeServiceProvider::class);
        AliasLoader::getInstance()->alias('QrCode', \SimpleSoftware\QrCode\Facades\QrCode::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Bootstrap for pagination
        Paginator::useBootstrapFive();

        // Register custom Blade directives
        $this->registerBladeDirectives();

        // Load helpers
        require_once app_path('Helpers/helpers.php');
    }

    /**
     * Register custom Blade directives
     */
    protected function registerBladeDirectives(): void
    {
        // @role directive
        Blade::if('role', function (string $role) {
            return auth()->check() && auth()->user()->hasRole($role);
        });

        // @anyrole directive
        Blade::if('anyrole', function (...$roles) {
            return auth()->check() && auth()->user()->hasAnyRole($roles);
        });

        // @currency directive
        Blade::directive('currency', function ($expression) {
            return "<?php echo format_currency($expression); ?>";
        });

        // @date directive
        Blade::directive('date', function ($expression) {
            return "<?php echo format_date($expression); ?>";
        });

        // @datetime directive
        Blade::directive('datetime', function ($expression) {
            return "<?php echo format_datetime($expression); ?>";
        });

        // @status directive
        Blade::directive('status', function ($expression) {
            return "<?php echo status_badge($expression); ?>";
        });
    }
}
