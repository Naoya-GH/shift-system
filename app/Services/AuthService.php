<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\SQLite\UserRepository;
use App\Repositories\UserRepositoryInterface;

class AuthService
{
    private UserRepositoryInterface $users;
    private static ?User $cachedUser = null;
    private static bool $cacheLoaded = false;

    public function __construct(?UserRepositoryInterface $users = null)
    {
        $this->users = $users ?? new UserRepository();
    }

    public function attempt(string $name, string $password): ?User
    {
        $user = $this->users->findByName($name);
        if ($user === null || !password_verify($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function login(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        self::$cachedUser  = $user;
        self::$cacheLoaded = true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_unset();
        session_destroy();
        self::$cachedUser  = null;
        self::$cacheLoaded = false;
    }

    public function currentUser(): ?User
    {
        if (self::$cacheLoaded) {
            return self::$cachedUser;
        }

        self::$cacheLoaded = true;
        $userId = $_SESSION['user_id'] ?? null;
        self::$cachedUser = $userId ? $this->users->findById((int) $userId) : null;

        return self::$cachedUser;
    }
}
