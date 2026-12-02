<?php

// Справочная цена простого сценария или сумма этапов для отдельного отчёта.

use App\Models\Workflow;

// Сокращённый фрагмент WorkflowCompositionService для загруженных связей.
function unitPurchaseCost(Workflow $workflow, array $stack = []): float
{
    if (in_array((int) $workflow->id, $stack, true)) {
        return 0.0;
    }

    if ($workflow->componentWorkflows->isEmpty()) {
        return round((float) ($workflow->purchasePrice?->purchase_cost_usd ?? 0), 3);
    }

    $stack[] = (int) $workflow->id;
    return round((float) $workflow->componentWorkflows->sum(function (Workflow $component) use ($stack) {
        $override = $component->pivot->purchase_cost_usd ?? null;
        if ($override !== null) {
            return round((float) $override, 3);
        }

        return $component->componentWorkflows->isNotEmpty()
            ? unitPurchaseCost($component, $stack)
            : 0.0;
    }), 3);
}

// Количество успешных генераций отчёт получает из generation_photos.
$totalCost = round($generationCount * unitPurchaseCost($workflow), 3);
