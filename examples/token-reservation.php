<?php

// Транзакция защищает баланс при одновременных платных запусках.

use App\Exceptions\InsufficientTokenBalanceException;
use App\Models\BotUser;
use App\Models\GenerationPhoto;
use App\Services\Enums\PhotoGenerationStatus;
use Illuminate\Support\Facades\DB;

class GenerationServiceExcerpt
{
    public function createPhotoRequest(array $data)
    {
        // NULL не попадает в расход (status_id <> 4), поэтому задаём статус до записи журнала.
        $data['status_id'] ??= PhotoGenerationStatus::inProgress->value;
        $cost = (int) ($data['base_cost'] ?? 0);
        $statusId = (int) ($data['status_id'] ?? PhotoGenerationStatus::inProgress->value);

        if ($cost <= 0 || ! empty($data['is_dummy']) || $statusId === PhotoGenerationStatus::error->value
            || ! isset($data['user_id'])) {
            return GenerationPhoto::query()->create($data);
        }

        return DB::transaction(function () use ($data, $cost): GenerationPhoto {
            $user = BotUser::query()
                ->withoutGlobalScope('stat_application')
                ->lockForUpdate()
                ->findOrFail($data['user_id']);
            $spent = (int) GenerationPhoto::query()
                ->withoutGlobalScope('stat_application')
                ->where('user_id', $user->id)
                ->where('is_dummy', 0)
                ->where('status_id', '<>', PhotoGenerationStatus::error->value)
                ->sum('base_cost');
            $available = (int) ($user->max_photos ?? 0) - $spent;

            if ($available < $cost) {
                throw new InsufficientTokenBalanceException;
            }

            return GenerationPhoto::query()->create($data);
        }, 3);
    }
}
