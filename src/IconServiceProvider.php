<?php

declare(strict_types=1);

namespace Orchid\Icons;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Laravel\Octane\Contracts\OperationTerminated;

class IconServiceProvider extends ServiceProvider
{
    /**
     * Register bindings the service provider.
     */
    public function register()
    {
        $this->app->singleton(IconFinder::class, static fn() => new IconFinder());

        $this->loadViewsFrom(__DIR__.'/../views/', 'blade-icon');

        Blade::component('orchid-icon', IconComponent::class);
    }

    public function boot(Dispatcher $events): void
    {
        $events->listen(
            OperationTerminated::class,
            static function (OperationTerminated $event): void {
                $event->sandbox()->make(IconFinder::class)->clearCache();
            },
        );
    }
}

