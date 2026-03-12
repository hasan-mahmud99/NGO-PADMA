<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // On shared cPanel hosting, the web root is separate from the Laravel app.
        // Use instance (not bind) to override path.public correctly.
        $publicPath = getenv('PUBLIC_PATH');
        if ($publicPath) {
            $this->app->instance('path.public', $publicPath);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        if (env('APP_FORCE_ROOT_URL')) {
            URL::forceRootUrl(env('APP_FORCE_ROOT_URL'));
        }

        // Share site application settings (logo, favicon) with all views
        View::composer('*', function ($view) {
            try {
                $application = DB::table('applications')->first();
            } catch (\Exception $e) {
                $application = null;
            }
            $view->with('siteApplication', $application);
        });
    }
}
