<?php

// Порядок выбора цены видео и поправка тарифа.

use App\Models\BotUser;
use App\Models\Template;

class PriceServiceExcerpt
{
    public static function getQualitySelectionCost(Template $template, ?string $resolution): ?int
    {
        if (! $template->is_quality_selection_enabled
            || ! in_array((string) $template->template_type_id, ['nbpro_seedance25', 'nbpro_seedance2', 'seedance25', 'seedance2', 'seedance25flash'], true)
            || ! in_array((string) $resolution, $template->template_type_id === 'seedance25flash' ? ['480p', '720p'] : ['480p', '720p', '1080p', '4k'], true)) {
            return null;
        }

        $cost = (int) ($template->quality_resolution_costs[$resolution] ?? 0);

        return $cost > 0 ? $cost : null;
    }

    public static function getTemplateVideoCost(
        Template $template,
        ?string $resolution,
        BotUser $botUser,
        float $fallbackPrice,
    ): float {
        $qualityCost = self::getQualitySelectionCost($template, $resolution);

        if ($qualityCost !== null) {
            return self::applyVideoTariffMultiplier($qualityCost, $botUser);
        }

        if ((int) $template->tokens > 0) {
            return self::applyVideoTariffMultiplier((float) $template->tokens, $botUser);
        }

        return $fallbackPrice;
    }

    public static function applyVideoTariffMultiplier(float $basePrice, ?BotUser $botUser = null): float
    {
        if (! $botUser?->tariff || ! $botUser->tariff->hasVideoGenerationCostChange()) {
            return $basePrice;
        }

        $priceWithPercent = $basePrice * $botUser->tariff->videoGenerationCostMultiplier();

        return (float) self::roundToNearestFive($priceWithPercent);
    }

    public static function roundToNearestFive(float $value): float
    {
        return round($value / 5) * 5;
    }
}
