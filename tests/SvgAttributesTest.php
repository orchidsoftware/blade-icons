<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use ArrayIterator;
use Orchid\Icons\SvgAttributes;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class SvgAttributesTest extends TestCase
{
    private const SVG = '<svg xmlns="http://www.w3.org/2000/svg" stroke-width="2"><path d="M0 0"/></svg>';

    #[Test]
    public function setsAndReplacesAttributes(): void
    {
        $result = SvgAttributes::apply(self::SVG, [
            'stroke-width' => '3',
            'class' => 'icon',
        ]);

        $this->assertStringContainsString(
            '<svg xmlns="http://www.w3.org/2000/svg" stroke-width="3" class="icon">',
            $result,
        );
        $this->assertStringContainsString('<path d="M0 0"/>', $result);
        $this->assertStringNotContainsString('stroke-width="2"', $result);
    }

    #[Test]
    public function escapesAttributeValues(): void
    {
        $result = SvgAttributes::apply(self::SVG, [
            'data-label' => 'a&b<c>d"e\'f',
        ]);

        $this->assertStringContainsString('data-label="a&amp;b&lt;c&gt;d&quot;e&#039;f"', $result);
    }

    #[Test]
    public function returnsOriginalMarkupWithoutAttributes(): void
    {
        $svg = '<svg><path/></svg>';

        $this->assertSame($svg, SvgAttributes::apply($svg, []));
    }

    #[Test]
    public function returnsEmptyStringWithoutSvgRoot(): void
    {
        $this->assertSame('', SvgAttributes::apply('<div>icon</div>', ['class' => 'icon']));
    }

    /**
     * @param array<string, string> $attributes
     */
    #[Test]
    #[TestWith(['<svg class="broken"'])]
    #[TestWith(['<svg class="broken"', []])]
    #[TestWith(['<svg class="broken" <path/>', ['class' => 'icon']])]
    #[TestWith(['<!-- <svg class="broken">', ['class' => 'icon']])]
    public function returnsEmptyStringForBrokenRootTag(string $svg, array $attributes = []): void
    {
        $this->assertSame('', SvgAttributes::apply($svg, $attributes));
    }

    #[Test]
    public function keepsClosingRootTag(): void
    {
        $this->assertSame(
            '<svg class="new"></svg>',
            SvgAttributes::apply('<svg class="old"></svg>', ['class' => 'new']),
        );
    }

    #[Test]
    public function ignoresCommentsBeforeRootTag(): void
    {
        $svg = "<?xml version=\"1.0\"?>\n<!-- <svg class=\"commented\"></svg> -->\n<svg class=\"icon\"></svg>";

        $result = SvgAttributes::apply($svg, ['class' => 'updated']);

        $this->assertSame(
            "<?xml version=\"1.0\"?>\n<!-- <svg class=\"commented\"></svg> -->\n<svg class=\"updated\"></svg>",
            $result,
        );
    }

    #[Test]
    public function handlesSelfClosingRootElement(): void
    {
        $result = SvgAttributes::apply('<svg class="old"/>', [
            'class' => 'new',
        ]);

        $this->assertSame('<svg class="new" />', $result);
    }

    #[Test]
    public function acceptsIterableAttributes(): void
    {
        $result = SvgAttributes::apply(self::SVG, new ArrayIterator(['class' => 'icon']));

        $this->assertStringContainsString('class="icon"', $result);
    }

    #[Test]
    public function ignoresInvalidAttributeNames(): void
    {
        $result = SvgAttributes::apply(self::SVG, [
            'class' => 'icon',
            'x" onclick="alert(1)' => 'value',
        ]);

        $this->assertStringContainsString('class="icon"', $result);
        $this->assertStringNotContainsString('onclick', $result);
    }

    #[Test]
    public function handlesGreaterThanInsideQuotedAttributeValue(): void
    {
        $result = SvgAttributes::apply('<svg data-label="a>b" class="old"><path/></svg>', [
            'class' => 'new',
        ]);

        $this->assertSame('<svg data-label="a>b" class="new"><path/></svg>', $result);
    }

    #[Test]
    public function reQuotesSingleQuotedAttributeValues(): void
    {
        $result = SvgAttributes::apply("<svg data-label='a\"b'></svg>", [
            'class' => 'icon',
        ]);

        $this->assertSame('<svg data-label="a&quot;b" class="icon"></svg>', $result);
    }

    #[Test]
    public function preservesBooleanAttributes(): void
    {
        $result = SvgAttributes::apply('<svg hidden></svg>', [
            'class' => 'icon',
        ]);

        $this->assertSame('<svg hidden class="icon"></svg>', $result);
    }

    #[Test]
    public function quotesUnquotedAttributeValues(): void
    {
        $result = SvgAttributes::apply('<svg data-width=24></svg>', [
            'class' => 'icon',
        ]);

        $this->assertSame('<svg data-width="24" class="icon"></svg>', $result);
    }
}
