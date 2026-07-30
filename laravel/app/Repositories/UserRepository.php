<?php

namespace App\Repositories;

use App\Models\User;
use Carbon\Carbon;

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

    public function findByTelegramId(int|string $telegramId): ?User
    {
        return User::where('chat_id', (string) $telegramId)->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function markPdAgree(User $user): void
    {
        $user->update([
            'pd_agree' => true,
            'pd_agree_at' => Carbon::now(),
        ]);
    }

    public function hasPdAgree(User $user): bool
    {
        return (bool) $user->pd_agree;
    }
}
