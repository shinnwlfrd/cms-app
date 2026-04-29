<?php

namespace App\Services;

use App\Models\Page;
use App\Support\BlockSchemaRegistry;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PageService
{
    public function paginateAdminPages()
    {
        return Page::select('id', 'title', 'slug', 'status', 'updated_at')
            ->latest()
            ->paginate(20);
    }

    public function createPayload(): array
    {
        return [
            'page' => null,
            'schemas' => BlockSchemaRegistry::all(),
        ];
    }

    public function editPayload(Page $page): array
    {
        return [
            'page' => $page,
            'schemas' => BlockSchemaRegistry::all(),
        ];
    }

    public function create(array $data): Page
    {
        $slug = $this->normalizeSlug($data['slug'] ?? null);

        return Page::create([
            'title' => $data['title'],
            'slug' => $slug ?: $this->generateUniqueSlug($data['title']),
            'layout' => $data['layout'] ?? 'default',
            'status' => $data['status'] ?? 'draft',
            'content' => $this->validateBlocks($data['content'] ?? []),
        ]);
    }

    public function update(Page $page, array $data): Page
    {
        $page->update([
            'title' => $data['title'],
            'slug' => $this->normalizeSlug($data['slug'] ?? null) ?: $page->slug,
            'layout' => $data['layout'] ?? $page->layout,
            'status' => $data['status'] ?? $page->status,
            'content' => $this->validateBlocks($data['content'] ?? []),
        ]);

        return $page->fresh();
    }

    public function delete(Page $page): void
    {
        $page->delete();
    }

    public function getPublishedPage(string $slug): array
    {
        $page = Page::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return [
            'title' => $page->title,
            'layout' => $page->layout,
            'content' => $page->content,
        ];
    }

    private function validateBlocks(array $blocks): array
    {
        $errors = [];
        $sanitized = [];

        foreach ($blocks as $index => $block) {
            $type = $block['type'] ?? null;

            if (! is_string($type) || ! BlockSchemaRegistry::exists($type)) {
                $errors["content.{$index}.type"] = 'Tipe block tidak terdaftar.';
                continue;
            }

            $data = $block['data'] ?? null;

            if (! is_array($data)) {
                $errors["content.{$index}.data"] = 'Data block harus berbentuk object.';
                continue;
            }

            $fields = BlockSchemaRegistry::fields($type);
            $allowed = BlockSchemaRegistry::fieldNames($type);
            $cleanData = array_intersect_key($data, array_flip($allowed));

            foreach ($fields as $field) {
                $name = $field['name'];
                $label = $field['label'] ?? $name;
                $value = $cleanData[$name] ?? null;
                $isEmpty = $value === null || $value === '';

                if (($field['required'] ?? false) && $isEmpty) {
                    $errors["content.{$index}.data.{$name}"] = "{$label} wajib diisi.";
                    continue;
                }

                if ($isEmpty) {
                    continue;
                }

                if (! is_string($value)) {
                    $errors["content.{$index}.data.{$name}"] = "{$label} harus berupa teks.";
                    continue;
                }

                if (in_array($field['type'] ?? null, ['url', 'image'], true) && ! filter_var($value, FILTER_VALIDATE_URL)) {
                    $errors["content.{$index}.data.{$name}"] = "{$label} harus berupa URL valid.";
                    continue;
                }

                if (($field['type'] ?? null) === 'select') {
                    $options = $field['options'] ?? [];

                    if (! in_array($value, $options, true)) {
                        $errors["content.{$index}.data.{$name}"] = "{$label} tidak valid.";
                    }
                }
            }

            $sanitized[] = [
                'type' => $type,
                'data' => $cleanData,
            ];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $sanitized;
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? $base : 'page';
        $slug = $base;
        $i    = 1;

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
