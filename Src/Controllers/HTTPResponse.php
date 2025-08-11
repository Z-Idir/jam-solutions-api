<?php

namespace Controllers;
use App\EnvConfig;
use Exception;

class HTTPResponse {

    private static function withDebugBody(array $response): array {
        EnvConfig::setUp();
        if (!empty($_ENV['DEBUG_INCLUDE_BODY']) && $_ENV['DEBUG_INCLUDE_BODY'] == true) {
            $rawInput = file_get_contents('php://input');
            $decoded = json_decode($rawInput, true);
            $response['request_body'] = $decoded ?? $rawInput;
        }
        return $response;
    }

    public static function badRequest(Exception $error) {
        http_response_code(400);
        echo json_encode(self::withDebugBody([
            'success' => false,
            'error' => $error->getMessage()
        ]));
        exit;
    }

    public static function conflict(string $errorMessage) {
        http_response_code(409);
        echo json_encode(self::withDebugBody([
            'success' => false,
            'error' => $errorMessage
        ]));
        exit;
    }

    public static function notFound(string $errorMessage) {
        http_response_code(404);
        echo json_encode(self::withDebugBody([
            'success' => false,
            'error' => $errorMessage
        ]));
        exit;
    }

    public static function internalServerErr(string $errorMessage) {
        http_response_code(500);
        echo json_encode(self::withDebugBody([
            'success' => false,
            'error' => $errorMessage
        ]));
        exit;
    }

    public static function forbidden(string $errorMessage, array $body = []) {
        http_response_code(403);
        echo json_encode(self::withDebugBody(array_merge([
            'success' => false,
            'error' => $errorMessage
        ], $body)));
        exit;
    }

    public static function unauthorized(Exception $error) {
        http_response_code(401);
        echo json_encode(self::withDebugBody([
            'success' => false,
            'error' => $error->getMessage()
        ]));
        exit;
    }
}
