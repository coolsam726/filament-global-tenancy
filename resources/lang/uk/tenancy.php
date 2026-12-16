<?php

declare(strict_types=1);

return [
    'invalid_exclude' => 'Global Tenancy exclude entries must be Filament PanelProvider class names. Invalid: :entry',
    'missing_model' => 'Global Tenancy is enabled but no tenant model is configured. Set filament-global-tenancy.model or call GlobalTenancy::model().',
];
