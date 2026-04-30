<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    private const NAVBAR_VARIANTS = ['solid', 'glass', 'outline'];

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
        $merged = array_replace_recursive($this->defaults(), $theme ?? []);

        return $this->normalizeTheme($merged);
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
            'navbar' => [
                'brand_text' => 'CMS App',
                'brand_url' => '/admin/pages',
                'items' => [],
                'design' => [
                    'variant' => 'glass',
                    'accent_color' => '#2563eb',
                    'container_width' => 1120,
                    'padding_x' => 24,
                    'padding_y' => 14,
                    'border_radius' => 20,
                    'idle' => [
                        'background_color' => '#ffffff',
                        'text_color' => '#111827',
                        'border_color' => '#d7e3f0',
                        'shadow_opacity' => 12,
                    ],
                    'scroll' => [
                        'background_color' => '#ffffff',
                        'text_color' => '#111827',
                        'border_color' => '#cbd5e1',
                        'shadow_opacity' => 18,
                    ],
                    'dropdown_background_color' => '#ffffff',
                    'dropdown_text_color' => '#111827',
                ],
            ],
        ];
    }

    private function normalizeTheme(array $theme): array
    {
        $theme['navbar'] = $this->normalizeNavbar($theme['navbar'] ?? []);

        return $theme;
    }

    private function normalizeNavbar(array $navbar): array
    {
        $defaults = $this->defaults()['navbar'];
        $navbar = array_replace_recursive($defaults, $navbar);

        $navbar['brand_text'] = $this->normalizeString($navbar['brand_text'] ?? '', $defaults['brand_text']);
        $navbar['brand_url'] = $this->normalizePath($navbar['brand_url'] ?? '', $defaults['brand_url']);
        $navbar['items'] = collect($navbar['items'] ?? [])
            ->filter(fn ($item) => is_array($item))
            ->map(fn (array $item) => $this->normalizeNavbarItem($item))
            ->values()
            ->all();

        $design = $navbar['design'] ?? [];
        $legacyBackground = $this->normalizeHex($design['background_color'] ?? null, $defaults['design']['idle']['background_color']);
        $legacyText = $this->normalizeHex($design['text_color'] ?? null, $defaults['design']['idle']['text_color']);
        $legacyBorder = $this->normalizeHex($design['border_color'] ?? null, $defaults['design']['idle']['border_color']);
        $legacyShadow = $this->normalizeInt($design['shadow_opacity'] ?? null, $defaults['design']['idle']['shadow_opacity'], 0, 40);

        $navbar['design'] = [
            'variant' => in_array($design['variant'] ?? null, self::NAVBAR_VARIANTS, true)
                ? $design['variant']
                : $defaults['design']['variant'],
            'accent_color' => $this->normalizeHex($design['accent_color'] ?? null, $defaults['design']['accent_color']),
            'dropdown_background_color' => $this->normalizeHex($design['dropdown_background_color'] ?? null, $defaults['design']['dropdown_background_color']),
            'dropdown_text_color' => $this->normalizeHex($design['dropdown_text_color'] ?? null, $defaults['design']['dropdown_text_color']),
            'container_width' => $this->normalizeInt($design['container_width'] ?? null, $defaults['design']['container_width'], 720, 1600),
            'padding_x' => $this->normalizeInt($design['padding_x'] ?? null, $defaults['design']['padding_x'], 0, 80),
            'padding_y' => $this->normalizeInt($design['padding_y'] ?? null, $defaults['design']['padding_y'], 0, 48),
            'border_radius' => $this->normalizeInt($design['border_radius'] ?? null, $defaults['design']['border_radius'], 0, 48),
            'idle' => [
                'background_color' => $this->normalizeHex($design['idle']['background_color'] ?? null, $legacyBackground),
                'text_color' => $this->normalizeHex($design['idle']['text_color'] ?? null, $legacyText),
                'border_color' => $this->normalizeHex($design['idle']['border_color'] ?? null, $legacyBorder),
                'shadow_opacity' => $this->normalizeInt($design['idle']['shadow_opacity'] ?? null, $legacyShadow, 0, 40),
            ],
            'scroll' => [
                'background_color' => $this->normalizeHex($design['scroll']['background_color'] ?? null, $legacyBackground),
                'text_color' => $this->normalizeHex($design['scroll']['text_color'] ?? null, $legacyText),
                'border_color' => $this->normalizeHex($design['scroll']['border_color'] ?? null, $legacyBorder),
                'shadow_opacity' => $this->normalizeInt($design['scroll']['shadow_opacity'] ?? null, $defaults['design']['scroll']['shadow_opacity'], 0, 40),
            ],
        ];

        return $navbar;
    }

    private function normalizeNavbarItem(array $item): array
    {
        return [
            'label' => $this->normalizeString($item['label'] ?? '', 'Menu'),
            'page_slug' => $this->normalizeNullableString($item['page_slug'] ?? null),
            'children' => collect($item['children'] ?? [])
                ->filter(fn ($child) => is_array($child))
                ->map(fn (array $child) => [
                    'label' => $this->normalizeString($child['label'] ?? '', 'Sub Menu'),
                    'page_slug' => $this->normalizeNullableString($child['page_slug'] ?? null),
                ])
                ->values()
                ->all(),
        ];
    }

    private function normalizeString(mixed $value, string $fallback): string
    {
        $normalized = trim((string) $value);

        return $normalized !== '' ? $normalized : $fallback;
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized !== '' ? $normalized : null;
    }

    private function normalizePath(mixed $value, string $fallback): string
    {
        $normalized = trim((string) $value);

        if ($normalized === '') {
            return $fallback;
        }

        return str_starts_with($normalized, '/') ? $normalized : '/' . ltrim($normalized, '/');
    }

    private function normalizeHex(mixed $value, string $fallback): string
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)
            ? strtolower($value)
            : $fallback;
    }

    private function normalizeInt(mixed $value, int $fallback, int $min, int $max): int
    {
        if (! is_numeric($value)) {
            return $fallback;
        }

        return max($min, min($max, (int) $value));
    }
}
