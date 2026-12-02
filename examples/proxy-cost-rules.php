<?php

// Стоимость попытки определяется правилом поставщика и метриками запроса.

use App\Models\AiRequest;
use App\Models\PriceRule;

class PricingResolverExcerpt
{
    public function resolve(AiRequest $request): array
    {
        $usageMetrics = $this->metricsFor($request);
        $rule = $this->findMatchingRule($request, $usageMetrics);

        if ($rule) {
            return [
                'price_rule' => $rule,
                'cost' => $this->applyDiscount(
                    $this->calculator->calculate($rule, $usageMetrics),
                    $request,
                ),
                'usage_metrics' => $usageMetrics,
            ];
        }

        return ['price_rule' => null, 'cost' => null, 'usage_metrics' => $usageMetrics];
    }
}

class CostCalculatorExcerpt
{
    public function calculate(PriceRule $rule, array $context): float
    {
        return match ($rule->pricing_type) {
            'flat' => (float) $rule->unit_price,
            'per_unit' => (float) $rule->unit_price * $this->quantity($rule, $context),
            'tiered' => $this->calculateTiered($rule, $context),
            default => 0.0,
        };
    }
}
