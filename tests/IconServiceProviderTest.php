<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\Request;
use Laravel\Octane\Events\RequestTerminated;
use Laravel\Octane\Events\TaskTerminated;
use Laravel\Octane\Events\TickTerminated;
use Orchid\Icons\IconFinder;
use Symfony\Component\HttpFoundation\Response;

class IconServiceProviderTest extends TestUnitCase
{
    public function testOctaneClearsCacheAfterEveryOperation(): void
    {
        $finder = new class extends IconFinder
        {
            public int $lookups = 0;

            protected function getContent(string $name, string $prefix, string $dir)
            {
                $this->lookups++;

                return parent::getContent($name, $prefix, $dir);
            }
        };

        $this->app->instance(IconFinder::class, $finder);
        $finder->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $events = $this->app->make(Dispatcher::class);

        $operations = [
            new RequestTerminated(
                $this->app,
                $this->app,
                Request::create('/'),
                new Response()
            ),
            new TaskTerminated($this->app, $this->app, null, null),
            new TickTerminated($this->app, $this->app),
        ];

        $finder->loadFile('foo.house');
        $finder->loadFile('foo.house');

        $this->assertSame(1, $finder->lookups);

        foreach ($operations as $operation) {
            $events->dispatch($operation);

            $finder->loadFile('foo.house');
        }

        $this->assertSame(4, $finder->lookups);
    }
}
