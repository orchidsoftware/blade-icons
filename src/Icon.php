<?php

namespace Orchid\Icons;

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
            return '';
        }

        return $this->html = SvgAttributes::apply($this->html, $attributes);
    }

    public function __toString(): string
    {
        return parent::__toString();
    }
}
