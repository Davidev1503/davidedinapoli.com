<?php

namespace App\Repositories;

class UserRepo {
    public function findAll(): array {
        // Qui in futuro userai PDO per interrogare il database
        return [
            ['id' => 1, 'name' => 'Davide'],
            ['id' => 2, 'name' => 'Marco']
        ];
    }
}