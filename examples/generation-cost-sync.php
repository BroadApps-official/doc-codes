<?php

// Прокси складывает цены попыток, затем бэкенд сохраняет сумму по job_id.

use App\Models\GenerationPhoto;

// Эквивалент части CostController::index() для одного client_task_id.
function sumAttemptCosts(iterable $attempts): ?float
{
    $total = 0.0;
    $hasCost = false;

    foreach ($attempts as $attempt) {
        if ($attempt->cost !== null) {
            $total += (float) $attempt->cost;
            $hasCost = true;
        }
    }

    return $hasCost ? round($total, 6) : null;
}

// Из GenerationCostSyncService::process(), после ответа прокси.
foreach ($photos as $photo) {
    $item = $costs[(string) $photo->job_id] ?? null;
    if (! is_array($item) || ! is_numeric($item['cost'] ?? null)) {
        continue;
    }

    $cost = round((float) $item['cost'], 4);
    if ($photo->generation_cost_usd === null || abs((float) $photo->generation_cost_usd - $cost) >= 0.00005) {
        GenerationPhoto::query()->whereKey($photo->id)->update([
            'generation_cost_usd' => $cost,
            'generation_cost_includes_attempts' => true,
        ]);
    }
}
