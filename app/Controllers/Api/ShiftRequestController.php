<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Helpers\Calendar;
use App\Helpers\ShiftSlots;
use App\Services\AuthService;
use App\Services\ShiftRequestService;

// スタッフ本人のシフト希望のみを読み書きするAPI。
// ログイン必須（ルーティング側でrole=staffを要求）。他人のIDでの書き込みは常に拒否する。
class ShiftRequestController extends ApiController
{
    public function index(): void
    {
        $yearMonth = (string) ($_GET['month'] ?? Calendar::currentMonth());
        $userId    = (new AuthService())->currentUser()->id;

        $grid = (new ShiftRequestService())->getMonthGrid($userId, $yearMonth);

        $this->json([
            'ok'    => true,
            'month' => $yearMonth,
            'slots' => ShiftSlots::all(),
            'days'  => $grid,
        ]);
    }

    public function store(): void
    {
        $body          = $this->jsonBody();
        $currentUserId = (new AuthService())->currentUser()->id;

        // staff_id が指定されていて自分のIDと異なる場合は拒否する（他人の希望は書き込めない）
        if (isset($body['staff_id']) && (int) $body['staff_id'] !== $currentUserId) {
            $this->json(['ok' => false, 'error' => '他のスタッフの希望は登録できません。'], 403);
            return;
        }

        $entries = $body['entries'] ?? null;
        if (!is_array($entries)) {
            $this->json(['ok' => false, 'error' => 'entries の形式が不正です。'], 422);
            return;
        }

        (new ShiftRequestService())->saveMonth($currentUserId, $entries);

        $this->json(['ok' => true]);
    }
}
