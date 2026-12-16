<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Enable Global Tenancy
    |--------------------------------------------------------------------------
    |
    | This package is opt-in. When disabled, Filament panels are left exactly
    | as you defined them in each PanelProvider — no tenant() calls are
    | injected. Flip this to true once your tenant model, user membership,
    | and HasTenants contract are in place.
    |
    */

    'enabled' => false,

    /*
    |--------------------------------------------------------------------------
    | Auto Register
    |--------------------------------------------------------------------------
    |
    | When enabled and this value is true, the package registers a single
    | Panel::configureUsing callback during boot. That callback applies
    | tenancy to every panel that is created afterward.
    |
    | Set this to false if you prefer to call GlobalTenancy::make()->applyTo()
    | yourself, or if you wire tenancy through a custom service provider.
    |
    */

    'auto_register' => true,

    /*
    |--------------------------------------------------------------------------
    | Tenant Model
    |--------------------------------------------------------------------------
    |
    | The Eloquent model that represents a tenant in your application. This
    | is passed straight through to Filament's Panel::tenant() method, so it
    | should implement Filament\Models\Contracts\HasName (and any other
    | contracts your app needs).
    |
    | Required whenever "enabled" is true. A missing or invalid class will
    | throw Coolsam\GlobalTenancy\Exceptions\MissingTenantModel.
    |
    | Example: App\Models\Team::class
    |
    */

    'model' => null,

    /*
    |--------------------------------------------------------------------------
    | Tenant Slug Attribute
    |--------------------------------------------------------------------------
    |
    | The attribute Filament should use in tenant route parameters. When set
    | (for example to "slug"), panel URLs look like /admin/acme-corp instead
    | of /admin/1. Leave null to use the model's route key (usually the id).
    |
    | This maps to the $slugAttribute argument of Panel::tenant().
    |
    */

    'slug_attribute' => null,

    /*
    |--------------------------------------------------------------------------
    | Ownership Relationship
    |--------------------------------------------------------------------------
    |
    | Optional name of the relationship on tenant-owned resources that points
    | back to the tenant model (Filament's third argument to Panel::tenant()).
    | When null, Filament defaults to a relationship named after the tenant
    | model (e.g. "team" for App\Models\Team).
    |
    | Important: once any panel has tenancy, Filament scopes resources to the
    | current tenant unless a resource sets $isScopedToTenant = false. Use this
    | key when your models use a different relationship name; use
    | $isScopedToTenant = false when you only need tenant context (URLs /
    | Filament::getTenant()) and not row-level isolation.
    |
    */

    'ownership_relationship' => null,

    /*
    |--------------------------------------------------------------------------
    | Excluded Panel Providers
    |--------------------------------------------------------------------------
    |
    | Panels listed here will not receive global tenancy. Use fully-qualified
    | PanelProvider class names — not panel ids — so exclusions stay stable
    | when a panel's id or path changes.
    |
    | Panels that already call ->tenant() in their own provider are also
    | skipped automatically; you do not need to list them here.
    |
    | Example:
    |
    |     'exclude' => [
    |         \Modules\Learning\Providers\Filament\LearningPanelProvider::class,
    |         \App\Providers\Filament\PublicPanelProvider::class,
    |     ],
    |
    */

    'exclude' => [
        //
    ],

];
