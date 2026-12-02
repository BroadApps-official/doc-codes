<?php

// Обратное уведомление закрывает попытку и находит задание по job_id.

use App\Models\GenerationPhoto;
use App\Services\BotProcessorService;
use App\Services\ProviderAttemptLogger;

// Фрагмент PhotoWebhookJob::handle() после нормализации ответа.
function finishProviderAttempt(array $data, string $jobId): void
{
    $isOk = in_array($data['status'] ?? null, ['OK', 'COMPLETED'], true);

    app(ProviderAttemptLogger::class)->finalize(
        jobId: $jobId,
        data: $data,
        isOk: $isOk,
        error: $isOk ? null : (is_string($data['error'] ?? null) ? $data['error'] : null),
    );

    (new BotProcessorService)->processPhotoWebhook($data, $jobId);
}

// Основной поиск и запись полученной цены в processPhotoWebhook().
function findGenerationForCallback(array $data, string $jobId): ?GenerationPhoto
{
    $job = GenerationPhoto::query()
        ->with(['template'])
        ->where('job_id', $jobId)
        ->first();

    // В том же обработчике сохраняется цена, когда она пришла в ответе.
    $vendorPrice = $data['vendor_price'] ?? null;
    if ($job && $vendorPrice && $vendorPrice > 0) {
        $job->update(['generation_cost_usd' => $vendorPrice]);
    }

    return $job;
}
