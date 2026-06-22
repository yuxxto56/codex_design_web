<?php

if (!function_exists('api_success')) {
    function api_success($data = null, string $message = 'ok'): array
    {
        return [
            'code' => 0,
            'message' => $message,
            'data' => $data,
        ];
    }
}

if (!function_exists('api_error')) {
    function api_error(string $message, int $code = 400, $data = []): array
    {
        return [
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ];
    }
}
