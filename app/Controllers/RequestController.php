<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Calendar;
use App\Helpers\Flash;
use App\Helpers\ShiftSlots;
use App\Services\AuthService;
use App\Services\ShiftRequestService;

class RequestController extends Controller
{
    public function show(): void
    {
        $yearMonth = $_GET['month'] ?? Calendar::currentMonth();
        $userId    = (new AuthService())->currentUser()->id;

        $grid = (new ShiftRequestService())->getMonthGrid($userId, $yearMonth);

        $this->render('staff/request', [
            'yearMonth' => $yearMonth,
            'weeks'     => Calendar::weeksGrid($yearMonth),
            'grid'      => $grid,
        ]);
    }

    public function store(): void
    {
        $yearMonth = (string) ($_POST['month'] ?? Calendar::currentMonth());
        $userId    = (new AuthService())->currentUser()->id;
        $entries   = $_POST['entries'] ?? [];

        (new ShiftRequestService())->saveMonth($userId, $this->normalizeEntries(is_array($entries) ? $entries : []));

        Flash::set('シフト希望を保存しました。');
        header('Location: /request?month=' . urlencode($yearMonth));
        exit;
    }

    // フォームのプレースホルダー区分キー（区分なしを表す '_'）を実際の区分キー（''）に戻す
    private function normalizeEntries(array $entries): array
    {
        $normalized = [];
        foreach ($entries as $date => $slots) {
            if (!is_array($slots)) {
                continue;
            }
            foreach ($slots as $slot => $entry) {
                $normalized[$date][ShiftSlots::fromFieldKey((string) $slot)] = $entry;
            }
        }

        return $normalized;
    }
}
