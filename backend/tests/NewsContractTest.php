<?php

namespace tests;

use PHPUnit\Framework\TestCase;

class NewsContractTest extends TestCase
{
    public function testNewsRoutesUseQueryAndPostBodyParams(): void
    {
        $route = file_get_contents(__DIR__ . '/../route/app.php');

        $this->assertStringContainsString("Route::get('api/news'", $route);
        $this->assertStringContainsString("Route::get('api/news/detail'", $route);
        $this->assertStringContainsString("Route::post('api/admin/news/create'", $route);
        $this->assertStringContainsString("Route::post('api/admin/news/update'", $route);
        $this->assertStringContainsString("Route::post('api/admin/news/delete'", $route);
        $this->assertStringNotContainsString('api/news/:id', $route);
    }

    public function testNewsSchemaUsesProjectDatabaseRules(): void
    {
        $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');

        $this->assertMatchesRegularExpression('/CREATE TABLE news[\s\S]*ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT=/i', $schema);
        $this->assertMatchesRegularExpression('/news[\s\S]*published_at\s+INT\(10\)\s+NOT\s+NULL\s+DEFAULT\s+0/i', $schema);
        $this->assertMatchesRegularExpression('/news[\s\S]*created_at\s+INT\(10\)\s+NOT\s+NULL\s+DEFAULT\s+0/i', $schema);
        $this->assertMatchesRegularExpression('/news[\s\S]*updated_at\s+INT\(10\)\s+NOT\s+NULL\s+DEFAULT\s+0/i', $schema);
        $this->assertMatchesRegularExpression('/news[\s\S]*status\s+TINYINT\(1\)\s+NOT\s+NULL\s+DEFAULT\s+1/i', $schema);
    }
}
