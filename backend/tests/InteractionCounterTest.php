<?php

namespace tests;

use app\service\InteractionCounter;
use PHPUnit\Framework\TestCase;

class InteractionCounterTest extends TestCase
{
    public function testTogglesInteractionAndKeepsCountNonNegative(): void
    {
        $counter = new InteractionCounter();
        $state = ['count' => 0, 'exists' => false];

        $liked = $counter->toggle($state);
        $this->assertSame(['active' => true, 'count' => 1], $liked);

        $unliked = $counter->toggle(['count' => $liked['count'], 'exists' => true]);
        $this->assertSame(['active' => false, 'count' => 0], $unliked);

        $again = $counter->toggle(['count' => 0, 'exists' => true]);
        $this->assertSame(['active' => false, 'count' => 0], $again);
    }
}
