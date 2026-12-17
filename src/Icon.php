<?php

namespace Orchid\Icons;

use Illuminate\Support\Arr;
use Illuminate\Support\HtmlString;
use Stringable;

class Icon extends HtmlString implements Stringable
{
    /**
     * Determine if the given HTML string is empty.
     */
    public function isEmpty(): bool
    {
        return empty($this->html);
    }

    /**
     * @param iterable<string, string> $attributes
     */
    public function setAttributes(iterable $attributes): string
    {
        if ($this->isEmpty()) {
            return $this;
        }

        $dom = new \DOMDocument();
        $dom->loadXML($this->html);

        /** @var \DOMElement $item */
        $item = Arr::first($dom->getElementsByTagName('svg'));

        collect($attributes)
            ->each(static fn(string $value, string $key) => $item->setAttribute($key, $value));

        $this->html = $dom->saveHTML() ?: '';

        return $this;
    }

    public function __toString(): string
    {
        return parent::__toString();
    }
}
