<?php
// Formato común de TODAS las respuestas:
// { "status": "success|error", "code": 200, "message": "...", "data": ... }
class ApiResponse
{
    public static function success(int $code, string $message, mixed $data = null): void
    {
        self::send('success', $code, $message, $data);
    }

    public static function error(int $code, string $message): void
    {
        self::send('error', $code, $message, null);   // en los errores, data va a null
    }

    private static function send(string $status, int $code, string $message, mixed $data): void
    {
        http_response_code($code);          // el código HTTP real que recibe el cliente
        if ($code === 204) {
            return;                         // 204 No Content: por definición, sin cuerpo
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            ['status' => $status, 'code' => $code, 'message' => $message, 'data' => $data],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT   // tildes legibles y JSON indentado
        );
    }
}
