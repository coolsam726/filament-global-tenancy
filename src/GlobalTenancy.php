<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy;

use Closure;
use Coolsam\GlobalTenancy\Exceptions\InvalidExcludeEntry;
use Coolsam\GlobalTenancy\Exceptions\MissingTenantModel;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Concerns\EvaluatesClosures;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;

class GlobalTenancy
{
    use EvaluatesClosures;

    protected static ?Closure $configureUsing = null;

    protected bool|Closure|null $enabled = null;

    /** @var class-string<Model>|Closure|null */
    protected string|Closure|null $model = null;

    protected string|Closure|null $slugAttribute = null;

    protected string|Closure|null $ownershipRelationship = null;

    /** @var list<class-string<PanelProvider>>|Closure|null */
    protected array|Closure|null $exclude = null;

    public static function configureUsing(Closure $callback): void
    {
        static::$configureUsing = $callback;
    }

    /**
     * @internal
     */
    public static function flushConfigureUsing(): void
    {
        static::$configureUsing = null;
    }

    public static function make(): static
    {
        $instance = app(static::class);

        if (static::$configureUsing instanceof Closure) {
            (static::$configureUsing)($instance);
        }

        return $instance;
    }

    public function enabled(bool|Closure $condition = true): static
    {
        $this->enabled = $condition;

        return $this;
    }

    /**
     * @param  class-string<Model>|Closure  $model
     */
    public function model(string|Closure $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function slugAttribute(string|Closure|null $attribute): static
    {
        $this->slugAttribute = $attribute;

        return $this;
    }

    public function ownershipRelationship(string|Closure|null $relationship): static
    {
        $this->ownershipRelationship = $relationship;

        return $this;
    }

    /**
     * @param  list<class-string<PanelProvider>>|Closure  $providers
     */
    public function exclude(array|Closure $providers): static
    {
        $this->exclude = $providers;

        return $this;
    }

    public function isEnabled(): bool
    {
        if ($this->enabled !== null) {
            return (bool) $this->evaluate($this->enabled);
        }

        return (bool) config('filament-global-tenancy.enabled', false);
    }

    /**
     * @return class-string<Model>
     */
    public function getModel(): string
    {
        $model = $this->model !== null
            ? $this->evaluate($this->model)
            : config('filament-global-tenancy.model');

        if (! is_string($model) || $model === '' || ! class_exists($model)) {
            throw MissingTenantModel::make();
        }

        /** @var class-string<Model> $model */
        return $model;
    }

    public function getSlugAttribute(): ?string
    {
        $attribute = $this->slugAttribute !== null
            ? $this->evaluate($this->slugAttribute)
            : config('filament-global-tenancy.slug_attribute');

        return is_string($attribute) && $attribute !== '' ? $attribute : null;
    }

    public function getOwnershipRelationship(): ?string
    {
        $relationship = $this->ownershipRelationship !== null
            ? $this->evaluate($this->ownershipRelationship)
            : config('filament-global-tenancy.ownership_relationship');

        return is_string($relationship) && $relationship !== '' ? $relationship : null;
    }

    /**
     * @return list<class-string<PanelProvider>>
     */
    public function getExclude(): array
    {
        $exclude = $this->exclude !== null
            ? $this->evaluate($this->exclude)
            : config('filament-global-tenancy.exclude', []);

        if (! is_array($exclude)) {
            return [];
        }

        /** @var list<class-string<PanelProvider>> $providers */
        $providers = [];

        foreach ($exclude as $entry) {
            if (! is_string($entry) || ! is_subclass_of($entry, PanelProvider::class)) {
                throw InvalidExcludeEntry::make($entry);
            }

            $providers[] = $entry;
        }

        return $providers;
    }

    /**
     * @return list<string>
     */
    public function resolveExcludedPanelIds(?Application $app = null): array
    {
        $app ??= app();
        $ids = [];

        foreach ($this->getExclude() as $providerClass) {
            /** @var PanelProvider $provider */
            $provider = $app->getProvider($providerClass) ?? new $providerClass($app);
            $panel = $provider->panel(Panel::make());
            $ids[] = $panel->getId();
        }

        return $ids;
    }

    public function applyTo(Panel $panel, ?array $excludedIds = null): void
    {
        $excludedIds ??= $this->resolveExcludedPanelIds();

        if (in_array($panel->getId(), $excludedIds, true)) {
            return;
        }

        if ($panel->hasTenancy()) {
            return;
        }

        $panel->tenant(
            $this->getModel(),
            $this->getSlugAttribute(),
            $this->getOwnershipRelationship(),
        );
    }
}
