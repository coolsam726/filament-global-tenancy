<?php

declare(strict_types=1);

return [
    'invalid_exclude' => 'Global Tenancy 的排除项必须是 PanelProvider 类名。无效：:entry',
    'missing_model' => '已启用 Global Tenancy，但未配置租户模型。请设置 filament-global-tenancy.model 或调用 GlobalTenancy::model()。',
];
