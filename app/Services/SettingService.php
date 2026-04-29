<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function getGlobalTheme(): array
    {
        return Cache::remember('setting.global_theme', 3600, function () {
            $theme = Setting::query()
                ->where('key', 'global_theme')
                ->value('value');

            return $this->mergeTheme($theme);
        });
    }

    public function updateGlobalTheme(array $validated): void
    {
        Setting::query()->updateOrCreate(
            ['key' => 'global_theme'],
            ['value' => $this->mergeTheme($validated)]
        );

        Cache::forget('setting.global_theme');
    }

    private function mergeTheme(?array $theme): array
    {
        return array_replace_recursive($this->defaults(), $theme ?? []);
    }

    private function defaults(): array
    {
        return [
            'primary_color' => '#2563eb',
            'secondary_color' => '#0f766e',
            'text_color' => '#111827',
            'gradient' => [
                'direction' => 'to right',
                'colors' => ['primary', 'secondary'],
            ],
        ];
    }
}
