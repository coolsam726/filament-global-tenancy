#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Generate resources/lang/{locale}/tenancy.php for every Filament locale.
 *
 * Usage: php bin/generate-translations.php
 */
$packageRoot = dirname(__DIR__);
$filamentLang = $packageRoot.'/vendor/filament/filament/resources/lang';

if (! is_dir($filamentLang)) {
    fwrite(STDERR, "Filament lang path not found: {$filamentLang}\n");
    exit(1);
}

$locales = array_values(array_filter(
    scandir($filamentLang) ?: [],
    fn (string $name): bool => $name !== '.' && $name !== '..' && is_dir("{$filamentLang}/{$name}"),
));

sort($locales);

/** @var array<string, array{invalid_exclude: string, missing_model: string}> $translations */
$translations = [
    'en' => [
        'invalid_exclude' => 'Global Tenancy exclude entries must be Filament PanelProvider class names. Invalid: :entry',
        'missing_model' => 'Global Tenancy is enabled but no tenant model is configured. Set filament-global-tenancy.model or call GlobalTenancy::model().',
    ],
];

// Common locales — keep English for the rest (keys are developer-facing).
$localized = [
    'ar' => [
        'invalid_exclude' => 'يجب أن تكون إدخالات الاستثناء في Global Tenancy أسماء فئات PanelProvider. غير صالح: :entry',
        'missing_model' => 'تم تفعيل Global Tenancy دون تعيين نموذج المستأجر. عيّن filament-global-tenancy.model أو استدعِ GlobalTenancy::model().',
    ],
    'de' => [
        'invalid_exclude' => 'Global-Tenancy-Ausschlüsse müssen PanelProvider-Klassennamen sein. Ungültig: :entry',
        'missing_model' => 'Global Tenancy ist aktiviert, aber kein Tenant-Modell konfiguriert. Setzen Sie filament-global-tenancy.model oder rufen Sie GlobalTenancy::model() auf.',
    ],
    'es' => [
        'invalid_exclude' => 'Las exclusiones de Global Tenancy deben ser clases PanelProvider. Inválido: :entry',
        'missing_model' => 'Global Tenancy está habilitado pero no hay modelo de tenant. Configure filament-global-tenancy.model o llame a GlobalTenancy::model().',
    ],
    'fr' => [
        'invalid_exclude' => 'Les exclusions Global Tenancy doivent être des classes PanelProvider. Invalide : :entry',
        'missing_model' => 'Global Tenancy est activé sans modèle de locataire. Définissez filament-global-tenancy.model ou appelez GlobalTenancy::model().',
    ],
    'it' => [
        'invalid_exclude' => 'Le esclusioni di Global Tenancy devono essere classi PanelProvider. Non valido: :entry',
        'missing_model' => 'Global Tenancy è abilitato ma non è configurato un modello tenant. Imposta filament-global-tenancy.model o chiama GlobalTenancy::model().',
    ],
    'nl' => [
        'invalid_exclude' => 'Global Tenancy-uitsluitingen moeten PanelProvider-klassen zijn. Ongeldig: :entry',
        'missing_model' => 'Global Tenancy is ingeschakeld zonder tenantmodel. Stel filament-global-tenancy.model in of roep GlobalTenancy::model() aan.',
    ],
    'pt_BR' => [
        'invalid_exclude' => 'As exclusões do Global Tenancy devem ser classes PanelProvider. Inválido: :entry',
        'missing_model' => 'Global Tenancy está ativo sem modelo de tenant. Defina filament-global-tenancy.model ou chame GlobalTenancy::model().',
    ],
    'zh_CN' => [
        'invalid_exclude' => 'Global Tenancy 的排除项必须是 PanelProvider 类名。无效：:entry',
        'missing_model' => '已启用 Global Tenancy，但未配置租户模型。请设置 filament-global-tenancy.model 或调用 GlobalTenancy::model()。',
    ],
];

$translations = array_merge($translations, $localized);
$fallback = $translations['en'];
$written = 0;

foreach ($locales as $locale) {
    $strings = $translations[$locale] ?? $fallback;
    $dir = "{$packageRoot}/resources/lang/{$locale}";

    if (! is_dir($dir) && ! mkdir($dir, 0777, true) && ! is_dir($dir)) {
        fwrite(STDERR, "Unable to create {$dir}\n");
        exit(1);
    }

    $export = var_export($strings, true);
    $contents = <<<PHP
<?php

declare(strict_types=1);

return {$export};

PHP;

    file_put_contents("{$dir}/tenancy.php", $contents);
    $written++;
}

fwrite(STDOUT, "Wrote {$written} locale files under resources/lang.\n");
exit(0);
