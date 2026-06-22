<?php

namespace tests;

use app\logic\PortfolioLogic;
use PHPUnit\Framework\TestCase;

class PortfolioInteractionTypeTest extends TestCase
{
    public function testMapsInteractionTypeNamesToTinyintCodes(): void
    {
        $logic = new PortfolioLogic();

        $this->assertSame(1, $logic->interactionTypeCode('like'));
        $this->assertSame(2, $logic->interactionTypeCode('favorite'));
    }
}
