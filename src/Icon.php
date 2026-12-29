<?php

namespace Orchid\Icons;

use Illuminate\Support\HtmlString;

class Icon extends HtmlString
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
}
