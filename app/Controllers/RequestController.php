<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Calendar;
use App\Helpers\Flash;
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

        (new ShiftRequestService())->saveMonth($userId, is_array($entries) ? $entries : []);

        Flash::set('シフト希望を保存しました。');
        header('Location: /request?month=' . urlencode($yearMonth));
        exit;
    }
}
