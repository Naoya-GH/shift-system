<?php
declare(strict_types=1);

namespace App\Controllers\Api;

abstract class ApiController
{
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    // JSONボディを連想配列として読み込む（不正なJSONの場合は空配列）
    protected function jsonBody(): array
    {
        $data = json_decode((string) file_get_contents('php://input'), true);

        return is_array($data) ? $data : [];
    }
}
