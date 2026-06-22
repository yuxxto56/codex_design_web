<?php

namespace tests;

use PHPUnit\Framework\TestCase;

class ControllerArchitectureTest extends TestCase
{
    public function testBusinessControllersDoNotCallApiResponseHelpersDirectly(): void
    {
        $controllerDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'controller';
        $files = glob($controllerDir . DIRECTORY_SEPARATOR . '*Controller.php') ?: [];
        $violations = [];

        foreach ($files as $file) {
            if (basename($file) === 'BaseController.php') {
                continue;
            }

            $contents = (string)file_get_contents($file);
            if (preg_match_all('/\b(json|api_success|api_error)\s*\(/', $contents, $matches, PREG_OFFSET_CAPTURE)) {
                foreach ($matches[0] as [$match, $offset]) {
                    $line = substr_count(substr($contents, 0, $offset), "\n") + 1;
                    $violations[] = basename($file) . ':' . $line . ' ' . $match;
                }
            }
        }

        $this->assertSame([], $violations, 'Business controllers should use BaseController response helpers.');
    }
}
