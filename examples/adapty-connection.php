<?php

// Модель выбирает подключение. Сервис сохраняет событие и свойства в одной транзакции.

use App\Models\AdaptyEventProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AdaptyEvent extends Model
{
    protected $connection = 'adapty';

    protected $guarded = [];
}

// Сокращённый фрагмент AdaptyWebhookService::store().
function storeAdaptyEvent(array $payload): AdaptyEvent
{
    return DB::connection('adapty')->transaction(function () use ($payload) {
        $event = AdaptyEvent::create([
            'profile_id' => $payload['profile_id'] ?? null,
            'customer_user_id' => $payload['customer_user_id'] ?? null,
            'event_type' => $payload['event_type'] ?? null,
            'received_at' => now(),
        ]);

        $properties = $payload['event_properties'] ?? [];
        AdaptyEventProperty::create([
            'adapty_event_id' => $event->id,
            'transaction_id' => $properties['transaction_id'] ?? null,
            'currency' => $properties['currency'] ?? null,
        ]);

        return $event;
    });
}
