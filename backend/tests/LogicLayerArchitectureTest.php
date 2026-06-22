<?php

namespace tests;

use PHPUnit\Framework\TestCase;

class LogicLayerArchitectureTest extends TestCase
{
    public function testLogicLayerDoesNotCallThinkModelQueryMethodsDirectly(): void
    {
        $logicDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'logic';
        $files = glob($logicDir . DIRECTORY_SEPARATOR . '*.php') ?: [];
        $forbiddenPatterns = [
            '/\b[A-Z][A-Za-z0-9_]*::(?:alias|where|whereIn|leftJoin|field|order|page|select|find|create|destroy)\s*\(/',
        ];

        $violations = [];
        foreach ($files as $file) {
            $contents = (string)file_get_contents($file);
            foreach ($forbiddenPatterns as $pattern) {
                if (preg_match_all($pattern, $contents, $matches, PREG_OFFSET_CAPTURE)) {
                    foreach ($matches[0] as [$match, $offset]) {
                        $line = substr_count(substr($contents, 0, $offset), "\n") + 1;
                        $violations[] = basename($file) . ':' . $line . ' ' . $match;
                    }
                }
            }
        }

        $this->assertSame([], $violations, 'Logic layer must call model wrapper methods instead of ThinkPHP query APIs directly.');
    }
}
