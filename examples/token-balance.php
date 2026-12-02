<?php

// Лимит пользователя за вычетом заданий, учтённых в расходе.

use App\Models\BotUser;
use App\Models\GenerationPhoto;

class TokenLedgerServiceExcerpt
{
    public function availableBalance(BotUser $user): int
    {
        return max(0, (int) $user->max_photos - $this->spent($user));
    }

    private function spent(BotUser $user): int
    {
        return (int) GenerationPhoto::query()
            ->withoutGlobalScope('stat_application')
            ->where('user_id', $user->id)
            ->where('is_dummy', 0)
            ->where('status_id', '<>', 4)
            ->sum('base_cost');
    }
}
