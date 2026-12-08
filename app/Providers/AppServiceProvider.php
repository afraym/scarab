<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $root = $this->requestRoot();
        if ($root !== null) {
            $configured = rtrim((string) config('app.url'), '/');
            $configuredHost = strtolower((string) parse_url($configured, PHP_URL_HOST));
            $requestHost = strtolower(request()->getHost());
            if ($configuredHost !== '' && $requestHost === $configuredHost && str_starts_with($configured, 'https://')) {
                $root = preg_replace('#^http://#', 'https://', $root);
                URL::forceScheme('https');
            }

            URL::forceRootUrl($root);
            URL::useAssetOrigin($root);
            config(['app.asset_url' => $root]);
        }

        $siteName = $this->app->runningInConsole()
            ? 'Scarab Tours Egypt'
            : \App\Support\Site::setting('site_name', 'Scarab Tours Egypt');

        View::share('siteName', $siteName);
    }

    /**
     * Use the host the visitor opened, and keep the app folder such as /scarap.
     * Console commands keep APP_URL.
     */
    private function requestRoot(): ?string
    {
        if ($this->app->runningInConsole()) {
            return null;
        }

        $request = request();
        $base = rtrim($request->getBasePath(), '/');
        $root = $request->getSchemeAndHttpHost().$base;

        return $root !== '' ? $root : null;
    }
}
