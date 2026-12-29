<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Laravel\Octane\Contracts\OperationTerminated;
use Laravel\Octane\Events\RequestTerminated;
use Laravel\Octane\Events\TaskTerminated;
use Laravel\Octane\Events\TickTerminated;
use Orchid\Icons\IconFinder;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;

class IconServiceProviderTest extends TestUnitCase
{
    #[Test]
    public function octaneClearsCacheAfterEveryOperation(): void
    {
        $events = $this->app->make(Dispatcher::class);

        $operations = [
            static fn (Application $app, Application $sandbox) => new RequestTerminated(
                $app,
                $sandbox,
                Request::create('/'),
                new Response(),
            ),
            static fn (Application $app, Application $sandbox) => new TaskTerminated($app, $sandbox, null, null),
            static fn (Application $app, Application $sandbox) => new TickTerminated($app, $sandbox),
            static fn (Application $app, Application $sandbox) => new class($app, $sandbox) implements OperationTerminated
            {
                public function __construct(
                    private readonly Application $app,
                    private readonly Application $sandbox,
                ) {
                }

                public function app(): Application
                {
                    return $this->app;
                }

                public function sandbox(): Application
                {
                    return $this->sandbox;
                }
            },
        ];

        foreach ($operations as $operation) {
            $sandbox = clone $this->app;
            $finder = new CountingIconFinder();

            $sandbox->instance(IconFinder::class, $finder);
            $finder->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

            $finder->loadFile('foo.house');
            $finder->loadFile('foo.house');

            $this->assertSame(1, $finder->lookups);

            $events->dispatch($operation($this->app, $sandbox));

            $finder->loadFile('foo.house');

            $this->assertSame(2, $finder->lookups);
        }
    }
}
