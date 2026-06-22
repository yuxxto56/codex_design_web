<?php

namespace tests;

use app\constant\ErrorCode;
use app\controller\AdminController;
use app\controller\ApiController;
use app\controller\BaseController;
use app\exception\BusinessException;
use PHPUnit\Framework\TestCase;

class TestableBaseController extends BaseController
{
    public function callSuccess($data = null)
    {
        return $this->success($data);
    }

    public function callError(int $code, $data = [])
    {
        return $this->error($code, $data);
    }

    public function callBusinessError(BusinessException $e)
    {
        return $this->businessError($e);
    }

    public function callRunBusiness(callable $callback)
    {
        return $this->runBusiness($callback);
    }
}

class BaseControllerTest extends TestCase
{
    public function testBusinessControllersExtendBaseController(): void
    {
        $this->assertInstanceOf(BaseController::class, new ApiController());
        $this->assertInstanceOf(BaseController::class, new AdminController());
    }

    public function testSuccessResponseUsesUnifiedShape(): void
    {
        $response = (new TestableBaseController())->callSuccess(['id' => 1]);
        $payload = json_decode($response->getContent(), true);

        $this->assertSame(200, $response->getCode());
        $this->assertSame(['code' => 0, 'message' => 'ok', 'data' => ['id' => 1]], $payload);
    }

    public function testErrorResponseUsesErrorCodeMessage(): void
    {
        $response = (new TestableBaseController())->callError(ErrorCode::PHOTO_NOT_FOUND);
        $payload = json_decode($response->getContent(), true);

        $this->assertSame(200, $response->getCode());
        $this->assertSame(ErrorCode::PHOTO_NOT_FOUND, $payload['code']);
        $this->assertSame(ErrorCode::msg(ErrorCode::PHOTO_NOT_FOUND), $payload['message']);
        $this->assertSame([], $payload['data']);
    }

    public function testBusinessErrorResponseUsesExceptionCodeAndMessage(): void
    {
        $response = (new TestableBaseController())->callBusinessError(new BusinessException(ErrorCode::VISITOR_ID_REQUIRED));
        $payload = json_decode($response->getContent(), true);

        $this->assertSame(ErrorCode::VISITOR_ID_REQUIRED, $payload['code']);
        $this->assertSame(ErrorCode::msg(ErrorCode::VISITOR_ID_REQUIRED), $payload['message']);
        $this->assertSame([], $payload['data']);
    }

    public function testRunBusinessWrapsBusinessException(): void
    {
        $response = (new TestableBaseController())->callRunBusiness(function () {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        });
        $payload = json_decode($response->getContent(), true);

        $this->assertSame(ErrorCode::PHOTO_NOT_FOUND, $payload['code']);
        $this->assertSame(ErrorCode::msg(ErrorCode::PHOTO_NOT_FOUND), $payload['message']);
        $this->assertSame([], $payload['data']);
    }

    public function testBaseControllerProvidesRequiredParameterHelpers(): void
    {
        $controller = new TestableBaseController();

        $this->assertTrue(method_exists($controller, 'requirePostString'));
        $this->assertTrue(method_exists($controller, 'requirePostInt'));
        $this->assertTrue(method_exists($controller, 'optionalPostInt'));
        $this->assertTrue(method_exists($controller, 'requireGetInt'));
    }
}
