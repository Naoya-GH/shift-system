<?php
declare(strict_types=1);

namespace App\Controllers\Owner;

use App\Controllers\Controller;
use App\Helpers\Calendar;
use App\Helpers\Flash;
use App\Services\DayLabelService;
use App\Services\OwnerShiftService;

class ShiftController extends Controller
{
    public function show(): void
    {
        $yearMonth = (string) ($_GET['month'] ?? Calendar::currentMonth());

        $view      = (new OwnerShiftService())->getMonthView($yearMonth);
        $dayLabels = (new DayLabelService())->getMonthLabels($yearMonth);

        $this->render('owner/shifts', [
            'yearMonth'     => $yearMonth,
            'dates'         => $view['dates'],
            'staffList'     => $view['staffList'],
            'cells'         => $view['cells'],
            'statusCounts'  => $view['statusCounts'],
            'dayLabels'     => $dayLabels,
        ]);
    }

    // 確定シフトのみを対象にした印刷用シート（ナビ等を持たない単独ページ）
    public function printView(): void
    {
        $yearMonth = (string) ($_GET['month'] ?? Calendar::currentMonth());
        $view      = (new OwnerShiftService())->getPrintView($yearMonth);

        $staffList = $view['staffList'];
        $dates     = $view['dates'];
        $cellText  = $view['cellText'];
        $footnotes = $view['footnotes'];
        $dayLabels = (new DayLabelService())->getMonthLabels($yearMonth);

        require VIEWS_PATH . '/owner/print.php';
    }

    public function save(): void
    {
        $this->persist(false);
    }

    public function confirm(): void
    {
        $this->persist(true);
    }

    // 表示中の月の全日付について、その日にチェックされたスタッフとその日の予定を一括で反映する
    private function persist(bool $confirmed): void
    {
        $yearMonth      = (string) ($_POST['month'] ?? Calendar::currentMonth());
        $assignedByDate = $_POST['assigned'] ?? [];
        $labelsByDate   = $_POST['dayLabel'] ?? [];
        $service        = new OwnerShiftService();

        foreach (Calendar::daysInMonth($yearMonth) as $date) {
            $userIds = is_array($assignedByDate[$date] ?? null) ? $assignedByDate[$date] : [];
            $service->saveDay($date, array_map('intval', $userIds), $confirmed);
        }

        (new DayLabelService())->saveMonth(is_array($labelsByDate) ? $labelsByDate : []);

        Flash::set($confirmed ? 'シフトを確定しました。' : 'シフトを保存しました。');
        header('Location: /owner/shifts?month=' . urlencode($yearMonth));
        exit;
    }
}
