<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Orchid\Icons\IconFinder;
use PHPUnit\Framework\Attributes\Test;

class FinderTest extends TestUnitCase
{

    #[Test]
    public function missingDirectoryDoesNotBreakLookup(): void
    {
        $finder = $this->getIconFinder()
            ->registerIconDirectory('missing', __DIR__ . '/stubs/missing');

        $this->assertNull($finder->loadFile('missing.house'));
    }

    #[Test]
    public function registerOneRegister(): void
    {
        $finder = $this->getIconFinder()
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $icon = $finder->loadFile('foo.house');
        $this->assertNotNull($icon);

        $iconNotFound = $finder->loadFile('foo.people');

        $this->assertNull($iconNotFound);
    }

    #[Test]
    public function registerManyDirectory(): void
    {
        $finder = $this->getIconFinder()
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo')
            ->registerIconDirectory('bar', __DIR__ . '/stubs/bar');

        $icon = $finder->loadFile('bar.kidney');
        $this->assertNotNull($icon);

        $icon = $finder->loadFile('foo.house');
        $this->assertNotNull($icon);
    }

    #[Test]
    public function registerDirectoryResetsCache(): void
    {
        $finder = $this->getIconFinder()
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $this->assertNull($finder->loadFile('bar.kidney'));

        $finder->registerIconDirectory('bar', __DIR__ . '/stubs/bar');

        $this->assertNotNull($finder->loadFile('bar.kidney'));
    }

    #[Test]
    public function loadFileCachesHitsAndMisses(): void
    {
        $finder = new CountingIconFinder();

        $finder->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $finder->loadFile('foo.house');
        $finder->loadFile('foo.house');
        $finder->loadFile('foo.missing');
        $finder->loadFile('foo.missing');

        $this->assertSame(2, $finder->lookups);
    }

    #[Test]
    public function clearCacheReloadsIcons(): void
    {
        $finder = new CountingIconFinder();

        $finder->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $finder->loadFile('foo.house');
        $finder->loadFile('foo.house');
        $finder->clearCache();
        $finder->loadFile('foo.house');

        $this->assertSame(2, $finder->lookups);
    }

    #[Test]
    public function unreadableFileIsTreatedAsMissing(): void
    {
        if (PHP_OS_FAMILY === 'Windows' || (function_exists('posix_geteuid') && posix_geteuid() === 0)) {
            $this->markTestSkipped('File permissions cannot be simulated on Windows or as root.');
        }

        $directory = sys_get_temp_dir().'/blade-icons-'.uniqid();
        $file = $directory.'/locked.svg';

        mkdir($directory);
        file_put_contents($file, '<svg></svg>');
        chmod($file, 0000);

        try {
            $finder = $this->getIconFinder()
                ->registerIconDirectory('locked', $directory);

            $this->assertNull($finder->loadFile('locked.locked'));
        } finally {
            chmod($file, 0644);
            unlink($file);
            rmdir($directory);
        }
    }

    #[Test]
    public function registerSingleton(): void
    {
        $this->getIconFinder()
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');

        $otherFinderIcon = $this->getIconFinder()->loadFile('foo.house');

        $this->assertNotNull($otherFinderIcon);
    }

    #[Test]
    public function registerManyIcon(): void
    {
        $start = microtime(true);
        $iconArrayNotFound = [];
        $this->addIconToArray($iconArrayNotFound);
        $first = microtime(true);
        $this->addIconToArray($iconArrayNotFound);
        $second = microtime(true);
        $delta_first = $first - $start;
        $delta_second = $second - $first;


        $this->assertNotNull($iconArrayNotFound[0]);
        $this->assertLessThan($delta_first * 2, $delta_second, '$delta_first: ' . $delta_first . ', $delta_second: ' . $delta_second);
    }

    #[Test]
    public function registerNotIcon(): void
    {
        $start = microtime(true);
        $iconArrayNotFound = [];
        $this->addIconToArray($iconArrayNotFound, 'none');
        $first = microtime(true);
        $this->addIconToArray($iconArrayNotFound, 'none');
        $second = microtime(true);
        $delta_first = $first - $start;
        $delta_second = $second - $first;

        $this->assertNull($iconArrayNotFound[0]);
        $this->assertLessThan($delta_first * 2, $delta_second, '$delta_first: ' . $delta_first . ', $delta_second: ' . $delta_second);
    }


    private function getIconFinder(): IconFinder
    {
        return $this->app->make(IconFinder::class);
    }

    /**
     * @param array<int, string|null> $iconArray
     * @param string $icon
     * @param int    $count
     */
    private function addIconToArray(&$iconArray, $icon = 'house', $count = 100): void
    {
        $finder = $this->getIconFinder()
            ->registerIconDirectory('foo', __DIR__ . '/stubs/foo');
        for ($i = 0; $i < $count; $i++) {
            $iconArray[] = $finder->loadFile('foo.' . $icon);
        }
    }
}
