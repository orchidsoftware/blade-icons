<?php

declare(strict_types=1);

namespace Orchid\Icons;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\View\Component;
use Illuminate\View\View;

class IconComponent extends Component implements Htmlable
{
    /** @var array<int, string> */
    protected $except = ['toHtml', 'path', 'componentName'];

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
        $this->attributes = $this->newAttributeBag();
        $this->width ??= $finder->getDefaultWidth();
        $this->height ??= $finder->getDefaultHeight();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return Htmlable
     */
    public function render()
    {
        return $this;
    }

    public function toHtml(): string
    {
        return SvgAttributes::apply(
            $this->finder->loadFile($this->path) ?? '',
            $this->resolveAttributes(),
        );
    }

    /**
     * @return array<string, string>
     */
    private function resolveAttributes(): array
    {
        $attributes = $this->extractPublicProperties();

        // Blade escapes bound attributes before they reach the component.
        foreach ($this->attributes as $name => $value) {
            $attributes[$name] = is_string($value)
                ? html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8')
                : $value;
        }

        return array_filter($attributes, is_string(...));
    }

    public static function make(mixed ...$params): View
    {
        return view('blade-icon::icon', [
            'html' => resolve(static::class, $params)->toHtml(),
        ]);
    }
}
