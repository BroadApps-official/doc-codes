# Данные и процессы MIU

Примеры PHP показывают, как бэкенд MIU создаёт задания, обращается к поставщикам, считает токены и себестоимость. В отдельных примерах используются модели Laravel и методы проекта, указанные в таблице.

| Файл | Что показывает | Источник фрагмента |
| --- | --- | --- |
| [adapty-connection.php](examples/adapty-connection.php) | Подключение для событий подписок | app/Models/AdaptyEvent.php и app/Services/AdaptyWebhookService.php |
| [generation-types.php](examples/generation-types.php) | Числовые коды типов генерации | app/Services/Enums/PhotoGenerationType.php и PhotoGenerationStatus.php |
| [generation-job.php](examples/generation-job.php) | Создание UUID и связь запуска с заданием | app/Services/LabModels/Seedance25Model.php, generate() |
| [provider-routing.php](examples/provider-routing.php) | Выбор, отправка и поиск следующего поставщика | app/Services/ProviderRoutingService.php, primaryFor() и nextFallback(), и app/Services/LabModels/Seedance25Model.php, sendRequest() |
| [provider-callback.php](examples/provider-callback.php) | Поиск задания по ID из обратного уведомления | app/Jobs/PhotoWebhookJob.php и app/Services/BotProcessorService.php |
| [template-token-price.php](examples/template-token-price.php) | Цена видео по шаблону и тарифу пользователя | app/Services/PriceService.php, getTemplateVideoCost() и applyVideoTariffMultiplier() |
| [lab-token-price.php](examples/lab-token-price.php) | Цена за секунду и за несколько результатов | app/Models/LabModel.php, priceForRule(), и app/Http/Controllers/Api/v1/LabController.php, price() |
| [token-balance.php](examples/token-balance.php) | Доступный баланс и какие задания входят в расход | app/Services/TokenLedgerService.php, availableBalance() и spent() |
| [token-reservation.php](examples/token-reservation.php) | Проверка остатка при одновременных запусках | app/Services/GenerationService.php, платная ветка createPhotoRequest(), сокращено |
| [proxy-cost-rules.php](examples/proxy-cost-rules.php) | Как прокси считает цену одной попытки | Прокси ИИ, app/Services/Pricing/PricingResolver.php и CostCalculator.php |
| [generation-cost-sync.php](examples/generation-cost-sync.php) | Сумма попыток по заданию и сохранение USD в основной базе | Прокси ИИ, CostController::index(), и app/Services/GenerationCostSyncService.php, process() |
| [workflow-report-cost.php](examples/workflow-report-cost.php) | Оценка расходов по справочнику сценариев | app/Services/WorkflowCompositionService.php, resolveUnitPurchaseCost(), и app/Services/GenerationCostReportService.php, build() |
| [catalog-publication.php](examples/catalog-publication.php) | Решение в очереди публикации каталога | app/Services/TemplateActivationService.php, decide() |
