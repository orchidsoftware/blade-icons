<?php

declare(strict_types=1);

namespace Orchid\Icons;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class IconFinder
{
    /** @var Collection<string, string> */
    private Collection $directories;

    private string $width = '1em';

    private string $height = '1em';

    /**
     * IconFinder constructor.
     */
    public function __construct()
    {
        $this->directories = collect();
    }

    public function registerIconDirectory(string $prefix, string $directory): self
    {
        $path = realpath($directory);

        if ($path !== false) {
            $this->directories = $this->directories->merge([$prefix => $path]);
        }

        return $this;
    }

    public function loadFile(string $name): ?string
    {
        $prefix = Str::of($name)->before('.')->toString();
        $dir = $this->directories->get($prefix);

        if ($dir !== null) {
            return $this->getContent($name, $prefix, $dir);
        }

        // Failed to find the icon
        return $this->directories
            ->map(fn(string $dir) => $this->getContent($name, $prefix, $dir))
            ->filter()
            ->first();
    }

    /**
     * @return string|null
     */
    protected function getContent(string $name, string $prefix, string $dir)
    {
        $file = Str::of($name)
            ->when($prefix !== $name, fn(Stringable $string) => $string->replaceFirst($prefix, ''))
            ->replaceFirst('.', '')
            ->replace('.', '/');

        $path = $dir . '/' . $file . '.svg';

        try {
            $content = file_get_contents($path);

            return $content === false ? null : $content;
        } catch (\Exception) {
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
