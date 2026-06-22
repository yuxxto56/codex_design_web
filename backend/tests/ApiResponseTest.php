<?php

namespace tests;

use PHPUnit\Framework\TestCase;

class ApiResponseTest extends TestCase
{
    public function testSuccessResponseShape(): void
    {
        $this->assertSame([
            'code' => 0,
            'message' => 'ok',
            'data' => ['id' => 1],
        ], api_success(['id' => 1]));
    }

    public function testErrorResponseShape(): void
    {
        $this->assertSame([
            'code' => 422,
            'message' => '姓名不能为空',
            'data' => [],
        ], api_error('姓名不能为空', 422));
    }
}
