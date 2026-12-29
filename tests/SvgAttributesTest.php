<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use ArrayIterator;
use Orchid\Icons\SvgAttributes;
use PHPUnit\Framework\TestCase;

class SvgAttributesTest extends TestCase
{
    private const SVG = '<svg xmlns="http://www.w3.org/2000/svg" stroke-width="2"><path d="M0 0"/></svg>';

    public function testSetsAndReplacesAttributes(): void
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

    public function testEscapesAttributeValues(): void
    {
        $result = SvgAttributes::apply(self::SVG, [
            'data-label' => 'a&b<c>d"e\'f',
        ]);

        $this->assertStringContainsString('data-label="a&amp;b&lt;c&gt;d&quot;e&#039;f"', $result);
    }

    public function testReturnsOriginalMarkupWithoutAttributes(): void
    {
        $svg = '<svg><path/></svg>';

        $this->assertSame($svg, SvgAttributes::apply($svg, []));
    }

    public function testReturnsEmptyStringWithoutSvgRoot(): void
    {
        $this->assertSame('', SvgAttributes::apply('<div>icon</div>', ['class' => 'icon']));
    }

    public function testReturnsEmptyStringForBrokenRootTag(): void
    {
        $this->assertSame('', SvgAttributes::apply('<svg class="broken"', ['class' => 'icon']));
        $this->assertSame('', SvgAttributes::apply('<svg class="broken"', []));
        $this->assertSame('', SvgAttributes::apply('<svg class="broken" <path/>', ['class' => 'icon']));
        $this->assertSame('', SvgAttributes::apply('<!-- <svg class="broken">', ['class' => 'icon']));
    }

    public function testKeepsClosingRootTag(): void
    {
        $this->assertSame(
            '<svg class="new"></svg>',
            SvgAttributes::apply('<svg class="old"></svg>', ['class' => 'new']),
        );
    }

    public function testIgnoresCommentsBeforeRootTag(): void
    {
        $svg = "<?xml version=\"1.0\"?>\n<!-- <svg class=\"commented\"></svg> -->\n<svg class=\"icon\"></svg>";

        $result = SvgAttributes::apply($svg, ['class' => 'updated']);

        $this->assertSame(
            "<?xml version=\"1.0\"?>\n<!-- <svg class=\"commented\"></svg> -->\n<svg class=\"updated\"></svg>",
            $result,
        );
    }

    public function testHandlesSelfClosingRootElement(): void
    {
        $result = SvgAttributes::apply('<svg class="old"/>', [
            'class' => 'new',
        ]);

        $this->assertSame('<svg class="new" />', $result);
    }

    public function testAcceptsIterableAttributes(): void
    {
        $result = SvgAttributes::apply(self::SVG, new ArrayIterator(['class' => 'icon']));

        $this->assertStringContainsString('class="icon"', $result);
    }

    public function testIgnoresInvalidAttributeNames(): void
    {
        $result = SvgAttributes::apply(self::SVG, [
            'class' => 'icon',
            'x" onclick="alert(1)' => 'value',
        ]);

        $this->assertStringContainsString('class="icon"', $result);
        $this->assertStringNotContainsString('onclick', $result);
    }

    public function testHandlesGreaterThanInsideQuotedAttributeValue(): void
    {
        $result = SvgAttributes::apply('<svg data-label="a>b" class="old"><path/></svg>', [
            'class' => 'new',
        ]);

        $this->assertSame('<svg data-label="a>b" class="new"><path/></svg>', $result);
    }

    public function testReQuotesSingleQuotedAttributeValues(): void
    {
        $result = SvgAttributes::apply("<svg data-label='a\"b'></svg>", [
            'class' => 'icon',
        ]);

        $this->assertSame('<svg data-label="a&quot;b" class="icon"></svg>', $result);
    }

    public function testPreservesBooleanAttributes(): void
    {
        $result = SvgAttributes::apply('<svg hidden></svg>', [
            'class' => 'icon',
        ]);

        $this->assertSame('<svg hidden class="icon"></svg>', $result);
    }

    public function testQuotesUnquotedAttributeValues(): void
    {
        $result = SvgAttributes::apply('<svg data-width=24></svg>', [
            'class' => 'icon',
        ]);

        $this->assertSame('<svg data-width="24" class="icon"></svg>', $result);
    }
}
