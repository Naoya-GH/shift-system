<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Calendar;
use App\Services\AuthService;
use App\Services\StaffScheduleService;

class ScheduleController extends Controller
{
    public function show(): void
    {
        $yearMonth = $_GET['month'] ?? Calendar::currentMonth();
        $userId    = (new AuthService())->currentUser()->id;

        $schedule = (new StaffScheduleService())->getMonthSchedule($userId, $yearMonth);

        $this->render('staff/schedule', [
            'yearMonth' => $yearMonth,
            'weeks'     => Calendar::weeksGrid($yearMonth),
            'schedule'  => $schedule,
        ]);
    }
}
