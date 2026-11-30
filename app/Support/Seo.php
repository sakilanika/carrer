<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Builds every <head> SEO value from the editable `seo` content section. */
class Seo
{
    public static function for(array $content): array
    {
        $seo = $content['seo'] ?? [];
        $brand = $content['general']['brand'] ?? [];
        $name = $brand['name'] ?? config('app.name');

        $siteUrl = rtrim($seo['siteUrl'] ?? '' ?: url('/'), '/').'/';
        $title = $seo['title'] ?? '' ?: trim($name.' | '.($brand['role'] ?? ''), ' |');
        $description = Str::limit(trim($seo['description'] ?? ''), 300, '…');

        $sameAs = collect($content['general']['socials'] ?? [])
            ->pluck('href')
            ->filter(fn ($href) => is_string($href) && Str::startsWith($href, ['http://', 'https://']))
            ->values()
            ->all();

        $person = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $name,
            'jobTitle' => $brand['role'] ?? null,
            'description' => $description ?: null,
            'url' => $siteUrl,
            'image' => self::absolute($content['hero']['photo'] ?? null, $siteUrl),
            'email' => isset($brand['email']) ? 'mailto:'.$brand['email'] : null,
            'knowsAbout' => $content['hero']['techStack'] ?? null,
            'sameAs' => $sameAs ?: null,
        ]);

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => implode(', ', array_filter($seo['keywords'] ?? [])),
            'canonical' => $siteUrl,
            'image' => self::absolute($seo['ogImage'] ?? null, $siteUrl),
            'imageAlt' => $seo['ogImageAlt'] ?? '' ?: $title,
            'siteName' => $name,
            'locale' => $seo['locale'] ?? '' ?: 'en_US',
            'twitter' => ltrim($seo['twitter'] ?? '', '@'),
            'robots' => ($seo['indexable'] ?? true) ? 'index, follow, max-image-preview:large' : 'noindex, nofollow',
            'author' => $name,
            'person' => $person,
        ];
    }

    private static function absolute(?string $path, string $base): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://']) ? $path : $base.ltrim($path, '/');
    }
}
