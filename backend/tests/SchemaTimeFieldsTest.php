<?php

namespace tests;

use PHPUnit\Framework\TestCase;

class SchemaTimeFieldsTest extends TestCase
{
    public function testDateFieldsUseIntTimestampsWithDefaultZero(): void
    {
        $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');

        $this->assertStringNotContainsString('DATETIME', $schema);
        $this->assertStringNotContainsString('DATE NULL', $schema);
        $this->assertMatchesRegularExpression('/created_at\s+INT\(10\)\s+NOT\s+NULL\s+DEFAULT\s+0/i', $schema);
        $this->assertMatchesRegularExpression('/updated_at\s+INT\(10\)\s+NOT\s+NULL\s+DEFAULT\s+0/i', $schema);
        $this->assertMatchesRegularExpression('/shot_at\s+INT\(10\)\s+NOT\s+NULL\s+DEFAULT\s+0/i', $schema);
    }

    public function testEnumLikeFieldsUseTinyint(): void
    {
        $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');

        $this->assertStringNotContainsString('ENUM(', strtoupper($schema));
        $this->assertStringNotContainsString('status VARCHAR', $schema);
        $this->assertMatchesRegularExpression('/photo_interactions[\s\S]*type\s+TINYINT\(1\)\s+NOT\s+NULL\s+DEFAULT\s+1/i', $schema);
        $this->assertMatchesRegularExpression('/inquiries[\s\S]*status\s+TINYINT\(1\)\s+NOT\s+NULL\s+DEFAULT\s+1/i', $schema);
    }

    public function testTablesAndCoreFieldsHaveComments(): void
    {
        $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');
        foreach (['categories', 'photos', 'photo_interactions', 'inquiries', 'settings'] as $table) {
            $this->assertMatchesRegularExpression('/CREATE TABLE ' . $table . '[\s\S]*ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT=/i', $schema);
        }

        foreach (['id', 'created_at', 'updated_at', 'status', 'type', 'shot_at'] as $field) {
            $this->assertMatchesRegularExpression('/\b`?' . $field . '`?\b[\s\S]{0,120}COMMENT\s+\'/i', $schema);
        }
    }

    public function testSchemaDoesNotUseFulltextIndexesForCompatibility(): void
    {
        $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');

        $this->assertStringNotContainsString('FULLTEXT', strtoupper($schema));
    }
}
