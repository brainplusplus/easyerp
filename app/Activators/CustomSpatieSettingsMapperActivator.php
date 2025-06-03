<?php

namespace App\Activators;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionProperty;
use Spatie\LaravelSettings\Events\LoadingSettings;
use Spatie\LaravelSettings\Exceptions\MissingSettings;
use Spatie\LaravelSettings\SettingsConfig;
use Spatie\LaravelSettings\SettingsMapper;
use Spatie\LaravelSettings\Support\Crypto;
/**
 * Temporary fix until the PR https://github.com/spatie/laravel-settings/pull/298 is merged.
 */
class CustomSpatieSettingsMapperActivator extends SettingsMapper
{
    /** @var array<string, SettingsConfig> */
    private array $configs = [];
    public function initialize(string $settingsClass): SettingsConfig
    {
        if ($this->has($settingsClass)) {
            return $this->configs[$settingsClass];
        }
        $config = new SettingsConfig($settingsClass);
        return $this->configs[$settingsClass] = $config;
    }
    public function has(string $settingsClass): bool
    {
        return array_key_exists($settingsClass, $this->configs);
    }
    public function load(string $settingsClass): Collection
    {
        $config = $this->getConfig($settingsClass);
        $properties = collect([]);
        // Attempt to load from database; fallback to default values if unavailable
        try {
            DB::connection()->getPdo();
            $settingsTableName = config('settings.repositories.database.table', 'settings') ?? 'settings';
            if (Schema::hasTable($settingsTableName)) {
                $properties = $this->fetchProperties(
                    $settingsClass,
                    $config->getReflectedProperties()->keys()
                );
            }
        } catch (\Exception $e) {}
        event(new LoadingSettings($settingsClass, $properties));
        $properties = $this->fillMissingSettingsWithDefaultValues($config, $properties);
        $this->ensureNoMissingSettings($config, $properties, 'loading');
        return $properties;
    }
    public function save(string $settingsClass, Collection $properties): Collection
    {
        $config = $this->getConfig($settingsClass);
        $this->ensureNoMissingSettings($config, $properties, 'saving');
        $notRejectedProperties = $properties->reject(fn ($payload, string $name) => $config->isLocked($name));
        $changedProperties = $notRejectedProperties->map(function ($payload, string $name) use ($config) {
            if ($cast = $config->getCast($name)) {
                $payload = $cast->set($payload);
            }
            if ($config->isEncrypted($name)) {
                $payload = Crypto::encrypt($payload);
            }
            return $payload;
        })->toArray();
        $config->getRepository()->updatePropertiesPayload(
            $config->getGroup(),
            $changedProperties
        );
        return $this->fetchProperties($settingsClass, $config->getLocked())->merge($notRejectedProperties);
    }
    private function fillMissingSettingsWithDefaultValues(SettingsConfig $config, Collection $properties): Collection
    {
        $config->getReflectedProperties()->keys()->diff($properties->keys())->each(function ($missingSetting) use ($config, &$properties) {
            $reflectionProperty = $config->getReflectedProperties()[$missingSetting];
            if ($reflectionProperty->hasDefaultValue() || $reflectionProperty->getType()->allowsNull()) {
                $properties->put($missingSetting, $reflectionProperty->getDefaultValue());
            }
        });
        return $properties;
    }
    private function ensureNoMissingSettings(SettingsConfig $config, Collection $properties, string $operation): void
    {
        $missingSettings = $config->getReflectedProperties()->keys()->diff($properties->keys())->toArray();
        if (!empty($missingSettings)) {
            throw MissingSettings::create($config->getName(), $missingSettings, $operation);
        }
    }
    private function getConfig(string $settingsClass): SettingsConfig
    {
        if (! $this->has($settingsClass)) {
            $this->initialize($settingsClass);
        }

        return $this->configs[$settingsClass];
    }
}
