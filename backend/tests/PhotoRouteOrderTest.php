<?php

use PHPUnit\Framework\TestCase;

class PhotoRouteOrderTest extends TestCase
{
    public function testPhotoRoutesUseQueryAndBodyParamsInsteadOfRestfulPathParams(): void
    {
        $route = file_get_contents(__DIR__ . '/../route/app.php');

        $this->assertStringContainsString("Route::get('api/photo'", $route);
        $this->assertStringContainsString("Route::post('api/photo/like'", $route);
        $this->assertStringContainsString("Route::post('api/photo/favorite'", $route);
        $this->assertStringNotContainsString("api/photos/:id", $route);
    }

    public function testRouteConfigRequiresExactDeclaredRoutes(): void
    {
        $config = include __DIR__ . '/../config/route.php';

        $this->assertTrue($config['route_complete_match']);
        $this->assertTrue($config['url_route_must']);
    }
}
