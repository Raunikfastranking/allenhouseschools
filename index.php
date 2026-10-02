<?php
include "includes/apis.php";

/* ---------- Helper fallbacks (safe agar apis.php me defined na ho) ---------- */
if (!function_exists('cms_image_alt')) {
    function cms_image_alt($media, $fallback = '') {
        if (!is_array($media)) return htmlspecialchars((string)$fallback, ENT_QUOTES, 'UTF-8');
        return htmlspecialchars(
            (string)($media['image_alt'] ?? $media['media_alt_text'] ?? $media['title'] ?? $fallback),
            ENT_QUOTES, 'UTF-8'
        );
    }
}
if (!function_exists('cmsAssetImageAttrs')) {
    function cmsAssetImageAttrs($path = '') {
        if (!$path) return 'src=""';
        if (preg_match('#^https?://#i', $path)) return 'src="' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '"';
        $base = 'https://dps.allenhouseschools.com/';
        return 'src="' . htmlspecialchars($base . ltrim($path, '/'), ENT_QUOTES, 'UTF-8') . '"';
    }
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $home_data['title'] ?? $home_data['data']['title'] ?? "";
    $meta_desc     = $home_data['meta_description'] ?? $home_data['data']['meta_description'] ?? "";
    $meta_keywords = $home_data['meta_keywords'] ?? $home_data['data']['meta_keywords'] ?? "";
    ?>
    <meta name="description" content="<?= htmlspecialchars($meta_desc) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($meta_keywords) ?>">
    <meta property="og:url" content="https://www.allenhouseschools.com/" />
    <title><?= htmlspecialchars($page_title) ?></title>
    <?php include "includes/head.php" ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <link rel="canonical" href="https://allenhouseschools.com/" />
</head>

<body style="overflow-x: hidden;">
    <?php include "includes/header.php" ?>

    <style>
        .swiper-wrapper { margin: 0 !important; height: auto; }
        ul.glide__slides { display: flex; padding: 0; margin: 0; list-style: none; }
        ul.tabs { padding: 0px; list-style: none; }
        ul.tabs li { background: none; color: #112759; display: inline-block; padding: 10px 15px; cursor: pointer; background: #ededed; }
        @media (max-width: 640px) { ul.tabs li { font-size: 14px; padding: 8px; background: #ededed; } }
        ul.tabs li.current { background: #112759; color: #fff; }
        .tab-content { display: none; padding-top: 15px; }
        .tab-content.current { display: block !important; }
        .img-popup {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: transparent; display: none; justify-content: center; align-items: center; z-index: 9999;
        }
        .popup-content {
            background: rgba(0, 0, 0, 0.85); border-radius: 12px; padding: 20px;
            display: flex; justify-content: center; align-items: center; position: relative;
            animation: animatepopup 0.3s ease-in-out forwards;
            width: 50vw; height: 90vh;
        }
        .popup-content img {
            max-width: 100%; max-height: 100%; object-fit: contain;
            opacity: 0; transform: translateY(-100px);
            animation: animatepopup 0.3s ease-in-out forwards; border-radius: 10px;
        }
        @media (max-width: 640px) { .popup-content { width: 100vw; height: 50vh; } }
        .mySwiper .swiper-pagination-bullet { background-color: #053B7A !important; }
        .mySwiper .swiper-pagination-bullet-active { background-color: #002A5B !important; }
        .close-btn {
            width: 35px; height: 30px; display: flex; justify-content: center; flex-direction: column;
            position: absolute; top: 20px; right: 20px; cursor: pointer;
        }
        .close-btn .bar { height: 4px; background: #fff; border-radius: 2px; }
        .close-btn .bar:nth-child(1) { transform: rotate(45deg); }
        .close-btn .bar:nth-child(2) { transform: translateY(-4px) rotate(-45deg); }
        .img-popup.opened { display: flex; }
        @keyframes animatepopup { to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 640px) {
            .swiper { box-shadow: none !important; }
            .swiper-slide { box-shadow: none !important; }
            .swiper-wrapper { margin: 0 !important; height: auto; }
        }
        .clamp-2 {
            display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;
            overflow: hidden; transition: max-height 0.3s ease;
        }
        .expanded {
            max-height: 200px; overflow-y: auto; overflow-x: hidden;
            display: block; -webkit-line-clamp: unset; white-space: normal;
        }
        .top-hide { transform: translateY(0); transition: .2s all }
        .top-hide::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 150px;
            background: linear-gradient(180deg, #053469, transparent); border-radius: 8px;
        }
        .top-hide h2 { transition: .2s ease-in-out }
        .card-top-peudo:hover .top-hide {
            transform: translateY(190px); opacity: 0;
            transition: transform 0.4s ease-in, opacity 0.4s ease-in 0.2s;
        }
        .card-top-peudo:hover .top-hide h2 { opacity: 0; }
        .bottom-card-content::after {
            content: ""; position: absolute; bottom: 0; left: 0; width: 100%; height: 250px;
            z-index: -1; background: linear-gradient(180deg, #053469, #053469); opacity: .9;
        }
        .bottom-card-content { transition: .6s ease-in-out; z-index: 2; opacity: 0; }
        .card-top-peudo:hover .bottom-card-content { opacity: 1; }
    </style>

    <style>
        .container .grid { list-style: none !important; }
        .academic-box { border-radius: 12px; transition: all 0.3s ease; }
        .academic-box:hover { box-shadow: 5px 5px 15px rgba(17, 39, 89, 0.8); border-radius: 12px; }
    </style>

    <div class="main relative">
        <div>

            <!-- ===================== HERO SLIDER ===================== -->
            <div class="relative w-full heroSlider opne-hide-circle">
                <div class="overflow-hidden" data-glide-el="track">
                    <ul class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php
                        $hero_items = $home_data['data']['sections'][0]['resolved_content']['items'] ?? [];
                        foreach ($hero_items as $data) {
                            $hero_alt = $data['image_alt'] ?? $data['title'] ?? 'Hero slide';
                        ?>
                            <li class="relative">
                                <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                    alt="<?= htmlspecialchars($hero_alt, ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-[100%]">
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle" data-glide-el="controls">
                    <button class="inline-flex items-center justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button class="inline-flex items-center justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            </div>

            <!-- ===================== EXCELLENCE CARDS (Section 1) ===================== -->
            <div>
                <div class="mt-10 px-0 custom-container-1450 custom-container-1280">
                    <div class="swiper mySwiper w-full">
                        <div class="swiper-wrapper">
                            <?php
                            $excellence_cards = $home_data['data']['sections'][1]['resolved_content']['media'] ?? [];
                            foreach ($excellence_cards as $data) {
                                $img_src = !empty($data['media_file']) ? $data['media_file'] : ($data['media_url'] ?? '');
                                $link    = $data['redirect_url'] ?? '#';
                            ?>
                                <div class="swiper-slide px-3">
                                    <div class="overflow-hidden">
                                        <div class="relative w-full card-top-peudo rounded-[8px] cursor-pointer">
                                            <div class="top-hide">
                                                <div class="absolute z-10 p-3">
                                                    <?= $data['heading'] ?? '' ?>
                                                </div>
                                            </div>
                                            <div>
                                                <img <?= cmsAssetImageAttrs($img_src) ?> class="w-[100%]"
                                                    alt="<?= htmlspecialchars($data['media_alt_text'] ?? 'Excellence', ENT_QUOTES, 'UTF-8') ?>">
                                            </div>
                                            <div class="absolute bottom-0 px-6 z-10 bottom-card-content bottom-open w-full">
                                                <div class="relative bottom-[16px]">
                                                    <?= $data['heading'] ?? '' ?>
                                                    <?= $data['content'] ?? '' ?>
                                                    <button class="w-[100%]">
                                                        <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>"
                                                           class="rounded-full text-blue-main p-2 font-[600] bg-white mt-5 flex justify-center items-center gap-2">
                                                            Read More
                                                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M0.929932 5.16199L12.6731 5.16199" stroke="#112759" stroke-width="1.5" stroke-linecap="round"></path>
                                                                <path d="M9.42798 1.39856L13.1917 5.16174L9.42798 8.92542" stroke="#112759" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </svg>
                                                        </a>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="swiper-pagination mt-4"></div>
                </div>
            </div>

            <!-- ===================== Allenhouse Group Content (Section 2) ===================== -->
            <div style="background-image: url('https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/NEg8GvmpkpIMpsvOF33ni6DGlQiEsGhKb8BpEOo4.png'); background-repeat: no-repeat;" class="bg-cover">
                <div class="mt-10 sm:mt-8 sm:py-16 py-4 2xl:w-[880px] lg:w-[624px] md:w-[467px] sm:w-[340px] sm:mx-auto mx-3">
                    <div class="text-center">
                        <?= $home_data['data']['sections'][2]['content'] ?? "" ?>
                    </div>
                </div>
            </div>

            <!-- ===================== Legacy of Excellence (Section 3) ===================== -->
            <div class="sm:mt-10">
                <div class="bg-[#132959] text-center pt-5 sm:pb-2 pb-5">
                    <h2 class="text-[32px] font-[700] leading-9 text-white relative text-center">Legacy of Excellence</h2>
                </div>
                <div class="sm:py-8 py-5 bg-feature m-bg-feature">
                    <div class="grid grid-cols-1 sm:grid-cols-5">
                        <?php
                        $stats_items = $statistic_data['data'][0]['items']
                            ?? $home_data['data']['sections'][3]['resolved_content']['items']
                            ?? [];

                        if (empty($stats_items)) {
                            echo '<p class="text-white text-center col-span-5 py-6">Statistics loading...</p>';
                        } else {
                            foreach ($stats_items as $data) {
                                $icon = $data['icon'] ?? 'assets/images/icons/thump.png';
                        ?>
                                <div class="flex justify-center gap-4 items-center sm:py-0 py-6">
                                    <span class="sm:w-[50%] w-[35%] inline-block">
                                        <img src="<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($data['heading'] ?? 'Stat', ENT_QUOTES, 'UTF-8') ?>"
                                            class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]"
                                            style="margin: 0 0 0 auto;">
                                    </span>
                                    <div class="inline-block w-[50%]">
                                        <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px]">
                                            <?= htmlspecialchars($data['count'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </h2>
                                        <h3 class="text-white font-[700] text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                                            <?= htmlspecialchars($data['heading'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </h3>
                                    </div>
                                </div>
                        <?php } } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================== Our Philosophy (Section 4) ===================== -->
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-5 mt-10">
            <div class="text-center">
                <h2 class="text-[32px] font-[700] leading-8 text-blue-main">Our Philosophy <span class="sm:hidden"><br></span> Centres Around</h2>
            </div>
            <div class="relative w-full glide-0222 mt-5 opne-hide-circle">
                <div class="overflow-hidden" data-glide-el="track">
                    <ul class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php
                        $philosophy_items = $home_data['data']['sections'][4]['resolved_content']['items'] ?? [];
                        foreach ($philosophy_items as $data) {
                        ?>
                            <li>
                                <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                    alt="<?= htmlspecialchars($data['title'] ?? 'Philosophy', ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-[100%] rounded-[12px]">
                                <div class="mt-2">
                                    <h2 class="text-[18px] font-[700] leading-5 text-blue-main"><?= htmlspecialchars($data['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
                                    <div class="text-gray-600 text-[16px] mt-1"><?= $data['description'] ?? '' ?></div>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="absolute left-0 xl:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle" data-glide-el="controls">
                    <button class="inline-flex items-center relative sm:right-[66px] justify-center hidden hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir="<" aria-label="prev slide"><i class="fa-solid fa-angle-left"></i></button>
                    <button class="inline-flex items-center relative sm:left-[66px] justify-center hidden hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir=">" aria-label="next slide"><i class="fa-solid fa-angle-right"></i></button>
                </div>
                <div class="absolute bottom-[-20px] flex items-center justify-center w-full gap-2" data-glide-el="controls[nav]">
                    <button class="group" data-glide-dir="=0" aria-label="goto slide 1"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-none"></span></button>
                    <button class="group" data-glide-dir="=1" aria-label="goto slide 2"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-non2"></span></button>
                    <button class="group" data-glide-dir="=2" aria-label="goto slide 3"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-none"></span></button>
                    <button class="group" data-glide-dir="=3" aria-label="goto slide 4"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-none"></span></button>
                </div>
            </div>
        </div>

        <!-- ===================== Future Ready Skills (Section 5) ===================== -->
        <div style="background-image: url('https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/NEg8GvmpkpIMpsvOF33ni6DGlQiEsGhKb8BpEOo4.png'); background-repeat: no-repeat;" class="bg-cover sm:mt-20 mt-10 pt-5 pb-16">
            <h2 class="text-[28px] sm:text-[30px] font-[700] leading-10 text-blue-main relative text-center">
                <?= $home_data['data']['sections'][5]['content_heading'] ?? "" ?>
            </h2>
            <div class="container mx-auto">
                <ul class="grid sm:grid-cols-3 grid-cols-2 sm:gap-5 gap-3 sm:mt-5 mt-10 sm:mx-[80px] sm:px-0 px-3 sm:pl-[100px] pl-[10px]">
                    <?php
                    $future_skills = $home_data['data']['sections'][5]['resolved_content']['media'] ?? [];
                    foreach ($future_skills as $data) {
                        $link = $data['redirect_url'] ?? '#';
                    ?>
                        <li class="mx-auto">
                            <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">
                                <img class="border-[1px] border-blue-main academic-box sm:w-[80%]"
                                    <?= cmsAssetImageAttrs($data['media_file'] ?? '') ?>
                                    alt="<?= htmlspecialchars($data['media_alt_text'] ?? 'Future Skill', ENT_QUOTES, 'UTF-8') ?>">
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===================== Cambridge Section (Section 6) ===================== -->
    <?php
    $cambridge_section = $home_data['data']['sections'][6] ?? null;
    $cambridge_cols    = $cambridge_section['columns'] ?? [];
    $cam_image_col     = null;
    $cam_text_col      = null;
    foreach ($cambridge_cols as $col) {
        if (($col['content_type'] ?? '') === 'image' && !$cam_image_col) $cam_image_col = $col;
        if (($col['content_type'] ?? '') === 'text'  && !$cam_text_col)  $cam_text_col  = $col;
    }
    ?>
    <?php if ($cam_image_col || $cam_text_col): ?>
    <div>
        <div class="mt-10 sm:flex sm:justify-center sm:items-center sm:mx-[100px] sm:px-0 px-10 gap-20">
            <?php if ($cam_image_col): ?>
            <div class="sm:w-[30%]">
                <img src="<?= htmlspecialchars($cam_image_col['image_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($cam_image_col['image_alt'] ?? 'Cambridge Curriculum', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <?php endif; ?>
            <?php if ($cam_text_col): ?>
            <div class="sm:w-[40%]">
                <?= $cam_text_col['content'] ?? '' ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ===================== Video Section (Section 7) ===================== -->
    <?php
    $video_data = $home_data['data']['sections'][7]['resolved_content']['media'][0]['media_url'] ?? '';
    $embedUrl = '';
    if (!empty($video_data)) {
        $urlParts = parse_url($video_data);
        if (isset($urlParts['host']) && (strpos($urlParts['host'], 'youtube.com') !== false)) {
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $queryVars);
                if (!empty($queryVars['v'])) {
                    $embedUrl = "https://www.youtube.com/embed/" . $queryVars['v'];
                }
            }
        } elseif (isset($urlParts['host']) && (strpos($urlParts['host'], 'youtu.be') !== false)) {
            $videoId = ltrim($urlParts['path'] ?? '', '/');
            if ($videoId) $embedUrl = "https://www.youtube.com/embed/" . $videoId;
        }
    }
    ?>
    <div class="sm:mt-[100px] mt-10">
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto">
            <?php if (!empty($embedUrl)): ?>
                <div class="relative">
                    <div class="o-video mx-auto">
                        <iframe class="w-full h-full rounded-xl" src="<?= htmlspecialchars($embedUrl, ENT_QUOTES, 'UTF-8') ?>"
                            title="YouTube video" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-center text-black text-[30px] font-[500]">Video not available</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- ===================== Group Campuses (Section 8) ===================== -->
    <div class="sm:mt-12 mt-8 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto relative">
        <div class="mx-5">
            <div class="text-center">
                <h2 class="text-[30px] font-[700] leading-10 text-blue-main relative">Group Campuses</h2>
            </div>
            <div class="relative w-full glide-0333 mt-5 opne-hide-circle">
                <div class="overflow-hidden" data-glide-el="track">
                    <ul class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php
                        $campus_items = $home_data['data']['sections'][8]['resolved_content']['items'] ?? [];
                        foreach ($campus_items as $data) {
                            $campus_title = $data['title'] ?? '';
                            $campus_link  = $data['link_url'] ?? '#';
                        ?>
                            <li class="bg-white mb-5 rounded-[10px]" style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
                                <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                    alt="<?= htmlspecialchars($campus_title, ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-[100%] rounded-[10px]">
                                <div class="mx-3 mt-4 mb-5">
                                    <h2 class="text-[22px] font-[700] leading-8 text-blue-main"><?= htmlspecialchars($campus_title, ENT_QUOTES, 'UTF-8') ?></h2>
                                    <div class="mt-3">
                                        <?= $data['description'] ?? '' ?>
                                        <button class="w-full rounded-full text-white bg-blue-main mt-5">
                                            <a href="<?= htmlspecialchars($campus_link, ENT_QUOTES, 'UTF-8') ?>"
                                               class="flex items-center gap-2 p-2 justify-center">
                                                Visit Website
                                                <svg width="15" height="10" viewBox="0 0 15 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                                                    <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </a>
                                        </button>
                                    </div>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle" data-glide-el="controls">
                    <button class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir="<" aria-label="prev slide"><i class="fa-solid fa-angle-left"></i></button>
                    <button class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir=">" aria-label="next slide"><i class="fa-solid fa-angle-right"></i></button>
                </div>
                <div class="absolute bottom-[-20px] flex items-center justify-center w-full gap-2" data-glide-el="controls[nav]">
                    <button class="group" data-glide-dir="=0" aria-label="goto slide 1"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                    <button class="group" data-glide-dir="=1" aria-label="goto slide 2"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-non2"></span></button>
                    <button class="group" data-glide-dir="=2" aria-label="goto slide 3"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                    <button class="group" data-glide-dir="=3" aria-label="goto slide 4"><span class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .swiper-container { width: 110%; height: auto; margin: 0 -88px; padding: 40px 0; }
        .swiper-slide {
            text-align: center; display: flex; justify-content: center; align-items: center;
            transform: perspective(1000px) rotateX(2deg) !important;
            animation: curveWave 4s ease-in-out infinite alternate;
        }
        .swiper-slide img { width: 100%; height: auto; border-radius: 10px; }
        .swiper-wrapper { height: auto !important }
        @keyframes curveWave {
            0% { transform: perspective(800px) rotateX(2deg) rotateY(-2deg); }
            100% { transform: perspective(800px) rotateX(-2deg) rotateY(2deg); }
        }
    </style>

    <!-- ===================== Life at Allenhouse (Section 9) ===================== -->
    <div class="relative sm:py-6 py-5 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto mt-10">
        <?= $home_data['data']['sections'][9]['content_heading'] ?? "" ?>
        <?php $home_s10_media = $home_data['data']['sections'][9]['resolved_content']['media'] ?? []; ?>

        <div class="mx-5 mt-7">
            <div class="sm:flex gap-3">
                <div class="sm:w-[33.33%]">
                    <div>
                        <a>
                            <img <?= cmsAssetImageAttrs($home_s10_media[0]['media_file'] ?? '') ?>
                                 alt="<?= cms_image_alt($home_s10_media[0] ?? null, 'Campus life') ?>"
                                 class="popup-img rounded-[10px] mb-2 object-cover hover:scale-90 transition delay-300"
                                 style="width:100%">
                        </a>
                    </div>
                    <div class="mt-3">
                        <a>
                            <img <?= cmsAssetImageAttrs($home_s10_media[1]['media_file'] ?? '') ?>
                                 alt="<?= cms_image_alt($home_s10_media[1] ?? null, 'Campus life') ?>"
                                 class="popup-img rounded-[10px] mb-2 object-cover hover:scale-90 transition delay-300"
                                 style="width:100%">
                        </a>
                    </div>
                </div>

                <div class="sm:w-[33.33%]">
                    <div>
                        <a>
                            <img <?= cmsAssetImageAttrs($home_s10_media[2]['media_file'] ?? '') ?>
                                 alt="<?= cms_image_alt($home_s10_media[2] ?? null, 'Campus life') ?>"
                                 class="popup-img rounded-[10px] object-cover hover:scale-90 transition delay-300"
                                 style="width:100%">
                        </a>
                    </div>
                </div>

                <div class="w-[33.33%] sm:block hidden">
                    <div>
                        <a>
                            <img <?= cmsAssetImageAttrs($home_s10_media[3]['media_file'] ?? '') ?>
                                 alt="<?= cms_image_alt($home_s10_media[3] ?? null, 'Campus life') ?>"
                                 class="popup-img rounded-[10px] mb-2 hover:scale-90 transition delay-300"
                                 style="width:100%">
                        </a>
                    </div>
                    <div class="mt-3">
                        <a>
                            <img <?= cmsAssetImageAttrs($home_s10_media[4]['media_file'] ?? '') ?>
                                 alt="<?= cms_image_alt($home_s10_media[4] ?? null, 'Campus life') ?>"
                                 class="popup-img rounded-[10px] mb-2 hover:scale-90 transition delay-300"
                                 style="width:100%">
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-[6px] sm:flex gap-3">
                <div>
                    <a>
                        <img <?= cmsAssetImageAttrs($home_s10_media[5]['media_file'] ?? '') ?>
                             alt="<?= cms_image_alt($home_s10_media[5] ?? null, 'Campus life') ?>"
                             class="popup-img rounded-[10px] mb-2 hover:scale-90 transition delay-300"
                             style="width:100%">
                    </a>
                </div>
                <div>
                    <a>
                        <img <?= cmsAssetImageAttrs($home_s10_media[6]['media_file'] ?? '') ?>
                             alt="<?= cms_image_alt($home_s10_media[6] ?? null, 'Campus life') ?>"
                             class="popup-img rounded-[10px] mb-2 hover:scale-90 transition delay-300"
                             style="width:100%">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== Image Popup ===================== -->
    <div class="img-popup">
        <div class="popup-content">
            <img src="" alt="Popup Image">
            <div class="close-btn">
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
    </div>

    <!-- ===================== Testimonials (Section 10) ===================== -->
    <div class="relative mt-10" id="testimonials">
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 mx-3 px-3">
            <div class="text-center">
                <h2 class="text-[28px] sm:text-[30px] font-[700] leading-10 text-blue-main relative">Testimonials</h2>
            </div>
            <div class="relative sm:pt-5 pt-2">
                <div id="tab-1" class="tab-content current Testimonials">
                    <div class="overflow-hidden mt-1" data-glide-el="track">
                        <ul class="glide__slides">
                            <?php
                            $testimonial_items = $home_data['data']['sections'][10]['resolved_content']['items'] ?? [];
                            foreach ($testimonial_items as $data) {
                                $testimonialName = htmlspecialchars(
                                    strip_tags((string)($data['title'] ?? $data['heading'] ?? $data['name'] ?? '')),
                                    ENT_QUOTES, 'UTF-8'
                                );
                            ?>
                                <li class="sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                    <div class="text-center sm:w-[30%] w-[90%]">
                                        <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                            alt="<?= $testimonialName ?>"
                                            class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px]">
                                        <h2 class="font-[700] text-[16px] text-gray-100"><?= $testimonialName ?></h2>
                                    </div>
                                    <div class="sm:w-[50%] w-[90%] sm:mt-0 mt-3 sm:text-left text-center">
                                        <p class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                            <?= strip_tags($data['description'] ?? '') ?>
                                        </p>
                                        <button class="moreless-button font-[600] text-white text-sm mt-1">Read more...</button>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="absolute left-0 hidden sm:flex items-center justify-between w-full h-0 px-4 top-1/2 hide-circle" data-glide-el="controls">
                        <button class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================== Gallery (Section 11) ===================== -->
        <div class="relative mt-8 mb-10">
            <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
                <div class="text-center">
                    <h2 class="text-[28px] sm:text-[32px] font-[700] leading-10 text-blue-main relative">Gallery</h2>
                </div>
                <div class="relative Images sm:pt-5 pt-2 opne-hide-circle">
                    <div class="overflow-hidden mt-1" data-glide-el="track">
                        <ul class="relative w-full overflow-hidden p-0 pb-5 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                            <?php
                            $gallery_items = $home_data['data']['sections'][11]['resolved_content']['items'] ?? [];
                            foreach ($gallery_items as $data) {
                            ?>
                                <li class="mb-4">
                                    <div class="flex">
                                        <div>
                                            <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                                alt="<?= htmlspecialchars($data['title'] ?? 'Gallery', ENT_QUOTES, 'UTF-8') ?>">
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="absolute left-0 hidden sm:flex items-center justify-between w-full h-0 px-4 top-1/2 hide-circle" data-glide-el="controls">
                        <button class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20" data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="photos.php"
                           class="text-[16px] font-[600] rounded-[20px] p-[5px] px-4 border-[1px] border-blue-main hover:bg-red-500 hover:text-white hover:boder-red-500">
                            View All
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const videos = document.querySelectorAll('#tab-2 video');
            videos.forEach(video => {
                video.addEventListener('play', () => {
                    videos.forEach(otherVideo => { if (otherVideo !== video) otherVideo.pause(); });
                });
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.0.2/glide.js"></script>
    <?php include "includes/foot.php" ?>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <script>
        let glide1Initialized = false;
        let glide2Initialized = false;

        function initGlide(selector, perViewCount) {
            return new Glide(selector, {
                type: 'carousel', focusAt: 1, perView: perViewCount,
                autoplay: 3500, animationDuration: 700, gap: 10,
                breakpoints: {
                    1680: { perView: perViewCount >= 4 ? 3 : 2 },
                    1024: { perView: perViewCount >= 4 ? 2 : 2 },
                    820:  { perView: 1 },
                    640:  { perView: 1 }
                }
            });
        }

        const glide1 = initGlide('.Testimonials', 2);
        glide1.mount();
        glide1Initialized = true;

        document.querySelectorAll('.tab-link').forEach(tab => {
            tab.addEventListener('click', function () {
                const tabId = this.getAttribute('data-tab');
                document.querySelectorAll('.tab-link').forEach(link => link.classList.remove('current'));
                this.classList.add('current');
                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('current'));
                document.getElementById(tabId).classList.add('current');

                if (tabId === 'tab-2' && !glide2Initialized) {
                    const glide2 = initGlide('.Testimonials2', 4);
                    glide2.mount();
                    glide2Initialized = true;
                }
            });
        });
    </script>

    <script>
        var glide03 = new Glide('.glide-0333', {
            type: 'carousel', focusAt: 'center', perView: 3, autoplay: 3000,
            animationDuration: 700, gap: 24,
            classes: { activeNav: '[&>*]:bg-slate-700' },
            breakpoints: { 1024: { perView: 2 }, 640: { perView: 1 } },
        });
        glide03.mount();

        var glide022 = new Glide('.glide-0222', {
            type: 'carousel', focusAt: 'center', perView: 3, autoplay: 3000,
            animationDuration: 700, gap: 24,
            classes: { activeNav: '[&>*]:bg-slate-700' },
            breakpoints: { 1024: { perView: 2 }, 640: { perView: 1 } },
        });
        glide022.mount();

        $(document).ready(function () {
            $('ul.tabs li').click(function () {
                var tab_id = $(this).attr('data-tab');
                $('ul.tabs li').removeClass('current');
                $('.tab-content').removeClass('current');
                $(this).addClass('current');
                $("#" + tab_id).addClass('current');
            });
        });
    </script>

    <script>
        const swiper = new Swiper('.swiper-container', {
            slidesPerView: 4, spaceBetween: 20, loop: true,
            autoplay: { delay: 2000, disableOnInteraction: false },
            breakpoints: {
                1024: { slidesPerView: 4 },
                768:  { slidesPerView: 2 },
                480:  { slidesPerView: 1 }
            }
        });
    </script>

    <script>
        $('.moreless-button').click(function () {
            const moreText = $(this).siblings('.moretext');
            moreText.slideToggle();
            $(this).text($(this).text() == "Read less" ? "Read more..." : "Read less");
        });
    </script>

    <script>
        var Images = new Glide('.Images', {
            type: 'carousel', focusAt: 1, perView: 4, autoplay: 3500,
            animationDuration: 700,
            classes: { activeNav: '[&>*]:bg-slate-700' },
            breakpoints: {
                1680: { perView: 4 }, 1024: { perView: 3 },
                820: { perView: 2 }, 640: { perView: 1 }
            },
        });
        Images.mount();

        var Videos = new Glide('.videos', {
            type: 'carousel', focusAt: 1, perView: 4, autoplay: 3500,
            animationDuration: 700, gap: 24,
            classes: { activeNav: '[&>*]:bg-slate-700' },
            breakpoints: {
                1680: { perView: 4 }, 1024: { perView: 3 },
                820: { perView: 2 }, 640: { perView: 1 }
            },
        });
        Videos.mount();
    </script>

    <script>
        let count = document.querySelectorAll(".count")
        let arr = Array.from(count)
        arr.map(function (item) {
            let startnumber = 0
            function counterup() {
                startnumber++
                item.innerHTML = startnumber
                if (startnumber == item.dataset.number) clearInterval(stop)
            }
            let stop = setInterval(function () { counterup() }, .002)
        })
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            new Swiper(".mySwiper", {
                slidesPerView: 4, spaceBetween: 20, loop: true, speed: 700,
                autoplay: { delay: 300000, disableOnInteraction: false },
                pagination: { el: ".swiper-pagination", clickable: true },
                breakpoints: {
                    0:    { slidesPerView: 1 },
                    640:  { slidesPerView: 2 },
                    950:  { slidesPerView: 2 },
                    1150: { slidesPerView: 3 },
                    1280: { slidesPerView: 3 },
                    1380: { slidesPerView: 4 }
                }
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            var imgPopup = $('.img-popup');
            var popupImage = $('.img-popup img');
            var closeBtn = $('.close-btn');

            $('.popup-img').on('click', function () {
                popupImage.attr('src', $(this).attr('src'));
                imgPopup.addClass('opened');
            });

            imgPopup.on('click', function () {
                imgPopup.removeClass('opened');
                popupImage.attr('src', '');
            });

            closeBtn.on('click', function () {
                imgPopup.removeClass('opened');
                popupImage.attr('src', '');
            });

            popupImage.on('click', function (e) { e.stopPropagation(); });

            $(document).on('keydown', function (e) {
                if (e.key === "Escape") {
                    imgPopup.removeClass('opened');
                    popupImage.attr('src', '');
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll(".moreless-button");
            buttons.forEach(button => {
                button.addEventListener("click", function () {
                    const para = this.previousElementSibling;
                    para.classList.toggle("expanded");
                    para.classList.toggle("clamp-2");
                    this.textContent = para.classList.contains("expanded") ? "Read less" : "Read more...";
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".tab-link");
            const contents = document.querySelectorAll(".tab-content");
            tabs.forEach(tab => {
                tab.addEventListener("click", function () {
                    const tabId = this.getAttribute("data-tab");
                    tabs.forEach(t => t.classList.remove("current"));
                    contents.forEach(c => c.classList.remove("current"));
                    this.classList.add("current");
                    document.getElementById(tabId).classList.add("current");

                    if (tabId !== "tab-2") {
                        const videos = document.querySelectorAll("#tab-2 video");
                        videos.forEach(video => { video.pause(); video.currentTime = 0; });
                    }
                });
            });
        });
    </script>

</body>
</html>