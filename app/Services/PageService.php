<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageRevision;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PageService
{
    public function paginateAdminPages()
    {
        return $this->pageQueryForCurrentUser()
            ->select('id', 'title', 'slug', 'page_type', 'visibility', 'status', 'updated_at')
            ->latest()
            ->paginate(20);
    }

    public function createPayload(): array
    {
        $this->ensureCanCreatePages();

        return [
            'page' => null,
            'componentDefinitions' => $this->componentDefinitions(),
            'pageOptions' => $this->pageOptions(),
        ];
    }

    public function editPayload(Page $page): array
    {
        $this->ensureCanManagePage($page);

        return [
            'page' => $this->normalizeStoredPage($page),
            'componentDefinitions' => $this->componentDefinitions(),
            'pageOptions' => $this->pageOptions(),
        ];
    }

    public function create(array $data): Page
    {
        $this->ensureCanCreatePages();

        $payload = $this->buildPagePayload($data);
        $payload['slug'] = $payload['slug'] ?: $this->generateUniqueSlug($payload['title']);

        return Page::create($payload);
    }

    public function update(Page $page, array $data): Page
    {
        $this->ensureCanManagePage($page);

        // Simpan revisi sebelum update
        $this->createRevision($page);

        $payload = $this->buildPagePayload($data, $page);
        $page->update($payload);

        return $page->fresh();
    }

    /**
     * Simpan snapshot halaman ke tabel page_revisions.
     * Max 20 revisi per halaman — yang lebih lama akan dihapus.
     */
    public function createRevision(Page $page): PageRevision
    {
        $revision = PageRevision::create([
            'page_id' => $page->id,
            'user_id' => auth()->id(),
            'data' => json_encode($this->normalizeStoredPage($page)),
            'created_at' => now(),
        ]);

        // Hapus revisi yang melebihi batas 20
        $oldRevisionIds = PageRevision::where('page_id', $page->id)
            ->orderByDesc('created_at')
            ->skip(20)
            ->pluck('id');

        if ($oldRevisionIds->isNotEmpty()) {
            PageRevision::whereIn('id', $oldRevisionIds)->delete();
        }

        return $revision;
    }

    /**
     * Daftar revisi halaman (terbaru di atas).
     */
    public function listRevisions(Page $page)
    {
        $this->ensureCanManagePage($page);

        return PageRevision::where('page_id', $page->id)
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->take(20)
            ->get()
            ->map(fn (PageRevision $revision) => [
                'id' => $revision->id,
                'user_name' => $revision->user?->name ?? 'Sistem',
                'created_at' => $revision->created_at->toISOString(),
            ]);
    }

    /**
     * Rollback halaman ke revisi tertentu.
     */
    public function rollbackRevision(Page $page, PageRevision $revision): Page
    {
        $this->ensureCanManagePage($page);

        if ($revision->page_id !== $page->id) {
            throw new AuthorizationException('Revisi tidak sesuai dengan halaman ini.');
        }

        // Simpan revisi sebelum rollback
        $this->createRevision($page);

        $data = is_string($revision->data) ? json_decode($revision->data, true) : $revision->data;

        $page->update([
            'title' => $data['title'] ?? $page->title,
            'slug' => $data['slug'] ?? $page->slug,
            'page_type' => $data['page_type'] ?? $page->page_type,
            'layout' => $data['layout'] ?? $page->layout,
            'status' => $data['status'] ?? $page->status,
            'visibility' => $data['visibility'] ?? $page->visibility,
            'visibility_roles' => $data['visibility_roles'] ?? $page->visibility_roles,
            'meta_title' => $data['meta_title'] ?? $page->meta_title,
            'meta_description' => $data['meta_description'] ?? $page->meta_description,
            'meta_keywords' => $data['meta_keywords'] ?? $page->meta_keywords,
            'open_graph' => $data['open_graph'] ?? $page->open_graph,
            'builder_sections' => $data['builder_sections'] ?? $page->builder_sections,
            'data_schema' => $data['data_schema'] ?? $page->data_schema,
            'data_entries' => $data['data_entries'] ?? $page->data_entries,
            'data_query' => $data['data_query'] ?? $page->data_query,
        ]);

        return $page->fresh();
    }

    public function delete(Page $page): void
    {
        $this->ensureCanManagePage($page);
        $page->delete();
    }

    public function getPublishedPage(string $slug): array
    {
        $page = Page::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $this->ensureCanViewPage($page);

        $normalized = $this->normalizeStoredPage($page);

        return [
            'title' => $normalized['title'],
            'slug' => $normalized['slug'],
            'layout' => $normalized['layout'],
            'page_type' => $normalized['page_type'],
            'visibility' => $normalized['visibility'],
            'visibility_roles' => $normalized['visibility_roles'],
            'meta_title' => $normalized['meta_title'],
            'meta_description' => $normalized['meta_description'],
            'meta_keywords' => $normalized['meta_keywords'],
            'open_graph' => $normalized['open_graph'],
            'builder_sections' => $normalized['builder_sections'],
            'data_schema' => $normalized['data_schema'],
            'data_entries' => $this->applyDataQuery($normalized['data_entries'], $normalized['data_query']),
            'data_query' => $normalized['data_query'],
            'data_page_sources' => $this->publishedDataPages(),
        ];
    }

    public function componentDefinitions(): array
    {
        return [
            ['type' => 'hero_banner', 'label' => 'Banner Hero'],
            ['type' => 'text_block', 'label' => 'Blok Teks'],
            ['type' => 'image_showcase', 'label' => 'Galeri Gambar'],
            ['type' => 'video_embed', 'label' => 'Embed Video'],
            ['type' => 'card', 'label' => 'Card'],
            ['type' => 'dashboard_chart', 'label' => 'Grafik Dashboard'],
        ];
    }

    public function pageOptions(): array
    {
        return $this->pageQueryForCurrentUser()
            ->select('id', 'title', 'slug', 'page_type', 'status', 'data_schema', 'data_entries', 'data_query')
            ->orderBy('title')
            ->get()
            ->map(fn (Page $page) => [
                'id' => $page->id,
                'title' => $page->title,
                'slug' => $page->slug,
                'page_type' => $page->page_type ?? 'builder',
                'status' => $page->status,
                'data_schema' => $page->data_schema ?? [],
                'sample_entries' => array_slice($this->applyDataQuery($page->data_entries ?? [], $page->data_query ?? []), 0, 5),
            ])
            ->all();
    }

    private function pageQueryForCurrentUser()
    {
        $query = Page::query();
        $user = auth()->user();

        if ($user instanceof User && $user->isEditor()) {
            $query->whereIn('id', $user->editable_page_ids ?? []);
        }

        return $query;
    }

    private function ensureCanCreatePages(): void
    {
        $user = auth()->user();

        if ($user instanceof User && $user->isEditor()) {
            throw new AuthorizationException('Editor tidak memiliki akses untuk membuat halaman baru.');
        }
    }

    private function ensureCanManagePage(Page $page): void
    {
        $user = auth()->user();

        if ($user instanceof User && ! $user->canEditPage($page->id)) {
            throw new AuthorizationException('Anda tidak memiliki akses ke halaman ini.');
        }
    }

    private function ensureCanViewPage(Page $page): void
    {
        if (! $this->canCurrentUserViewPage($page)) {
            if (($page->visibility ?? 'public') === 'private' && ! auth()->check()) {
                throw new AuthorizationException('Halaman ini bersifat private.');
            }

            throw new AuthorizationException('Anda tidak memiliki akses ke halaman ini.');
        }
    }

    private function canCurrentUserViewPage(Page $page): bool
    {
        $visibility = $page->visibility ?? 'public';
        $roles = $page->visibility_roles ?? ['guest'];

        if ($visibility === 'public') {
            return true;
        }

        if ($visibility === 'private') {
            return auth()->check();
        }

        if ($visibility === 'role-based') {
            $currentRole = auth()->check()
                ? (auth()->user()?->role === 'admin' ? 'admin' : 'user')
                : 'guest';

            return in_array($currentRole, $roles, true);
        }

        return false;
    }

    private function buildPagePayload(array $data, ?Page $existing = null): array
    {
        $errors = [];
        $title = trim((string) ($data['title'] ?? ''));

        if ($title === '') {
            $errors['title'] = 'Judul halaman wajib diisi.';
        }

        $slug = $this->normalizeSlug($data['slug'] ?? null) ?: ($existing?->slug ?? null);
        $pageType = in_array($data['page_type'] ?? null, Page::PAGE_TYPES, true) ? $data['page_type'] : 'builder';
        $layout = in_array($data['layout'] ?? null, Page::LAYOUTS, true) ? $data['layout'] : ($existing?->layout ?? 'default');
        $status = in_array($data['status'] ?? null, Page::STATUSES, true) ? $data['status'] : ($existing?->status ?? 'draft');
        $visibility = in_array($data['visibility'] ?? null, Page::VISIBILITIES, true) ? $data['visibility'] : 'public';

        $visibilityRoles = collect($data['visibility_roles'] ?? [])
            ->filter(fn ($role) => in_array($role, Page::VISIBILITY_ROLES, true))
            ->values()
            ->all();

        if ($visibility === 'role-based' && $visibilityRoles === []) {
            $errors['visibility_roles'] = 'Visibility role-based memerlukan minimal satu role.';
        }

        $builderSections = $this->normalizeBuilderSections(
            $data['builder_sections'] ?? $existing?->builder_sections ?? [],
            $errors
        );

        $dataSchema = $this->normalizeDataSchema($data['data_schema'] ?? $existing?->data_schema ?? [], $errors);
        $dataEntries = $this->normalizeDataEntries($data['data_entries'] ?? $existing?->data_entries ?? [], $dataSchema, $errors);
        $dataQuery = $this->normalizeDataQuery($data['data_query'] ?? $existing?->data_query ?? [], $errors);

        if ($pageType === 'builder' && $builderSections === []) {
            $errors['builder_sections'] = 'Builder page memerlukan minimal satu section.';
        }

        if ($pageType === 'data' && $dataSchema === []) {
            $errors['data_schema'] = 'Data page memerlukan minimal satu field schema.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $openGraph = [
            'title' => $this->nullableString($data['open_graph']['title'] ?? $existing?->open_graph['title'] ?? null),
            'description' => $this->nullableString($data['open_graph']['description'] ?? $existing?->open_graph['description'] ?? null),
            'image' => $this->nullableString($data['open_graph']['image'] ?? $existing?->open_graph['image'] ?? null),
        ];

        $legacyContent = $this->legacyContentFromSections($builderSections);

        return [
            'title' => $title,
            'slug' => $slug,
            'page_type' => $pageType,
            'layout' => $layout,
            'status' => $status,
            'visibility' => $visibility,
            'visibility_roles' => $visibilityRoles,
            'meta_title' => $this->nullableString($data['meta_title'] ?? $existing?->meta_title ?? null),
            'meta_description' => $this->nullableString($data['meta_description'] ?? $existing?->meta_description ?? null),
            'meta_keywords' => $this->nullableString($data['meta_keywords'] ?? $existing?->meta_keywords ?? null),
            'open_graph' => $openGraph,
            'builder_sections' => $builderSections,
            'data_schema' => $dataSchema,
            'data_entries' => $dataEntries,
            'data_query' => $dataQuery,
            'content' => $legacyContent,
        ];
    }

    private function normalizeStoredPage(Page $page): array
    {
        $pageArray = $page->toArray();
        $ignoredErrors = [];
        $builderSections = $this->normalizeBuilderSections($page->builder_sections ?? [], $ignoredErrors);

        if ($builderSections === []) {
            $builderSections = $this->sectionsFromLegacyContent($page->content ?? []);
        }

        return [
            ...$pageArray,
            'page_type' => $page->page_type ?? 'builder',
            'visibility' => $page->visibility ?? 'public',
            'visibility_roles' => $page->visibility_roles ?? [],
            'open_graph' => $page->open_graph ?? ['title' => null, 'description' => null, 'image' => null],
            'builder_sections' => $builderSections,
            'data_schema' => $page->data_schema ?? [],
            'data_entries' => $page->data_entries ?? [],
            'data_query' => $page->data_query ?? ['filters' => [], 'sort_field' => null, 'sort_direction' => 'asc', 'limit' => null],
        ];
    }

    private function normalizeBuilderSections(mixed $sections, array &$errors): array
    {
        if (! is_array($sections)) {
            return [];
        }

        $allowedTypes = collect($this->componentDefinitions())->pluck('type')->all();

        return array_values(array_map(function ($section, int $sectionIndex) use (&$errors, $allowedTypes) {
            if (! is_array($section)) {
                $errors["builder_sections.{$sectionIndex}"] = 'Section harus berbentuk object.';
                return $this->emptySection();
            }

            $components = is_array($section['components'] ?? null)
                ? $section['components']
                : $this->flattenLegacyColumnsToComponents($section['columns'] ?? []);

            if ($components === []) {
                $errors["builder_sections.{$sectionIndex}.components"] = 'Section memerlukan minimal satu komponen.';
            }

            return [
                'name' => $this->nullableString($section['name'] ?? null) ?? "Section " . ($sectionIndex + 1),
                'row_mode' => in_array($section['row_mode'] ?? null, ['auto', 'dense', 'stack'], true) ? $section['row_mode'] : 'auto',
                'styles' => $this->normalizeStyleConfig($section['styles'] ?? []),
                'components' => array_values(array_map(function ($component, int $componentIndex) use (&$errors, $sectionIndex, $allowedTypes) {
                    if (! is_array($component)) {
                        $errors["builder_sections.{$sectionIndex}.components.{$componentIndex}"] = 'Komponen harus berbentuk object.';
                        return $this->emptyComponent();
                    }

                    $type = (string) ($component['type'] ?? '');
                    if (! in_array($type, $allowedTypes, true)) {
                        $errors["builder_sections.{$sectionIndex}.components.{$componentIndex}.type"] = 'Tipe komponen tidak valid.';
                        $type = 'text_block';
                    }

                    return [
                        'type' => $type,
                        'spans' => [
                            'desktop' => $this->normalizeSpan($component['spans']['desktop'] ?? 12),
                            'tablet' => $this->normalizeSpan($component['spans']['tablet'] ?? 12),
                            'mobile' => $this->normalizeSpan($component['spans']['mobile'] ?? 12),
                        ],
                        'data' => $this->normalizeComponentData($type, $component['data'] ?? []),
                        'styles' => $this->normalizeStyleConfig($component['styles'] ?? []),
                    ];
                }, $components, array_keys($components))),
            ];
        }, $sections, array_keys($sections)));
    }

    private function normalizeDataSchema(mixed $schema, array &$errors): array
    {
        if (! is_array($schema)) {
            return [];
        }

        $allowedTypes = ['text', 'number', 'date', 'boolean'];

        return array_values(array_map(function ($field, int $index) use (&$errors, $allowedTypes) {
            if (! is_array($field)) {
                $errors["data_schema.{$index}"] = 'Schema field harus berbentuk object.';
                return ['name' => "field_{$index}", 'label' => "Field {$index}", 'type' => 'text'];
            }

            $name = Str::snake(trim((string) ($field['name'] ?? '')));
            if ($name === '') {
                $name = "field_" . ($index + 1);
            }

            $type = in_array($field['type'] ?? null, $allowedTypes, true)
                ? $field['type']
                : 'text';

            return [
                'name' => $name,
                'label' => trim((string) ($field['label'] ?? '')) ?: Str::headline($name),
                'type' => $type,
            ];
        }, $schema, array_keys($schema)));
    }

    private function normalizeDataEntries(mixed $entries, array $schema, array &$errors): array
    {
        if (! is_array($entries)) {
            return [];
        }

        $fields = collect($schema)->pluck('type', 'name');

        return array_values(array_map(function ($entry, int $entryIndex) use ($fields, &$errors) {
            if (! is_array($entry)) {
                $errors["data_entries.{$entryIndex}"] = 'Data entry harus berbentuk object.';
                return [];
            }

            $normalized = [];

            foreach ($fields as $fieldName => $type) {
                $value = $entry[$fieldName] ?? null;
                $normalized[$fieldName] = match ($type) {
                    'number' => is_numeric($value) ? (float) $value : 0,
                    'boolean' => filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) ?? false,
                    'date' => $this->nullableString($value),
                    default => (string) ($value ?? ''),
                };
            }

            return $normalized;
        }, $entries, array_keys($entries)));
    }

    private function normalizeDataQuery(mixed $query, array &$errors): array
    {
        if (! is_array($query)) {
            $query = [];
        }

        $filters = collect($query['filters'] ?? [])
            ->filter(fn ($filter) => is_array($filter))
            ->map(fn ($filter) => [
                'field' => $this->nullableString($filter['field'] ?? null),
                'operator' => in_array($filter['operator'] ?? null, ['equals', 'contains', 'gt', 'lt'], true) ? $filter['operator'] : 'equals',
                'value' => $this->nullableString($filter['value'] ?? null),
            ])
            ->values()
            ->all();

        return [
            'filters' => $filters,
            'sort_field' => $this->nullableString($query['sort_field'] ?? null),
            'sort_direction' => in_array($query['sort_direction'] ?? null, ['asc', 'desc'], true) ? $query['sort_direction'] : 'asc',
            'limit' => is_numeric($query['limit'] ?? null) ? max(1, min(1000, (int) $query['limit'])) : null,
        ];
    }

    private function normalizeComponentData(string $type, mixed $data): array
    {
        if (! is_array($data)) {
            $data = [];
        }

        return match ($type) {
            'hero_banner' => [
                'title' => (string) ($data['title'] ?? ''),
                'subtitle' => (string) ($data['subtitle'] ?? ''),
                'background_mode' => in_array($data['background_mode'] ?? null, ['image', 'color', 'gradient'], true) ? $data['background_mode'] : 'color',
                'background_image' => (string) ($data['background_image'] ?? ''),
                'background_color' => $this->normalizeHexColorLoose($data['background_color'] ?? '#2563eb'),
                'background_gradient_from' => $this->normalizeHexColorLoose($data['background_gradient_from'] ?? '#2563eb'),
                'background_gradient_to' => $this->normalizeHexColorLoose($data['background_gradient_to'] ?? '#0f766e'),
                'overlay_opacity' => $this->normalizeOpacity($data['overlay_opacity'] ?? 0),
                'cta_text' => (string) ($data['cta_text'] ?? ''),
                'cta_url' => (string) ($data['cta_url'] ?? ''),
                'alignment' => in_array($data['alignment'] ?? null, ['left', 'center', 'right'], true) ? $data['alignment'] : 'left',
            ],
            'text_block' => [
                'heading_text' => (string) ($data['heading_text'] ?? ''),
                'heading_level' => in_array($data['heading_level'] ?? null, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $data['heading_level'] : 'h2',
                'body' => (string) ($data['body'] ?? ''),
                'align' => in_array($data['align'] ?? null, ['left', 'center', 'right'], true) ? $data['align'] : 'left',
            ],
            'image_showcase' => [
                'title' => (string) ($data['title'] ?? ''),
                'display_mode' => in_array($data['display_mode'] ?? null, ['single', 'grid', 'carousel'], true) ? $data['display_mode'] : 'single',
                'images' => array_values(array_filter(array_map(fn ($image) => is_array($image) ? [
                    'url' => (string) ($image['url'] ?? ''),
                    'caption' => (string) ($image['caption'] ?? ''),
                ] : null, $data['images'] ?? []))),
            ],
            'video_embed' => [
                'title' => (string) ($data['title'] ?? ''),
                'source_type' => in_array($data['source_type'] ?? null, ['youtube', 'local'], true) ? $data['source_type'] : 'youtube',
                'video_url' => (string) ($data['video_url'] ?? ''),
                'aspect_ratio' => in_array($data['aspect_ratio'] ?? null, ['16:9', '4:3', '1:1'], true) ? $data['aspect_ratio'] : '16:9',
                'description' => (string) ($data['description'] ?? ''),
            ],
            'card' => [
                'image' => (string) ($data['image'] ?? ''),
                'title' => (string) ($data['title'] ?? ''),
                'description' => (string) ($data['description'] ?? ''),
                'button_text' => (string) ($data['button_text'] ?? ''),
                'button_url' => (string) ($data['button_url'] ?? ''),
                'hover_effect' => in_array($data['hover_effect'] ?? null, ['lift', 'glow', 'border'], true) ? $data['hover_effect'] : 'lift',
            ],
            'dashboard_chart' => [
                'title' => (string) ($data['title'] ?? ''),
                'summary' => (string) ($data['summary'] ?? ''),
                'chart_type' => in_array($data['chart_type'] ?? null, ['bar', 'line', 'pie'], true) ? $data['chart_type'] : 'bar',
                'source_type' => in_array($data['source_type'] ?? null, ['internal', 'external'], true) ? $data['source_type'] : 'internal',
                'internal_page_slug' => (string) ($data['internal_page_slug'] ?? ''),
                'api_url' => (string) ($data['api_url'] ?? ''),
                'json_root' => (string) ($data['json_root'] ?? ''),
                'x_field' => (string) ($data['x_field'] ?? ''),
                'y_field' => (string) ($data['y_field'] ?? ''),
                'accent_color' => $this->normalizeHexColorLoose($data['accent_color'] ?? '#2563eb'),
            ],
            default => [],
        };
    }

    private function normalizeStyleConfig(mixed $styles): array
    {
        if (! is_array($styles)) {
            $styles = [];
        }

        return [
            'color_mode' => in_array($styles['color_mode'] ?? null, ['transparent', 'theme', 'custom', 'image'], true) ? $styles['color_mode'] : 'transparent',
            'theme_color' => in_array($styles['theme_color'] ?? null, ['primary', 'secondary', 'text'], true) ? $styles['theme_color'] : 'primary',
            'custom_color' => $this->normalizeHexColorLoose($styles['custom_color'] ?? '#ffffff'),
            'background_image' => (string) ($styles['background_image'] ?? ''),
            'gradient_type' => in_array($styles['gradient_type'] ?? null, ['none', 'linear', 'radial'], true) ? $styles['gradient_type'] : 'none',
            'gradient_angle' => is_numeric($styles['gradient_angle'] ?? null) ? (int) $styles['gradient_angle'] : 135,
            'gradient_stops' => array_values(array_map(
                fn ($stop) => [
                    'color' => $this->normalizeHexColorLoose($stop['color'] ?? '#2563eb'),
                    'position' => is_numeric($stop['position'] ?? null) ? max(0, min(100, (int) $stop['position'])) : 0,
                ],
                is_array($styles['gradient_stops'] ?? null) ? array_slice($styles['gradient_stops'], 0, 4) : [
                    ['color' => '#2563eb', 'position' => 0],
                    ['color' => '#0f766e', 'position' => 100],
                ],
            )),
            'padding' => $this->normalizeSpaceConfig($styles['padding'] ?? []),
            'margin' => $this->normalizeSpaceConfig($styles['margin'] ?? []),
            'border_width' => $this->normalizeSize($styles['border_width'] ?? 0, 0, 40),
            'border_color' => $this->normalizeHexColorLoose($styles['border_color'] ?? '#d7e3f0'),
            'border_radius' => $this->normalizeSize($styles['border_radius'] ?? 0, 0, 120),
            'width_value' => $this->normalizeSize($styles['width_value'] ?? 100, 0, 1600),
            'width_unit' => in_array($styles['width_unit'] ?? null, ['%', 'px'], true) ? $styles['width_unit'] : '%',
            'height' => $this->normalizeSize($styles['height'] ?? 0, 0, 1600),
            'opacity' => $this->normalizeOpacity($styles['opacity'] ?? 1),
            'shadow' => $this->normalizeSize($styles['shadow'] ?? 0, 0, 60),
        ];
    }

    private function normalizeSpaceConfig(mixed $space): array
    {
        if (! is_array($space)) {
            $space = [];
        }

        return [
            'top' => $this->normalizeSize($space['top'] ?? 0, 0, 200),
            'right' => $this->normalizeSize($space['right'] ?? 0, 0, 200),
            'bottom' => $this->normalizeSize($space['bottom'] ?? 0, 0, 200),
            'left' => $this->normalizeSize($space['left'] ?? 0, 0, 200),
        ];
    }

    private function normalizeSpan(mixed $span): int
    {
        return $this->normalizeSize($span, 1, 12);
    }

    private function normalizeSize(mixed $value, int $min, int $max): int
    {
        if (! is_numeric($value)) {
            return $min;
        }

        return max($min, min($max, (int) $value));
    }

    private function normalizeOpacity(mixed $value): float
    {
        if (! is_numeric($value)) {
            return 1;
        }

        return max(0, min(1, (float) $value));
    }

    private function normalizeHexColorLoose(mixed $value): string
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)
            ? strtolower($value)
            : '#ffffff';
    }

    private function nullableString(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized !== '' ? $normalized : null;
    }

    private function emptySection(): array
    {
        return [
            'name' => 'Section',
            'row_mode' => 'auto',
            'styles' => $this->normalizeStyleConfig([]),
            'components' => [$this->emptyComponent()],
        ];
    }

    private function emptyComponent(): array
    {
        return [
            'type' => 'text_block',
            'spans' => ['desktop' => 12, 'tablet' => 12, 'mobile' => 12],
            'data' => $this->normalizeComponentData('text_block', []),
            'styles' => $this->normalizeStyleConfig([]),
        ];
    }

    private function flattenLegacyColumnsToComponents(mixed $columns): array
    {
        if (! is_array($columns)) {
            return [];
        }

        $flattened = [];

        foreach ($columns as $column) {
            if (! is_array($column)) {
                continue;
            }

            foreach (($column['components'] ?? []) as $component) {
                if (! is_array($component)) {
                    continue;
                }

                $flattened[] = [
                    ...$component,
                    'spans' => [
                        'desktop' => $column['spans']['desktop'] ?? $component['spans']['desktop'] ?? 12,
                        'tablet' => $column['spans']['tablet'] ?? $component['spans']['tablet'] ?? 12,
                        'mobile' => $column['spans']['mobile'] ?? $component['spans']['mobile'] ?? 12,
                    ],
                ];
            }
        }

        return $flattened;
    }

    private function legacyContentFromSections(array $sections): array
    {
        $legacy = [];

        foreach ($sections as $section) {
            foreach ($section['components'] ?? [] as $component) {
                $legacyType = match ($component['type']) {
                    'hero_banner' => 'hero',
                    'text_block' => 'text',
                    'image_showcase' => 'image',
                    'video_embed' => 'video',
                    'card' => 'feature_cards',
                    'dashboard_chart' => 'dashboard_chart',
                    default => null,
                };

                if (! $legacyType) {
                    continue;
                }

                $legacy[] = [
                    'type' => $legacyType,
                    'data' => $this->legacyDataForComponent($component['type'], $component['data'] ?? []),
                ];
            }
        }

        return $legacy;
    }

    private function legacyDataForComponent(string $type, array $data): array
    {
        return match ($type) {
            'hero_banner' => [
                'title' => $data['title'] ?? '',
                'subtitle' => $data['subtitle'] ?? '',
                'image' => $data['background_image'] ?? '',
                'cta_text' => $data['cta_text'] ?? '',
                'cta_url' => $data['cta_url'] ?? '',
            ],
            'text_block' => [
                'heading' => $data['heading_text'] ?? '',
                'body' => $data['body'] ?? '',
                'align' => $data['align'] ?? 'left',
            ],
            'image_showcase' => [
                'title' => $data['title'] ?? '',
                'image_url' => $data['images'][0]['url'] ?? '',
                'caption' => $data['images'][0]['caption'] ?? '',
            ],
            'video_embed' => [
                'title' => $data['title'] ?? '',
                'video_url' => $data['video_url'] ?? '',
                'description' => $data['description'] ?? '',
            ],
            'card' => [
                'section_title' => $data['title'] ?? '',
                'layout_mode' => 'grid',
                'grid_columns' => '1',
                'cards' => [[
                    'title' => $data['title'] ?? '',
                    'body' => $data['description'] ?? '',
                    'padding' => '20',
                    'margin' => '0',
                    'width' => '288',
                    'height' => '220',
                    'background_color' => '#ffffff',
                    'x' => '0',
                    'y' => '0',
                ]],
            ],
            'dashboard_chart' => [
                'title' => $data['title'] ?? '',
                'summary' => $data['summary'] ?? '',
                'chart_type' => 'bar',
                'source_type' => 'internal',
                'internal_page_slug' => '',
                'api_url' => '',
                'json_root' => '',
                'x_field' => '',
                'y_field' => '',
                'accent_color' => '#2563eb',
            ],
            default => [],
        };
    }

    private function sectionsFromLegacyContent(array $content): array
    {
        if ($content === []) {
            return [];
        }

        return array_values(array_map(function ($block, int $index) {
            $type = $block['type'] ?? 'text';
            $componentType = match ($type) {
                'hero' => 'hero_banner',
                'text' => 'text_block',
                'image' => 'image_showcase',
                'video' => 'video_embed',
                'feature_cards' => 'card',
                'dashboard_chart' => 'dashboard_chart',
                default => 'text_block',
            };

            return [
                'name' => 'Legacy Section ' . ($index + 1),
                'row_mode' => 'auto',
                'styles' => $this->normalizeStyleConfig([]),
                'components' => [[
                    'type' => $componentType,
                    'spans' => ['desktop' => 12, 'tablet' => 12, 'mobile' => 12],
                    'data' => $this->normalizeComponentData($componentType, $this->legacyDataForComponent($componentType, $block['data'] ?? [])),
                    'styles' => $this->normalizeStyleConfig([]),
                ]],
            ];
        }, $content, array_keys($content)));
    }

    private function applyDataQuery(array $entries, array $query): array
    {
        $collection = collect($entries);

        foreach ($query['filters'] ?? [] as $filter) {
            $field = $filter['field'] ?? null;
            $operator = $filter['operator'] ?? 'equals';
            $value = $filter['value'] ?? null;

            if (! $field || $value === null) {
                continue;
            }

            $collection = $collection->filter(function ($row) use ($field, $operator, $value) {
                $current = $row[$field] ?? null;

                return match ($operator) {
                    'contains' => str_contains(strtolower((string) $current), strtolower((string) $value)),
                    'gt' => (float) $current > (float) $value,
                    'lt' => (float) $current < (float) $value,
                    default => (string) $current === (string) $value,
                };
            });
        }

        $sortField = $query['sort_field'] ?? null;
        if ($sortField) {
            $collection = ($query['sort_direction'] ?? 'asc') === 'desc'
                ? $collection->sortByDesc($sortField)
                : $collection->sortBy($sortField);
        }

        $limit = $query['limit'] ?? null;
        if (is_int($limit) && $limit > 0) {
            $collection = $collection->take($limit);
        }

        return $collection->values()->all();
    }

    private function publishedDataPages(): array
    {
        return Page::query()
            ->where('status', 'published')
            ->where('page_type', 'data')
            ->get()
            ->filter(fn (Page $page) => $this->canCurrentUserViewPage($page))
            ->map(fn (Page $page) => [
                'title' => $page->title,
                'slug' => $page->slug,
                'data_schema' => $page->data_schema ?? [],
                'data_entries' => $this->applyDataQuery($page->data_entries ?? [], $page->data_query ?? []),
            ])
            ->keyBy('slug')
            ->all();
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? $base : 'page';
        $slug = $base;
        $i = 1;

        while (Page::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function normalizeSlug(?string $slug): ?string
    {
        $slug = trim((string) $slug);

        return $slug === '' ? null : $slug;
    }
}
