<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Orchid\Icons\Icon;
use PHPUnit\Framework\TestCase;

class IconTest extends TestCase
{
    public function testSetsAttributes(): void
    {
        $icon = new Icon('<svg><path/></svg>');
        $result = $icon->setAttributes(['class' => 'icon']);

        $this->assertSame('<svg class="icon"><path/></svg>', $result);
        $this->assertSame($result, (string) $icon);
    }

    public function testHandlesEmptyIcon(): void
    {
        $this->assertSame('', (new Icon(''))->setAttributes(['class' => 'icon']));
    }

    public function testHandlesBrokenIcon(): void
    {
        $icon = new Icon('<div>not an icon</div>');

        $this->assertSame('', $icon->setAttributes(['class' => 'icon']));
        $this->assertSame('', (string) $icon);
    }
}
