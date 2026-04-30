<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChartPreviewController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url'],
            'root' => ['nullable', 'string', 'max:120'],
        ]);
        $this->assertSafeUrl($validated['url']);

        $cacheKey = 'cms.chart.preview.' . md5(json_encode($validated));

        try {
            $preview = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($validated) {
                $response = Http::timeout(10)->acceptJson()->get($validated['url']);
                $response->throw();

                $payload = $response->json();
                $rows = $this->extractRows($payload, $validated['root'] ?? null);
                $sampleRows = collect($rows)
                    ->filter(fn ($row) => is_array($row))
                    ->take(5)
                    ->values()
                    ->all();

                $fields = collect($sampleRows)
                    ->flatMap(fn ($row) => array_keys($row))
                    ->unique()
                    ->values()
                    ->all();

                return [
                    'fields' => $fields,
                    'rows' => $sampleRows,
                ];
            });

            return response()->json($preview);
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => 'Gagal memuat preview API.',
                'error' => $exception->getMessage(),
            ], 422);
        }
    }

    private function extractRows(mixed $payload, ?string $root): array
    {
        if ($root) {
            $current = $payload;
            foreach (explode('.', $root) as $segment) {
                if (! is_array($current) || ! array_key_exists($segment, $current)) {
                    return [];
                }

                $current = $current[$segment];
            }

            return is_array($current) ? $current : [];
        }

        if (is_array($payload) && array_is_list($payload)) {
            return $payload;
        }

        return $this->findFirstArray($payload) ?? [];
    }

    private function findFirstArray(mixed $value, int $depth = 0): ?array
    {
        if ($depth > 4 || ! is_array($value)) {
            return null;
        }

        if (array_is_list($value)) {
            return $value;
        }

        foreach ($value as $child) {
            $found = $this->findFirstArray($child, $depth + 1);
            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    private function assertSafeUrl(string $url): void
    {
        $host = parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            throw ValidationException::withMessages([
                'url' => 'Host API tidak valid.',
            ]);
        }

        $normalizedHost = strtolower(trim($host, '[]'));

        if (
            $normalizedHost === 'localhost'
            || Str::endsWith($normalizedHost, ['.local', '.internal', '.test'])
        ) {
            throw ValidationException::withMessages([
                'url' => 'Host API lokal atau internal tidak diizinkan.',
            ]);
        }

        if (
            filter_var(
                $normalizedHost,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) === false
            && filter_var($normalizedHost, FILTER_VALIDATE_IP) !== false
        ) {
            throw ValidationException::withMessages([
                'url' => 'IP private atau reserved tidak diizinkan.',
            ]);
        }
    }
}
