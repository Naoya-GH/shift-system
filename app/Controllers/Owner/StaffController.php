<?php
declare(strict_types=1);

namespace App\Controllers\Owner;

use App\Controllers\Controller;
use App\Helpers\Flash;
use App\Services\StaffAccountService;
use InvalidArgumentException;

class StaffController extends Controller
{
    public function index(): void
    {
        $this->render('owner/staff/index', [
            'staffList' => (new StaffAccountService())->listAll(),
        ]);
    }

    public function store(): void
    {
        $name     = (string) ($_POST['name'] ?? '');
        $role     = (string) ($_POST['role'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        try {
            (new StaffAccountService())->createStaff($name, $role, $password);
            Flash::set('スタッフアカウントを登録しました。');
        } catch (InvalidArgumentException $e) {
            Flash::set($e->getMessage());
        }

        header('Location: /owner/staff');
        exit;
    }
}
