<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Illuminate\Support\Facades\Blade;
use Orchid\Icons\IconComponent;
use Orchid\Icons\IconFinder;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;

class BladeComponentTest extends TestUnitCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('view:clear');
    }

    #[Test]
    public function withPrefixComponent(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = view('icon-with-prefix')->render();

        $this->assertNotEmpty($view);
    }

    #[Test]
    public function onlyNameComponent(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = view('icon-only-name')->render();

        $this->assertNotEmpty($view);
    }


    #[Test]
    public function attributesComponent(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = view('icon-only-name')->render();


        $this->assertStringContainsString('id="home"', $view);
        $this->assertStringContainsString('class="icon-big"', $view);
        $this->assertStringContainsString('width="2em"', $view);
        $this->assertStringContainsString('height="2em"', $view);
    }


    /**
     * https://github.com/laravel/framework/issues/32254
     */
    #[Test]
    public function longContentComponent(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('empty', __DIR__ . '/stubs');

        $view = view('icon-long-view-content')->render();

        $this->assertEmpty($view);
    }

    #[Test]
    public function defaultIconSize(): void
    {
        $this->app->make(IconFinder::class)
            ->setSize('54px', '54px')
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = Blade::render('<x-orchid-icon path="foo.house" />');

        $this->assertStringContainsString('height="54px"', $view);
        $this->assertStringContainsString('width="54px"', $view);
    }

    #[Test]
    public function mixedIconWithoutPath(): void
    {
        $this->app->make(IconFinder::class)
            ->setSize('54px', '54px')
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = Blade::render('<x-orchid-icon path="foo.regular.address-book" />');
        $this->assertNotEmpty($view);

        $view = Blade::render('<x-orchid-icon path="regular.address-book" />');
        $this->assertEmpty($view);
    }

    #[Test]
    public function brokenIcon(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('broken', __DIR__ . '/stubs/broken');

        $view = Blade::render('<x-orchid-icon path="broken.invalid" class="icon" />');

        $this->assertEmpty($view);
    }

    #[Test]
    public function htmlAttributes(): void
    {
        $this->app->make(IconFinder::class)
            ->setSize('54px', '54px')
            ->registerIconDirectory('feather', __DIR__ . '/stubs/feather');

        $view = Blade::render('<x-orchid-icon path="feather.alert-triangle" />');
        $this->assertNotEmpty($view);

        $this->assertStringContainsString('stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"', $view);

        $view = Blade::render('<x-orchid-icon path="feather.alert-triangle" class="test" stroke-width="3" />');

        $this->assertStringNotContainsString('stroke-width="2"', $view);
        $this->assertStringContainsString('stroke-width="3"', $view);
    }

    #[Test]
    public function doesNotRenderComponentPropertiesAsAttributes(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('feather', __DIR__ . '/stubs/feather');

        $view = Blade::render('<x-orchid-icon path="feather.alert-triangle" class="test" />');

        $this->assertStringNotContainsString('path="', $view);
        $this->assertStringNotContainsString('componentName="', $view);
    }

    #[Test]
    #[TestWith(['<x-orchid-icon path="feather.alert-triangle" id="2" :id="3" />', 'id="3"'])]
    #[TestWith(['<x-orchid-icon path="feather.alert-triangle" :id="3" id="2" />', 'id="2"'])]
    public function htmlAttributesDuplicate(string $component, string $expectedId): void
    {
        $this->app->make(IconFinder::class)
            ->setSize('54px', '54px')
            ->registerIconDirectory('feather', __DIR__ . '/stubs/feather');

        $view = Blade::render($component);

        $this->assertStringContainsString($expectedId, $view);
    }

    #[Test]
    public function escapesAttributeValuesOnce(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = Blade::render(
            '<x-orchid-icon path="foo.house" data-label="a&b" data-entity="a&amp;b" :data-bound="$label" :data-quote="$quote" />',
            ['label' => 'a&b', 'quote' => 'a"b'],
        );

        $this->assertStringContainsString('data-label="a&amp;b"', $view);
        $this->assertStringContainsString('data-entity="a&amp;b"', $view);
        $this->assertStringContainsString('data-bound="a&amp;b"', $view);
        $this->assertStringContainsString('data-quote="a&quot;b"', $view);

        $view = Blade::render('<x-orchid-icon path="foo.house" :data-label="$label" />', [
            'label' => 'a&amp;b',
        ]);

        $this->assertStringContainsString('data-label="a&amp;amp;b"', $view);
    }

    #[Test]
    public function ignoresNonStringAttributes(): void
    {
        $this->app->make(IconFinder::class)
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $view = Blade::render('<x-orchid-icon path="foo.house" :data-active="true" :data-count="$count" />', [
            'count' => 3,
        ]);

        $this->assertStringNotContainsString('data-active', $view);
        $this->assertStringNotContainsString('data-count', $view);
    }

    #[Test]
    public function averageSpeed(): void
    {
        $this->app->make(IconFinder::class)
            ->setSize('54px', '54px')
            ->registerIconDirectory('feather', __DIR__ . '/stubs/feather');


        collect(range(0, 10000))->each(function (int $key) {
            $view = Blade::render('<x-orchid-icon path="feather.alert-triangle" id="2" :id="$id" />', ['id' => $key]);
            $this->assertStringContainsString('id="' . $key, $view);
        });
    }

    #[Test]
    public function staticRender(): void
    {
        $this->app->make(IconFinder::class)
            ->setSize('54px', '54px')
            ->registerIconDirectory('feather', __DIR__ . '/stubs/feather');

        $view = IconComponent::make(
            path: 'feather.alert-triangle',
            id: 2,
            class: 'test',
        );

        $this->assertStringContainsString('id="2"', $view->toHtml());
        $this->assertStringContainsString('class="test"', $view->toHtml());
        $this->assertStringContainsString('stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"', (string) $view);
    }

}
