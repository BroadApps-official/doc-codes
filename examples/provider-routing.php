<?php

// Выбор маршрута Seedance и отправка запроса поставщику.

use App\Services\RelayService;

// Методы ProviderRoutingService. draw() учитывает веса и поддержку модели.
class ProviderRoutingExcerpt
{
    private const TERMINAL = 'kie';

    private array $decisions = [];
    private array $draws = [];

    // draw() и fallbacksAfter() остаются в ProviderRoutingService.

    public function primaryFor(string $jobId, ?string $model = null): string
    {
        if ($jobId === '') {
            return self::TERMINAL;
        }

        if (isset($this->decisions[$jobId])) {
            return $this->decisions[$jobId];
        }

        [$provider, $roll, $distribution] = $this->draw($model);

        $this->draws[$jobId] = ['roll' => $roll, 'distribution' => $distribution];

        return $this->decisions[$jobId] = $provider;
    }

    public function nextFallback(string $current, array $used = []): ?string
    {
        $used = array_map('strval', $used);
        $used[] = $current;

        foreach ($this->fallbacksAfter($current) as $candidate) {
            if (! in_array($candidate, $used, true)) {
                return $candidate;
            }
        }

        return null;
    }
}

// Фрагмент Seedance25Model::sendRequest(). RelayService применяет маршрутизацию.
$result = RelayService::run(
    provider: $provider,
    taskId: $jobId,
    serviceEndpoint: $serviceEndpoint,
    payload: $payload,
    callbackUrl: url('api/photoWebhook/'.$jobId),
);

// У Kie номер принятой задачи приходит в data.taskId.
// Другие поставщики могут вернуть request_id или uid.
$providerTaskId = RelayService::providerTaskId($result ?? [], $provider);
