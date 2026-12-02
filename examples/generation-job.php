<?php

// Из одного запуска создаётся отдельное задание с UUID на каждый результат.

use App\Services\Enums\PhotoGenerationStatus;
use Illuminate\Support\Str;

// Сокращённая ветка нового запуска из Seedance25Model::generate().
$job = $generationService->create([
    'user_id' => $user->id,
    'max_photos' => $numberOfResults,
    'generation_type_id' => $generationTypeId,
    'started_at' => now(),
    'status_id' => PhotoGenerationStatus::inProgress->value,
]);

for ($i = 0; $i < $numberOfResults; $i++) {
    $jobId = Str::uuid()->toString();
    $payload = $this->buildPayload($user, $params, jobId: $jobId);

    $photoRequest = $generationService->createPhotoRequest([
        'user_id' => $user->id,
        'generation_id' => $job->id,
        'job_id' => $jobId,
        'status_id' => PhotoGenerationStatus::inProgress->value,
        'template_id' => $templateId,
        'payload' => $payload,
        'generation_type_id' => $generationTypeId,
        'base_cost' => $basePrice,
        'started_at' => now(),
    ]);

    $this->sendRequest(
        payload: $payload,
        taskId: $photoRequest->id,
        jobId: $jobId,
        templateId: $templateId,
    );
}

return $job->id;
