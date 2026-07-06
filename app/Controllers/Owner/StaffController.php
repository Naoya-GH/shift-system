<?php
declare(strict_types=1);

namespace App\Controllers\Owner;

use App\Controllers\Controller;
use App\Helpers\Flash;
use App\Services\AuthService;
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
        $name        = (string) ($_POST['name'] ?? '');
        $displayName = (string) ($_POST['display_name'] ?? '');
        $role        = (string) ($_POST['role'] ?? '');
        $password    = (string) ($_POST['password'] ?? '');

        try {
            (new StaffAccountService())->createStaff($name, $displayName, $role, $password);
            Flash::set('スタッフアカウントを登録しました。');
        } catch (InvalidArgumentException $e) {
            Flash::set($e->getMessage());
        }

        header('Location: /owner/staff');
        exit;
    }

    // スタッフ管理画面での並び替え（隣と入れ替え）。この並び順がシフト作成画面・確定シフト表にも反映される
    public function reorder(): void
    {
        $userId    = (int) ($_POST['user_id'] ?? 0);
        $direction = (string) ($_POST['direction'] ?? '');

        $service = new StaffAccountService();
        if ($direction === 'up') {
            $service->moveUp($userId);
        } elseif ($direction === 'down') {
            $service->moveDown($userId);
        }

        header('Location: /owner/staff');
        exit;
    }

    public function delete(): void
    {
        $userId        = (int) ($_POST['user_id'] ?? 0);
        $currentUserId = (new AuthService())->currentUser()->id;

        try {
            (new StaffAccountService())->deleteStaff($userId, $currentUserId);
            Flash::set('スタッフアカウントを削除しました。');
        } catch (InvalidArgumentException $e) {
            Flash::set($e->getMessage());
        }

        header('Location: /owner/staff');
        exit;
    }

    public function rename(): void
    {
        $userId      = (int) ($_POST['user_id'] ?? 0);
        $name        = (string) ($_POST['name'] ?? '');
        $displayName = (string) ($_POST['display_name'] ?? '');

        try {
            (new StaffAccountService())->renameStaff($userId, $name, $displayName);
            Flash::set('氏名を変更しました。');
        } catch (InvalidArgumentException $e) {
            Flash::set($e->getMessage());
        }

        header('Location: /owner/staff');
        exit;
    }
}
