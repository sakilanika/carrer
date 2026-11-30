<?php

namespace App\Support;

use App\Models\Section;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Site content = defaults (resources/content/defaults.json) overridden by
 * whatever the admin has saved in the `sections` table.
 */
class SiteContent
{
    private const CACHE_KEY = 'site-content';

    public static function defaults(): array
    {
        static $defaults;

        return $defaults ??= json_decode(
            file_get_contents(resource_path('content/defaults.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::defaults());
    }

    public static function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $content = self::defaults();

            if (Schema::hasTable('sections')) {
                foreach (Section::whereIn('key', self::keys())->get() as $section) {
                    $content[$section->key] = $section->data;
                }
            }

            return $content;
        });
    }

    public static function get(string $key): array
    {
        return self::all()[$key] ?? [];
    }

    public static function put(string $key, array $data): Section
    {
        $section = Section::updateOrCreate(['key' => $key], ['data' => $data]);
        self::flush();

        return $section;
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Strip dangerous URL schemes (javascript:, vbscript:, data: other than images)
     * from every string in the tree so saved links can never execute script.
     */
    public static function sanitize(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(self::sanitize(...), $value);
        }

        if (is_string($value)) {
            $normalized = strtolower(preg_replace('/[\s\x00-\x1f]+/', '', $value));

            if (preg_match('/^(javascript|vbscript):/', $normalized)
                || (str_starts_with($normalized, 'data:') && ! str_starts_with($normalized, 'data:image/'))) {
                return '#';
            }

            return trim($value);
        }

        return $value;
    }
}
