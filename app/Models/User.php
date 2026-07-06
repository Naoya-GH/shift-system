<?php
declare(strict_types=1);

namespace App\Models;

class User
{
    public int $id;
    public string $name;
    public string $displayName;
    public string $role;
    public string $password;
    public string $createdAt;

    public function __construct(
        int $id,
        string $name,
        string $displayName,
        string $role,
        string $password,
        string $createdAt
    ) {
        $this->id          = $id;
        $this->name        = $name;
        $this->displayName = $displayName;
        $this->role        = $role;
        $this->password    = $password;
        $this->createdAt   = $createdAt;
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }
}
