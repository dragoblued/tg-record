<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function findByLogin(string $login): ?User
    {
        return User::where('login', $login)->first();
    }

    public function findByChatId(string $chatId): ?User
    {
        return User::where('chat_id', $chatId)->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }
}
