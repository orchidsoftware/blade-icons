<?php

declare(strict_types=1);

namespace Orchid\Icons\Tests;

use Orchid\Icons\IconFinder;

class CountingIconFinder extends IconFinder
{
    public int $lookups = 0;

    protected function getContent(string $name, string $prefix, string $dir): ?string
    {
        $this->lookups++;

        return parent::getContent($name, $prefix, $dir);
    }
}
