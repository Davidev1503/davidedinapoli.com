<?php

namespace App\Services;

use App\Repositories\UserRepo;

class UserService
{

    // Dependency Injection della Repository
    public function __construct(private UserRepo $userRepository)
    {
    }

    public function getAllUsers(): array
    {
        $users = $this->userRepository->findAll();
        $names = array_map(fn($u) => $u['name'], $users);
        return $names;
    }
}