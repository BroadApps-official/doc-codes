<?php

// Выбор правила, цена за один результат и итог за все результаты.

// Первое подходящее правило с условиями имеет приоритет.
// Правила перебираются в порядке sort_order.
function selectPriceRule(iterable $rules, callable $matchesConditions): ?object
{
    $baseRule = null;
    foreach ($rules as $rule) {
        if (empty($rule->conditions)) {
            $baseRule ??= $rule;
            continue;
        }

        if ($matchesConditions($rule->conditions)) {
            return $rule;
        }
    }

    return $baseRule;
}

// Фрагмент LabModel::priceForRule(). Длительности уже определены.
$price = $rule->price;
if (($rule->price_type ?? 'per_result') === 'per_second' && ! empty($rule->duration_param)) {
    $price = $rule->price * ($baseSeconds + $extraSeconds);
}

// LabController запрашивает цену с учётом правил модели и тарифа.
$resolved = $labModel->resolvePrice($params, $user, $videoDuration);
$pricePerItem = $resolved['price'];
$totalPrice = $pricePerItem * $numberOfResults;
