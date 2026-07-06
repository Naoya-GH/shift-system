<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Calendar;
use App\Services\AuthService;
use App\Services\DayLabelService;
use App\Services\StaffScheduleService;

class ScheduleController extends Controller
{
    public function show(): void
    {
        $yearMonth = (string) ($_GET['month'] ?? Calendar::currentMonth());
        $tab       = ($_GET['tab'] ?? 'mine') === 'all' ? 'all' : 'mine';
        $service   = new StaffScheduleService();

        $data = [
            'yearMonth' => $yearMonth,
            'weeks'     => Calendar::weeksGrid($yearMonth),
            'tab'       => $tab,
        ];

        if ($tab === 'all') {
            $data['overview']  = $service->getMonthOverview($yearMonth);
            $data['dayLabels'] = (new DayLabelService())->getMonthLabels($yearMonth);
        } else {
            $userId           = (new AuthService())->currentUser()->id;
            $data['schedule'] = $service->getMonthSchedule($userId, $yearMonth);
        }

        $this->render('staff/schedule', $data);
    }
}
