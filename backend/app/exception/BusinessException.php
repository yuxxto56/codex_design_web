<?php

namespace app\exception;

use app\constant\ErrorCode;
use RuntimeException;

class BusinessException extends RuntimeException
{
    public function __construct(int $code)
    {
        parent::__construct(ErrorCode::msg($code), $code);
    }
}
