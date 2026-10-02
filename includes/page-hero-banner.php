<?php

declare(strict_types=1);

/** @var array<string,mixed>|null $page_data */
/** @var string $hero_fallback_title */

$page_data = is_array($page_data ?? null) ? $page_data : [];
$hero_fallback_title = trim((string) ($hero_fallback_title ?? 'Page'));
$heroTitle = cmsPageHeroTitle($page_data, $hero_fallback_title);
$heroBannerUrl = cmsPageHeroBannerImage($page_data);
$legacyBannerUrl = cmsAssetUrlLegacy(
    is_string($page_data['data']['banner_image'] ?? null) ? $page_data['data']['banner_image'] : ''
);
if ($legacyBannerUrl === '' || $legacyBannerUrl === $heroBannerUrl) {
    $legacyBannerUrl = CMS_DEFAULT_INNER_BANNER;
}
?>
<div class="bg-center flex items-center text-center h-[300px] common-banner bg-cover bg-no-repeat"
    style="background-image:url('<?= htmlspecialchars($heroBannerUrl, ENT_QUOTES, 'UTF-8') ?>');background-position:top;"
    data-banner-fallback="<?= htmlspecialchars($legacyBannerUrl, ENT_QUOTES, 'UTF-8') ?>">
    <div class="w-full px-4">
        <h1 class="text-[32px] sm:text-[32px] font-[700] text-white text-left sm:ml-[7rem] leading-9">
            <?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8') ?>
        </h1>
    </div>
</div>
<script>
document.querySelectorAll('.common-banner[data-banner-fallback]').forEach(function (el) {
    var fallback = el.getAttribute('data-banner-fallback');
    if (!fallback) return;
    var img = new Image();
    img.onerror = function () {
        el.style.backgroundImage = "url('" + fallback.replace(/'/g, "\\'") + "')";
    };
    var current = (el.style.backgroundImage || '').replace(/^url\(["']?|["']?\)$/g, '');
    if (current) img.src = current;
});
</script>
