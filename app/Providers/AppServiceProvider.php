<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole() && class_exists(\Illuminate\Foundation\Console\ServeCommand::class)) {
            \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables = array_merge(
                \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables,
                [
                    'SystemDrive', 'SystemRoot', 'SYSTEMROOT', 'TEMP', 'TMP',
                    'ComSpec', 'COMSPEC', 'PATHEXT', 'Windir', 'WINDIR',
                    'LOCALAPPDATA', 'APPDATA', 'PROGRAMDATA', 'USERPROFILE',
                    'HOMEDRIVE', 'HOMEPATH', 'OS', 'PROCESSOR_ARCHITECTURE'
                ]
            );
        }

        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp '.number_format($expression, 0, ',', '.'); ?>";
        });
    }
}
