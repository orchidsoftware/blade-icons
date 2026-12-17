<?php

declare(strict_types=1);

namespace Orchid\Icons;

use Illuminate\View\Component;
use Illuminate\View\View;

class IconComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        protected IconFinder $finder,
        public string $path,
        public ?string $id = null,
        public ?string $class = null,
        public ?string $width = null,
        public ?string $height = null,
        public ?string $role = 'img',
        public ?string $fill = 'currentColor',
    )
    {
        $this->width ??= $finder->getDefaultWidth();
        $this->height ??= $finder->getDefaultHeight();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return callable
     */
    public function render(): callable
    {
        return function (array $data = []) {
            $attributes = $data['attributes'] ?? [];

            return view('blade-icon::icon', [
                'html' => $this->finder->loadFile($this->path),
                'data' => collect($this->extractPublicProperties())
                    ->merge($attributes)
                    ->filter(fn(mixed $value) => is_string($value)),
            ]);
        };
    }

    public static function make(mixed ...$params): View
    {
        return resolve(static::class, $params)->render()();
    }
}
