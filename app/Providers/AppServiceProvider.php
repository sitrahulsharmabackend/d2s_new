<?php

namespace App\Providers;

use App\Repositories\Backend\SchoolRepository;
use App\Repositories\Interfaces\{BaseRepositoryInterface, SchoolRepositoryInterface};
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\{Permission,Role};

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(BaseRepositoryInterface::class, BaseRepository::class);
        $this->app->bind(SchoolRepositoryInterface::class, SchoolRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Schema::defaultStringLength(125);
        Blade::directive('hasPermission', function ($expression) {
            return "<?php if(auth()->check() && auth()->user()->hasPermissionTo($expression)): ?>";
        });

        Blade::directive('endhasPermission', function () {
            return '<?php endif; ?>';
        });
    }
}
