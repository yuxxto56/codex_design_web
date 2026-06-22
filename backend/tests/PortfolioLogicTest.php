<?php

namespace tests;

use app\logic\PortfolioLogic;
use PHPUnit\Framework\TestCase;

class PortfolioLogicTest extends TestCase
{
    public function testNormalizesPhotoListParams(): void
    {
        $logic = new PortfolioLogic();

        $params = $logic->normalizePhotoListParams([
            'page' => '-2',
            'page_size' => '99',
            'category_id' => '3',
            'keyword' => '  城市  ',
            'visitor_id' => ' visitor-1 ',
        ]);

        $this->assertSame([
            'page' => 1,
            'page_size' => 30,
            'category_id' => 3,
            'keyword' => '城市',
            'visitor_id' => 'visitor-1',
        ], $params);
    }

    public function testAttachInteractionStateDefaultsToInactiveWithoutVisitor(): void
    {
        $logic = new PortfolioLogic();

        $photos = $logic->attachInteractionState([
            ['id' => 8, 'title' => '雨后街角'],
        ], '');

        $this->assertFalse($photos[0]['is_liked']);
        $this->assertFalse($photos[0]['is_favorited']);
    }
}
