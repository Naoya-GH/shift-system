<?php
declare(strict_types=1);

namespace App\Models;

class User
{
    public int $id;
    public string $name;
    public string $role;
    public string $password;
    public string $createdAt;

    public function __construct(int $id, string $name, string $role, string $password, string $createdAt)
    {
        $this->id        = $id;
        $this->name      = $name;
        $this->role      = $role;
        $this->password  = $password;
        $this->createdAt = $createdAt;
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }
}
