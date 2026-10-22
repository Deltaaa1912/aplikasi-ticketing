<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables[] = 'SystemRoot';
            \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables[] = 'Path';
            \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables[] = 'TEMP';
            \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables[] = 'TMP';
        }
    }
}
