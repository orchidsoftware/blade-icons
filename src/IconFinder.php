<?php

declare(strict_types=1);

namespace Orchid\Icons;

class IconFinder
{
    /** @var array<string, string> */
    private array $directories = [];

    /** @var array<string, string|null> */
    private array $loaded = [];

    private string $width = '1em';

    private string $height = '1em';

    public function registerIconDirectory(string $prefix, string $directory): self
    {
        $path = realpath($directory);

        if ($path !== false) {
            $this->directories[$prefix] = $path;
            $this->loaded = [];
        }

        return $this;
    }

    public function loadFile(string $name): ?string
    {
        if (array_key_exists($name, $this->loaded)) {
            return $this->loaded[$name];
        }

        $prefix = $this->prefix($name);
        $directory = $this->directories[$prefix] ?? null;

        if ($directory !== null) {
            return $this->loaded[$name] = $this->read($this->path($name, $prefix, $directory));
        }

        foreach ($this->directories as $directory) {
            $content = $this->read($this->path($name, $prefix, $directory));

            if ($content !== null) {
                return $this->loaded[$name] = $content;
            }
        }

        return $this->loaded[$name] = null;
    }

    private function prefix(string $name): string
    {
        $position = strpos($name, '.');

        return $position === false ? $name : substr($name, 0, $position);
    }

    private function path(string $name, string $prefix, string $directory): string
    {
        $file = $prefix !== $name ? substr($name, strlen($prefix)) : $name;

        if (str_starts_with($file, '.')) {
            $file = substr($file, 1);
        }

        return $directory.'/'.str_replace('.', '/', $file).'.svg';
    }

    private function read(string $path): ?string
    {
        if (! is_file($path)) {
            return null;
        }

        $content = file_get_contents($path);

        return $content === false ? null : $content;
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
