<?php

declare(strict_types=1);

namespace Orchid\Icons;

use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

use function Illuminate\Filesystem\join_paths;

class IconFinder
{
    /** @var array<string, string> */
    private array $directories = [];

    /** @var array<string, string|null> */
    private array $cache = [];

    private string $width = '1em';

    private string $height = '1em';

    public function registerIconDirectory(string $prefix, string $directory): self
    {
        $path = realpath($directory);

        if ($path !== false) {
            $this->directories[$prefix] = $path;
            $this->clearCache();
        }

        return $this;
    }

    public function clearCache(): void
    {
        $this->cache = [];
    }

    public function loadFile(string $name): ?string
    {
        if (array_key_exists($name, $this->cache)) {
            return $this->cache[$name];
        }

        return $this->cache[$name] = $this->find($name);
    }

    private function find(string $name): ?string
    {
        $prefix = $this->prefix($name);
        $directory = $this->directories[$prefix] ?? null;

        if ($directory !== null) {
            return $this->getContent($name, $prefix, $directory);
        }

        foreach ($this->directories as $directory) {
            $content = $this->getContent($name, $prefix, $directory);

            if ($content) {
                return $content;
            }
        }

        return null;
    }

    /**
     * @return string|null
     */
    protected function getContent(string $name, string $prefix, string $dir)
    {
        return $this->readFile($this->filePath($name, $prefix, $dir));
    }

    private function prefix(string $name): string
    {
        return Str::before($name, '.');
    }

    private function filePath(string $name, string $prefix, string $dir): string
    {
        $file = $prefix === $name ? $name : Str::after($name, $prefix);

        $file = Str::replace('.', '/', Str::chopStart($file, '.'));

        return join_paths($dir, $file.'.svg');
    }

    private function readFile(string $path): ?string
    {
        try {
            return File::get($path);
        } catch (Exception) {
            return null;
        }
    }

    public function setSize(string $width = '1em', string $height = '1em'): IconFinder
    {
        $this->width = $width;
        $this->height = $height;

        return $this;
    }

    /**
     * Return the default width.
     */
    public function getDefaultWidth(): string
    {
        return $this->width;
    }

    /**
     * Return the default height.
     */
    public function getDefaultHeight(): string
    {
        return $this->height;
    }
}
