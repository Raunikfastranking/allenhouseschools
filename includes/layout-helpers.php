<?php

declare(strict_types=1);

if (!defined('CMS_LEGACY_ASSET_BASE')) {
    define('CMS_LEGACY_ASSET_BASE', 'https://allenhouse-dps.fastranking.cloud');
}

if (!defined('CMS_DEFAULT_INNER_BANNER')) {
    define(
        'CMS_DEFAULT_INNER_BANNER',
        'https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/MlDOqmZJk2yuYkcb5ZIIUJ7hErFEn4TPnkw3Yuvj.png'
    );
}

if (!function_exists('cmsAssetPrimaryBase')) {
    function cmsAssetPrimaryBase(): string
    {
        return rtrim(defined('API_BASE_URL') ? API_BASE_URL : 'https://dps.allenhouseschools.com/', '/');
    }
}

if (!function_exists('cmsAssetLegacyBase')) {
    function cmsAssetLegacyBase(): string
    {
        return rtrim(CMS_LEGACY_ASSET_BASE, '/');
    }
}

if (!function_exists('cmsAssetUrl')) {
    /**
     * Resolve CMS media paths to publicly accessible URLs (primary CMS host).
     */
    function cmsAssetUrl(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        $path = trim($path);
        if ($path === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $path)) {
            return cmsAssetUrlNormalizeAbsolute($path);
        }

        return cmsAssetPrimaryBase() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('cmsAssetUrlLegacy')) {
    /** Legacy FastRanking CDN fallback for older upload paths. */
    function cmsAssetUrlLegacy(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        $path = trim($path);
        if ($path === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $path)) {
            $normalized = cmsAssetUrlNormalizeAbsolute($path);
            return str_replace(cmsAssetPrimaryBase(), cmsAssetLegacyBase(), $normalized);
        }

        return cmsAssetLegacyBase() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('cmsAssetUrlNormalizeAbsolute')) {
    function cmsAssetUrlNormalizeAbsolute(string $path): string
    {
        foreach ([cmsAssetLegacyBase(), 'https://cms.allenhouseschools.com', cmsAssetPrimaryBase()] as $host) {
            $prefix = $host . '/';
            if (str_starts_with($path, $prefix)) {
                $rest = substr($path, strlen($prefix));
                if (preg_match('#^https?://#i', $rest)) {
                    return $rest;
                }
            }
        }

        return $path;
    }
}

if (!function_exists('cmsAssetImageAttrs')) {
    /** Primary src with automatic legacy CDN fallback for mixed old/new CMS uploads. */
    function cmsAssetImageAttrs(?string $path): string
    {
        $primary = cmsAssetUrl($path);
        if ($primary === '') {
            return 'src=""';
        }

        $fallback = cmsAssetUrlLegacy($path);
        $attrs = 'src="' . htmlspecialchars($primary, ENT_QUOTES, 'UTF-8') . '"';
        if ($fallback !== '' && $fallback !== $primary) {
            $attrs .= ' onerror="if(!this.dataset.fbk){this.dataset.fbk=1;this.src=\''
                . htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8') . '\';}"';
        }

        return $attrs;
    }
}

if (!function_exists('cmsPageHeroTitle')) {
    function cmsPageHeroTitle(?array $pageData, string $fallback = ''): string
    {
        $data = is_array($pageData['data'] ?? null) ? $pageData['data'] : (is_array($pageData) ? $pageData : []);
        $heading = trim(strip_tags((string) ($data['page_heading'] ?? '')));
        if ($heading !== '') {
            return preg_replace('/\s+Page Allen Group$/i', '', $heading) ?: $heading;
        }

        $section0 = $data['sections'][0] ?? null;
        if (is_array($section0)) {
            $contentHeading = trim(strip_tags((string) ($section0['content_heading'] ?? '')));
            if ($contentHeading !== '') {
                return $contentHeading;
            }
        }

        return $fallback;
    }
}

if (!function_exists('cmsPageHeroBannerImage')) {
    function cmsPageHeroBannerImage(?array $pageData): string
    {
        $data = is_array($pageData['data'] ?? null) ? $pageData['data'] : (is_array($pageData) ? $pageData : []);
        $candidates = [
            $data['banner_image'] ?? null,
            $data['meta_image_url'] ?? null,
            $data['featured_image'] ?? null,
            $data['hero_image'] ?? null,
            $data['inner_banner'] ?? null,
        ];

        foreach ($data['sections'] ?? [] as $section) {
            if (!is_array($section)) {
                continue;
            }
            $title = (string) ($section['title'] ?? '');
            if ($title !== '' && stripos($title, 'hero') === false && stripos($title, 'banner') === false) {
                continue;
            }
            $candidates[] = $section['background_image'] ?? null;
            $candidates[] = $section['image_url'] ?? null;
            $resolved = $section['resolved_content'] ?? [];
            if (is_array($resolved)) {
                $candidates[] = $resolved['media'][0]['media_url'] ?? null;
                $candidates[] = $resolved['media'][0]['media_file'] ?? null;
                $candidates[] = $resolved['items'][0]['image_url'] ?? null;
            }
        }

        foreach ($candidates as $candidate) {
            $url = cmsAssetUrl(is_string($candidate) ? $candidate : '');
            if ($url !== '') {
                return $url;
            }
        }

        return CMS_DEFAULT_INNER_BANNER;
    }
}

if (!function_exists('fixCmsAssetUrl')) {
    function fixCmsAssetUrl(?string $path): string
    {
        return cmsAssetUrl($path);
    }
}
