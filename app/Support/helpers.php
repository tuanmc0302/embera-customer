<?php

use App\Support\SiteSettingsManager;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SiteSettingsManager::class)->get($key, $default);
    }
}
