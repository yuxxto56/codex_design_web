<?php

namespace app\controller;

use app\constant\ErrorCode;
use app\exception\BusinessException;
use think\facade\Request;
use think\Response;

class BaseController
{
    protected function success($data = null)
    {
        return Response::create(api_success($data), 'json');
    }

    protected function error(int $code, $data = [])
    {
        return Response::create(api_error(ErrorCode::msg($code), $code, $data), 'json');
    }

    protected function businessError(BusinessException $e)
    {
        return Response::create(api_error($e->getMessage(), $e->getCode()), 'json');
    }

    protected function runBusiness(callable $callback)
    {
        try {
            return $this->success($callback());
        } catch (BusinessException $e) {
            return $this->businessError($e);
        }
    }

    protected function getInt(string $name, int $default = 0): int
    {
        return (int)Request::get($name, $default);
    }

    protected function requireGetInt(string $name, int $errorCode): int
    {
        $value = $this->getInt($name);
        if ($value <= 0) {
            throw new BusinessException($errorCode);
        }

        return $value;
    }

    protected function getString(string $name, string $default = ''): string
    {
        return trim((string)Request::get($name, $default));
    }

    protected function postInt(string $name, int $default = 0): int
    {
        return (int)Request::post($name, $default);
    }

    protected function optionalPostInt(string $name, int $default = 0): int
    {
        return $this->postInt($name, $default);
    }

    protected function requirePostInt(string $name, int $errorCode): int
    {
        $value = $this->postInt($name);
        if ($value <= 0) {
            throw new BusinessException($errorCode);
        }

        return $value;
    }

    protected function postString(string $name, string $default = ''): string
    {
        return trim((string)Request::post($name, $default));
    }

    protected function requirePostString(string $name, int $errorCode): string
    {
        $value = $this->postString($name);
        if ($value === '') {
            throw new BusinessException($errorCode);
        }

        return $value;
    }
}
