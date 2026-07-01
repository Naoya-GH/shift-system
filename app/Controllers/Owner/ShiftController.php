<?php
declare(strict_types=1);

namespace App\Controllers\Owner;

use App\Controllers\Controller;
use App\Helpers\Calendar;
use App\Helpers\Flash;
use App\Services\OwnerShiftService;

class ShiftController extends Controller
{
    public function show(): void
    {
        $workDate = $_GET['date'] ?? Calendar::today();

        $rows = (new OwnerShiftService())->getDayView($workDate);

        $this->render('owner/shifts', [
            'workDate' => $workDate,
            'rows'     => $rows,
        ]);
    }

    public function save(): void
    {
        $this->persist(false);
    }

    public function confirm(): void
    {
        $this->persist(true);
    }

    private function persist(bool $confirmed): void
    {
        $workDate = (string) ($_POST['date'] ?? Calendar::today());
        $assigned = $_POST['assigned'] ?? [];
        $userIds  = array_map('intval', is_array($assigned) ? $assigned : []);

        (new OwnerShiftService())->saveDay($workDate, $userIds, $confirmed);

        Flash::set($confirmed ? 'シフトを確定しました。' : 'シフトを保存しました。');
        header('Location: /owner/shifts?date=' . urlencode($workDate));
        exit;
    }
}
