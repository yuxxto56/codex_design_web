<?php

namespace tests;

use PHPUnit\Framework\TestCase;

class PerformanceContractTest extends TestCase
{
    public function testPhotoListQueryDoesNotSelectAllColumns(): void
    {
        $contents = (string)file_get_contents(dirname(__DIR__) . '/app/model/Photo.php');

        $this->assertStringNotContainsString("->field('p.*,", $contents);
        $this->assertStringContainsString('listPublishedField', $contents);
        $this->assertStringContainsString('detailPublishedField', $contents);
    }

    public function testDatabaseConnectionHasPerformanceOptions(): void
    {
        $contents = (string)file_get_contents(dirname(__DIR__) . '/config/database.php');

        $this->assertStringContainsString("'params'", $contents);
        $this->assertStringContainsString('PDO::ATTR_TIMEOUT', $contents);
        $this->assertStringContainsString('PDO::ATTR_PERSISTENT', $contents);
    }
}
