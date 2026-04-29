<?php

namespace App\Support;

/**
 * BlockSchemaRegistry
 *
 * Membaca block schema dari config/block_schema.php.
 * Digunakan oleh PageService untuk whitelist field saat validasi,
 * dan oleh PageController untuk mengirim schema ke frontend.
 */
class BlockSchemaRegistry
{
    /**
     * Ambil definisi satu block type.
     * Return null jika type tidak terdaftar.
     */
    public static function get(string $type): ?array
    {
        return config("block_schema.{$type}");
    }

    /**
     * Ambil semua block type beserta definisi field-nya.
     * Dikirim ke frontend sebagai props untuk merender form dinamis.
     */
    public static function all(): array
    {
        $schemas = config('block_schema', []);

        return collect($schemas)
            ->map(fn ($schema, $type) => [
                'type'   => $type,
                'label'  => $schema['label'],
                'fields' => $schema['fields'],
            ])
            ->values()
            ->toArray();
    }

    /**
     * Ambil hanya nama-nama field untuk satu block type.
     * Digunakan untuk whitelist saat sanitasi data block.
     */
    public static function fieldNames(string $type): array
    {
        $schema = static::get($type);

        if (! $schema) {
            return [];
        }

        return array_column($schema['fields'], 'name');
    }

    /**
     * Ambil definisi field lengkap untuk satu block type.
     */
    public static function fields(string $type): array
    {
        return static::get($type)['fields'] ?? [];
    }

    /**
     * Periksa apakah block type terdaftar.
     */
    public static function exists(string $type): bool
    {
        return static::get($type) !== null;
    }
}
