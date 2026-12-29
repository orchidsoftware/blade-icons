<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Orchid\Icons\Icon;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class IconTest extends TestCase
{
    #[Test]
    public function setsAttributes(): void
    {
        $icon = new Icon('<svg><path/></svg>');
        $result = $icon->setAttributes(['class' => 'icon']);

        $this->assertSame('<svg class="icon"><path/></svg>', $result);
        $this->assertSame($result, (string) $icon);
    }

    #[Test]
    public function handlesEmptyIcon(): void
    {
        $this->assertSame('', (new Icon(''))->setAttributes(['class' => 'icon']));
    }

    #[Test]
    public function handlesBrokenIcon(): void
    {
        $icon = new Icon('<div>not an icon</div>');

        $this->assertSame('', $icon->setAttributes(['class' => 'icon']));
        $this->assertSame('', (string) $icon);
    }
}
