<?php

// Что меняется, когда сотрудник принимает решение по шаблону.

use App\Services\CatalogVisibilityTracker;

// Сокращённый фрагмент TemplateActivationService::decide().
// Шаблон и заявка уже загружены с блокировкой внутри транзакции.
$before = $template->only(['is_enabled']);
$template->update(['is_enabled' => $allow ? 1 : 0]);

$check->update([
    'approval_status' => $allow ? 'approved' : 'rejected',
    'reviewed_by' => $userId,
    'reviewed_at' => now(),
]);

$visibility = app(CatalogVisibilityTracker::class);
$visibility->recordSettingChanges(
    'template',
    $template->id,
    $before,
    $template->only(['is_enabled']),
    ['is_enabled'],
);
$visibility->syncTemplate($template->id);
