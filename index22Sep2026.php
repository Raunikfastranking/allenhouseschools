<?php
include "includes/apis.php";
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
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
    <meta property="og:url" content="https://www.allenhouseschools.com/" />
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <link rel="canonical" href="https://allenhouseschools.com/" />
</head>

<body style="overflow-x: hidden;">
    <?php include "includes/header.php" ?>
    <style>
        .swiper-wrapper {
            margin: 0 !important;
            height: auto;
        }

        ul.glide__slides {
            display: flex;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        ul.tabs {
            padding: 0px;
            list-style: none;
        }

        ul.tabs li {
            background: none;
            color: #112759;
            display: inline-block;
            padding: 10px 15px;
            cursor: pointer;

            background: #ededed;
        }

        @media (max-width: 640px) {
            ul.tabs li {
                font-size: 14px;
                padding: 8px;
                background: #ededed;
            }

        }


        ul.tabs li.current {
            background: #112759;
            color: #fff;
        }

        .tab-content {
            display: none;
            padding-top: 15px;
        }

        .tab-content.current {
            display: block !important;
        }

        .img-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: transparent;
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-content {
            background: rgba(0, 0, 0, 0.85);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            animation: animatepopup 0.3s ease-in-out forwards;

            /* Desktop default */
            width: 50vw;
            height: 90vh;
        }

        .popup-content img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            opacity: 0;
            transform: translateY(-100px);
            animation: animatepopup 0.3s ease-in-out forwards;
            border-radius: 10px;
        }

        /* Responsive for mobile screens */
        @media (max-width: 640px) {
            .popup-content {
                width: 100vw;
                height: 50vh;
            }
        }

        .mySwiper .swiper-pagination-bullet {
            background-color: #053B7A !important;
        }

        .mySwiper .swiper-pagination-bullet-active {
            background-color: #002A5B !important;
        }

        .close-btn {
            width: 35px;
            height: 30px;
            display: flex;
            justify-content: center;
            flex-direction: column;
            position: absolute;
            top: 20px;
            right: 20px;
            cursor: pointer;
        }

        .close-btn .bar {
            height: 4px;
            background: #fff;
            border-radius: 2px;
        }

        .close-btn .bar:nth-child(1) {
            transform: rotate(45deg);
        }

        .close-btn .bar:nth-child(2) {
            transform: translateY(-4px) rotate(-45deg);
        }

        .img-popup.opened {
            display: flex;
        }

        @keyframes animatepopup {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mySwiper .swiper-pagination-bullet {
            background-color: #112759 !important;
        }

        .mySwiper .swiper-pagination-bullet-active {
            background-color: #002A5B !important;
        }

        @media (max-width: 640px) {
            .swiper {
                box-shadow: none !important;
            }

            .swiper-slide {
                box-shadow: none !important;
            }

            .swiper-wrapper {
                margin: 0 !important;
                height: auto;
            }
        }

        .clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .expanded {
            max-height: 200px;
            overflow-y: auto;
            overflow-x: hidden;
            display: block;
            -webkit-line-clamp: unset;
            white-space: normal;
        }


        .top-hide {
            transform: translateY(0);
            transition: .2s all
        }

        .top-hide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: linear-gradient(180deg, #053469, transparent);
            border-radius: 8px;
        }

        .top-hide h2 {
            transition: .2s ease-in-out
        }

        .card-top-peudo:hover .top-hide {
            transform: translateY(190px);
            opacity: 0;
            transition: transform 0.4s ease-in, opacity 0.4s ease-in 0.2s;
        }

        .card-top-peudo:hover .top-hide h2 {
            opacity: 0;
        }

        .bottom-card-content::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 250px;
            z-index: -1;
            background: linear-gradient(180deg, #053469, #053469);
            opacity: .9;
        }

        .bottom-card-content {
            transition: .6s ease-in-out;
            z-index: 2;
            opacity: 0;
        }

        .card-top-peudo:hover .bottom-card-content {
            opacity: 1;
        }
    </style>
    <style>
        .container .grid {
            list-style: none !important;
        }

        .img-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: transparent;
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-content {
            background: rgba(0, 0, 0, 0.85);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            animation: animatepopup 0.3s ease-in-out forwards;

            /* Desktop default */
            width: 50vw;
            height: 90vh;
        }

        .popup-content img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            opacity: 0;
            transform: translateY(-100px);
            animation: animatepopup 0.3s ease-in-out forwards;
            border-radius: 10px;
        }

        /* Responsive for mobile screens */
        @media (max-width: 640px) {
            .popup-content {
                width: 100vw;
                height: 50vh;
            }
        }

        .close-btn {
            width: 35px;
            height: 30px;
            display: flex;
            justify-content: center;
            flex-direction: column;
            position: absolute;
            top: 20px;
            right: 20px;
            cursor: pointer;
        }

        .close-btn .bar {
            height: 4px;
            background: #fff;
            border-radius: 2px;
        }

        .close-btn .bar:nth-child(1) {
            transform: rotate(45deg);
        }

        .close-btn .bar:nth-child(2) {
            transform: translateY(-4px) rotate(-45deg);
        }

        .img-popup.opened {
            display: flex;
        }

        @keyframes animatepopup {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mySwiper .swiper-pagination-bullet {
            background-color: #112759 !important;
        }

        .mySwiper .swiper-pagination-bullet-active {
            background-color: #002A5B !important;
        }

        @media (max-width: 640px) {
            .swiper {
                box-shadow: none !important;
            }

            .swiper-slide {
                box-shadow: none !important;
            }

            .swiper-wrapper {
                margin: 0 !important;
            }
        }

        .clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .expanded {
            max-height: 200px;
            overflow-y: auto;
            overflow-x: hidden;
            display: block;
            -webkit-line-clamp: unset;
            white-space: normal;
        }
    </style>



    <div class="main relative">
        <div>

            <div class="relative w-full heroSlider opne-hide-circle">
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php foreach ($home_data['data']['sections'][0]['resolved_content']['items'] as $data) { ?>
                            <li class="relative">
                                <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> alt="<?= $data['title'] ?? "" ?>"
                                    class="w-[100%]">
                            </li>
                        <?php } ?>
                        <!-- <li class="relative">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/yOpbbMAjp3bRCyw6Ggezpg62ExIo6mw5q0wbBtdL.jpg"
                                alt="Experience Excellence" class="sm:w-auto w-[100%] sm:hidden ">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/D7gIOcx4ibJtQov1TG8s8thp4ss1zu8rMzFv1zuf.jpg"
                                alt="Experience Excellence" class="w-[100%] hidden sm:block">
                            <div class="absolute top-5 left-4 sm:top-[75px] sm:left-[180px] hidden">
                                <h2 class="text-gray-500 sm:text-4xl text-3xl font-[700]">
                                    Experience <br>
                                    <span class="text-[40px] sm:text-[60px] font-[700] text-blue-900">
                                        Excellence</span>
                                </h2>
                            </div>
                        </li>
                        <li class="relative">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/JOmoEgGsOaX6TnaaFCAcMZBhZjAe4LvaGVwpOdRy.jpg"
                                alt="Experience Excellence" class="sm:w-auto w-[100%] sm:hidden ">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/tfMcMNOxw9wX3kizhuwORzigvq3HIyX8mu145PSa.png"
                                alt="Experience Excellence" class="w-[100%] hidden sm:block">
                            <div class="absolute top-5 left-4 sm:top-[75px] sm:left-[180px] hidden">
                                <h2 class="text-gray-500 sm:text-4xl text-3xl font-[700]">
                                    Experience <br>
                                    <span class="text-[40px] sm:text-[60px] font-[700] text-blue-900">
                                        Excellence</span>
                                </h2>
                            </div>
                        </li>
                        <li class="relative">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/SoNIKummKxhNUJ4PIRpDB9tE7vlxcTgtPwzEueq9.jpg"
                                alt="Experience Excellence" class="sm:w-auto w-[100%] sm:hidden ">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/vw8t07HwnWT2vV3NcsEFwOs9qSb6NwpfLzWinGCT.png"
                                alt="Experience Excellence" class="w-[100%] hidden sm:block">
                            <div class="absolute top-5 left-4 sm:top-[75px] sm:left-[180px] hidden">
                                <h2 class="text-gray-500 sm:text-4xl text-3xl font-[700]">
                                    Experience <br>
                                    <span class="text-[40px] sm:text-[60px] font-[700] text-blue-900">
                                        Excellence</span>
                                </h2>
                            </div>
                        </li>
                        <li class="relative">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/uPfnR7sUIyzYg8HdqknuwbBF7mRdeHgc2Xd5JLPb.jpg"
                                alt="Experience Excellence" class="sm:w-auto w-[100%] sm:hidden ">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/YdGd9yYi7trUsZyoMnWFrbprGWn0fbmrHu88gMNW.png"
                                alt="Experience Excellence" class="w-[100%] hidden sm:block">
                            <div class="absolute top-5 left-4 sm:top-[75px] sm:left-[180px] hidden">
                                <h2 class="text-gray-500 sm:text-4xl text-3xl font-[700]">
                                    Experience <br>
                                    <span class="text-[40px] sm:text-[60px] font-[700] text-blue-900">
                                        Excellence</span>
                                </h2>
                            </div>
                        </li> -->
                    </ul>
                </div>
                <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center  justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center  justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>

            </div>

            <div class="ralative hidden">
                <img src="https://res.cloudinary.com/dvzfuapyy/image/upload/v1730297499/uvr4w0120yj7kwuxipip.png"
                    alt="Experience Excellence" class="sm:w-auto w-[100%] sm:hidden ">
                <img src="assets/images/hero_bannner.jpg" alt="Experience Excellence" class="w-[100%] hidden sm:block">

                <div class="absolute top-5 sm:top-[50px] sm:left-[80px] left-[30px]">
                    <h2 class="text-gray-500 sm:text-4xl text-3xl font-[700]">
                        Experience <br>
                        <span class="text-[40px] sm:text-[60px] font-[700] text-blue-900">
                            Excellence</span>
                    </h2>
                </div>
            </div>
        </div>




        <div>
            <div class="mt-10 px-0 custom-container-1450 custom-container-1280">
                <div class="swiper mySwiper w-full">
                    <div class="swiper-wrapper">
                        <!-- SLIDE 1 -->
                        <?php
                        foreach ($home_data['data']['sections'][1]['resolved_content']['media'] as $data) {
                            ?>
                            <div class="swiper-slide px-3 ">
                                <div class="overflow-hidden">
                                    <div class="relative w-full card-top-peudo rounded-[8px] cursor-pointer">
                                        <div class="top-hide">
                                            <div class="absolute z-10 p-3">
                                                <!-- <h2 class="text-[35px] 2xl:text-[35px] lg:text-[24px] leading-8 font-[700] text-left "
                                                style="color: #B4D7FF;">
                                                Excellence <br>
                                                <span
                                                    class="text-[22px] 2xl:text-[22px] lg:text-[16px] font-[700] text-white">
                                                    In Action</span>
                                            </h2> -->
                                                <?= $data['heading'] ?>
                                            </div>
                                        </div>
                                        <div>
                                            <img <?= cmsAssetImageAttrs(empty($data['media_file']) ? ($data['media_url'] ?? '') : ($data['media_file'] ?? '')) ?>
                                                class="w-[100%]" alt="">
                                        </div>
                                        <div class="absolute bottom-0 px-6 z-10 bottom-card-content bottom-open w-full">
                                            <div class="relative bottom-[16px]">
                                                <!-- <h2 class="text-[35px] 2xl:text-[35px] lg:text-[24px] leading-8 font-[700] text-left "
                                                style="color: #B4D7FF;">
                                                Excellence <br>
                                                <span
                                                    class="text-[22px] 2xl:text-[22px] lg:text-[16px] font-[700] text-white">
                                                    In Action</span>
                                            </h2> -->
                                                <?= $data['heading'] ?>
                                                <!-- <p class="mt-3 text-white text-left">At Allenhouse Schools, excellence is
                                                more than a goal; it is a way of life.</p> -->
                                                <?= $data['content'] ?>
                                                <button class="w-[100%]"><a href="excellence-in-action.php"
                                                        class=" rounded-full text-blue-main p-2 font-[600] bg-white mt-5 flex justify-center items-center gap-2">Read
                                                        More

                                                        <svg width="14" height="10" viewBox="0 0 14 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.929932 5.16199L12.6731 5.16199" stroke="#112759"
                                                                stroke-width="1.5" stroke-linecap="round"></path>
                                                            <path d="M9.42798 1.39856L13.1917 5.16174L9.42798 8.92542"
                                                                stroke="#112759" stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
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
                <div class="swiper-pagination  mt-4"></div>
            </div>

            <!-- SLIDE 2 -->
            <!-- <div class="swiper-slide px-3 ">
                    <div class="overflow-hidden">
                        <div class="relative w-full card-top-peudo rounded-[8px] cursor-pointer">
                            <div class="top-hide">
                                <div class="absolute z-10 p-3">
                                    <h2
                                        class="text-[35px] 2xl:text-[35px] lg:text-[24px] leading-8 font-[700] text-left text-white">
                                        Celebrating <br>
                                        <span class="text-[22px] 2xl:text-[22px] lg:text-[16px] font-[700]"
                                            style="color: #B4D7FF;">
                                            Excellence</span>
                                    </h2>
                                </div>
                            </div>
                            <div>
                                <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/DV8LRSenVUEmBD0zAmuTGqKTESmJvbKHcwYuZpou.png"
                                    class="w-[100%]" alt="">
                            </div>
                            <div class="absolute bottom-0 px-6 z-10 bottom-card-content bottom-open w-full">
                                <div class="relative bottom-[16px]">
                                    <h2
                                        class="text-[35px] 2xl:text-[35px] lg:text-[24px] leading-8 font-[700] text-left text-white">
                                        Celebrating <br>
                                        <span class="text-[22px] 2xl:text-[22px] lg:text-[16px] font-[700]"
                                            style="color: #B4D7FF;">
                                            Excellence</span>
                                    </h2>
                                    <p class="mt-3 text-white text-left">At Allenhouse Schools, excellence is
                                        not just a value we uphold; it is a way of life that permeates every
                                        aspect of our educational journey. </p>

                                    <button class="w-[100%]"><a href=""></a><a href="celebrating-excellence"
                                            class=" rounded-full text-blue-main p-2 font-[600] bg-white mt-5 flex justify-center items-center gap-2">Read
                                            More

                                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.929932 5.16199L12.6731 5.16199" stroke="#112759"
                                                    stroke-width="1.5" stroke-linecap="round"></path>
                                                <path d="M9.42798 1.39856L13.1917 5.16174L9.42798 8.92542"
                                                    stroke="#112759" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            <!-- SLIDE 3 -->
            <!-- <div class="swiper-slide px-3 ">
                    <div class="overflow-hidden">
                        <div class="relative w-full card-top-peudo rounded-[8px] cursor-pointer">
                            <div class="top-hide">
                                <div class="absolute z-10 p-3">
                                    <h2 class="text-[35px] 2xl:text-[35px] lg:text-[24px] leading-8 font-[700] text-left "
                                        style="color: #B4D7FF;">
                                        Excellence <br>
                                        <span class="text-[22px] 2xl:text-[22px] lg:text-[16px] font-[700] text-white">
                                            In the Spotlight</span>
                                    </h2>
                                </div>
                            </div>
                            <div>
                                <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/klqZPlKJ6F4kzE9oOphguGT5DCVRbspbHy7AgIuY.png"
                                    class="w-[100%]" alt="">
                            </div>
                            <div class="absolute bottom-0 px-6 z-10 bottom-card-content bottom-open w-full">
                                <div class="relative bottom-[16px]">
                                    <h2 class="text-[35px] 2xl:text-[35px] lg:text-[24px] leading-8 font-[700] text-left "
                                        style="color: #B4D7FF;">
                                        Excellence <br>
                                        <span class="text-[22px] 2xl:text-[22px] lg:text-[16px] font-[700] text-white">
                                            In the Spotlight</span>
                                    </h2>
                                    <p class="mt-3 text-white text-left">At Allenhouse, the pursuit of
                                        excellence is not confined to the classroom. </p>
                                    <button class="w-[100%]"><a href="excellence-in-spotlight"
                                            class=" rounded-full text-blue-main p-2 font-[600] bg-white mt-5 flex justify-center items-center gap-2">Read
                                            More

                                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.929932 5.16199L12.6731 5.16199" stroke="#112759"
                                                    stroke-width="1.5" stroke-linecap="round"></path>
                                                <path d="M9.42798 1.39856L13.1917 5.16174L9.42798 8.92542"
                                                    stroke="#112759" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            <!-- SLIDE 4 -->
            <!-- <div class="swiper-slide px-3 ">
                    <div class="overflow-hidden">
                        <div class="relative w-full card-top-peudo rounded-[8px] cursor-pointer">
                            <div class="top-hide">
                                <div class="absolute z-10 p-3">
                                    <h2 class=" text-[22px] 2xl:text-[22px] lg:text-[16px] leading-8 font-[700] text-left "
                                        style="color: #fff;">
                                        Embark on a Journey of<br>
                                        <span
                                            class="text-[35px] 2xl:text-[35px] lg:text-[24px] font-[700] text-[#B4D7FF]">
                                            Excellence</span>
                                    </h2>
                                </div>
                            </div>
                            <div>
                                <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/tKxpMIlSlPOucpiZ7bgePiTenLelAQro8RMHcXrk.png"
                                    class="w-[100%]" alt="">
                            </div>
                            <div class="absolute bottom-0 px-6 z-10 bottom-card-content bottom-open w-full">
                                <div class="relative bottom-[16px]">
                                    <h2 class=" text-[22px] 2xl:text-[22px] lg:text-[16px] leading-8 font-[700] text-left "
                                        style="color: #fff;">
                                        Embark on a Journey of<br>
                                        <span
                                            class="text-[35px] 2xl:text-[35px] lg:text-[24px] font-[700] text-[#B4D7FF]">
                                            Excellence</span>
                                    </h2>
                                    <p class="mt-3 text-white text-left">At Allenhouse Schools, the pursuit of
                                        excellence is more than a goal; it is a commitment that permeates every
                                        aspect of student life. </p>
                                    <button class="w-[100%]"><a href="embark-on-journey"
                                            class=" rounded-full text-blue-main p-2 font-[600] bg-white mt-5 flex justify-center items-center gap-2">Read
                                            More

                                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.929932 5.16199L12.6731 5.16199" stroke="#112759"
                                                    stroke-width="1.5" stroke-linecap="round"></path>
                                                <path d="M9.42798 1.39856L13.1917 5.16174L9.42798 8.92542"
                                                    stroke="#112759" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination  mt-4"></div>
        </div>
    </div>
    </div> -->



            <div style="background-image: url('https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/NEg8GvmpkpIMpsvOF33ni6DGlQiEsGhKb8BpEOo4.png');  background-repeat: no-repeat;"
                class="bg-cover">
                <div
                    class="mt-10 sm:mt-8 sm:py-16 py-4 2xl:w-[880px] lg:w-[624px] md:w-[467px] sm:w-[340px] sm:mx-auto mx-3">
                    <div class="text-center">
                        <!-- <h2 class="text-[32px] font-[700] leading-9 text-blue-main  relative">Allenhouse Group
                        </h2>
                        <p class="mt-3 text-[#808080] text-[18px]">At <strong>Allenhouse Group of Schools</strong>, we
                            make
                            concerted efforts to provide quality education and develop a positive learning culture,
                            which, if nurtured, can lead to academic brilliance, innovation, and holistic
                            self-development.
                            As
                            one of the premier educational
                            institutions in Kanpur, we are proud to offer high-quality education, which is evident
                            through
                            the
                            modern facilities, our forward looking curriculum, and an ecosystem of learning that is
                            multidisciplinary.
                        </p>
                        <p class="mt-3 text-[#808080] text-[18px]">Education is both the propagation of knowledge and
                            moral
                            education, nurturing the student s innovative potential, and

                            helping them become a proactive force of change. Our institutions aim to produce holistic
                            individuals by ensuring a healthy

                            combination of classwork, many co-curricular activities, and other life skills aimed at
                            helping
                            students make informed

                            decisions about their future career paths.</p> -->
                        <?= $home_data['data']['sections'][2]['content'] ?? "" ?>
                    </div>
                </div>
            </div>
            <div class="sm:mt-10">

                <div class="bg-[#132959] text-center pt-5 sm:pb-2 pb-5">
                    <h2 class="text-[32px] font-[700] leading-9 text-white  relative text-center ">Legacy of Excellence
                    </h2>
                </div>
                <div class="sm:py-8 py-5 bg-feature m-bg-feature ">
                    <div class="grid grid-cols-1 sm:grid-cols-5 ">
                        <?php
                        foreach ($statistic_data['data'][0]['items'] as $data) {
                            ?>
                            <div class="flex justify-center gap-4 items-center sm:py-0 py-6">
                                <span class="sm:w-[50%] w-[35%] inline-block "><img src="assets/images/icons/thump.png"
                                        alt="Years" class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]"
                                        style="margin: 0 0 0 auto;"></span>
                                <div class="inline-block w-[50%]">
                                    <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        "><?= $data['count'] ?? "" ?></h2>
                                    <h3
                                        class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px] ">
                                        <?= $data['heading'] ?? "" ?>
                                    </h3>
                                </div>
                            </div>
                        <?php } ?>
                        <!-- <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                            <span class="sm:w-[50%] w-[35%] inline-block "><img src="assets/images/icons/campus.png"
                                    alt="Campus" class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]"
                                    style="margin: 0 0 0 auto;"></span>
                            <div class="inline-block w-[50%]">
                                <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">25+</h2>
                                <h3
                                    class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                                    Campus</h3>
                            </div>
                        </div>
                        <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                            <span class="sm:w-[50%] w-[35%] inline-block "><img src="assets/images/icons/students.png"
                                    alt="Students" class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]"
                                    style="margin: 0 0 0 auto;"></span>
                            <div class="inline-block w-[50%]">
                                <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">30,000+</h2>
                                <h3
                                    class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                                    Students</h3>
                            </div>
                        </div>
                        <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                            <span class="sm:w-[50%] w-[35%] inline-block "><img src="assets/images/icons/staff.png"
                                    alt="Staff" class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]"
                                    style="margin: 0 0 0 auto;"></span>
                            <div class="inline-block w-[50%]">
                                <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">1850+</h2>
                                <h3
                                    class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                                    Staff</h3>
                            </div>
                        </div>
                        <div class="flex justify-center gap-4 items-center ">
                            <span class="sm:w-[50%] w-[35%] inline-block "><img src="assets/images/icons/allumi.png"
                                    alt="Alumni" class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]"
                                    style="margin: 0 0 0 auto;"></span>
                            <div class="inline-block w-[50%]">
                                <h2
                                    class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] ">
                                    15000+</h2>
                                <h3
                                    class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                                    Alumni</h3>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>


        <div class=" 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-5 mt-10">
            <div class="text-center">
                <h2 class="text-[32px] font-[700] leading-8 text-blue-main">Our Philosophy <span class="sm:hidden">
                        <br></span> Centres Around
                </h2>
            </div>
            <div class="relative w-full glide-0222 mt-5 opne-hide-circle">
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="relative w-full overflow-hidden  p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php
                        foreach ($home_data['data']['sections'][4]['resolved_content']['items'] as $data) {
                            ?>
                            <li>
                                <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> alt="<?= $data['title'] ?>"
                                    class="w-[100%] rounded-[12px]">
                                <div class="mt-2">
                                    <h2 class="text-[18px] font-[700] leading-5 text-blue-main"><?= $data['title'] ?></h2>
                                    <p class="text-gray-600 text-[16px] mt-1"><?= $data['description'] ?></p>
                                </div>
                            </li>
                        <?php } ?>

                    </ul>
                </div>
                <!-- Controls -->
                <div class="absolute left-0 xl:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center relative sm:right-[66px] justify-center hidden hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center relative sm:left-[66px] justify-center hidden hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
                <div class="absolute bottom-[-20px] flex items-center justify-center w-full gap-2"
                    data-glide-el="controls[nav]">
                    <button class=" group" data-glide-dir="=0" aria-label="goto slide 1"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-none"></span></button>
                    <button class=" group" data-glide-dir="=1" aria-label="goto slide 2"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-non2"></span></button>
                    <button class=" group" data-glide-dir="=2" aria-label="goto slide 3"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-none"></span></button>
                    <button class=" group" data-glide-dir="=3" aria-label="goto slide 4"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-200 focus:outline-none"></span></button>
                </div>
            </div>
        </div>
        <style>
            .academic-box {
                border-radius: 12px;
                transition: all 0.3s ease;
            }

            .academic-box:hover {
                box-shadow: 5px 5px 15px rgba(17, 39, 89, 0.8);
                /* More visible shadow */
                border-radius: 12px;
            }
        </style>

        <div style="background-image: url('https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/NEg8GvmpkpIMpsvOF33ni6DGlQiEsGhKb8BpEOo4.png');  background-repeat: no-repeat;"
            class="bg-cover  sm:mt-20 mt-10 pt-5 pb-16">
             <h2 class="text-[28px] sm:text-[30px] font-[700] leading-10  text-blue-main relative text-center"><?= $home_data['data']['sections'][5]['content_heading'] ?? "" ?> </h2>
           <!--  <div class="container mx-auto">

                <ul
                    class="grid sm:grid-cols-3 grid-cols-2 sm:gap-5 gap-3 sm:mt-5 mt-10 sm:mx-[80px] sm:px-0 px-3 sm:pl-[100px] pl-[10px]">
                    <li class="mx-auto"><a href="robotics" class=""><img
                                class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/4YU1RJsoAcFk8RBsf8MjzVL6butg9UUVT8e97bTH.png"
                                alt=""></a></li>
                    <li class="mx-auto"><a href="sports" class=""><img
                                class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/559cOuwQPnCYCXTI2IICDE9yYKtfHc3WnQ3TjfnV.png"
                                alt=""></a></li>
                    <li class="mx-auto"><a href="animation-master-class" class=""><img
                                class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/k08SgzoJXQLILC3TCqyxdamwOArsW34dckASne13.png"
                                alt=""></a></li>
                    <li class="mx-auto"><a href="oluxi-smart-class" class=""><img
                                class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/mg187WJxFX1PudaOHFfmIdLP5my6iNPfDqYfJQSJ.png"
                                alt=""></a></li>
                    <li class="mx-auto"><a href="coding" class=""><img
                                class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/mF2NgCb9CIXWZ1JKmEUGrvifSzHCSOkaQosz58Vg.png"
                                alt=""></a></li>
                    <li class="mx-auto"><a href="innovation" class=""><img
                                class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/UN6vpOmxGsm0Lslynx9b82Skj0kAT2PcKlhkTtjp.png"
                                alt=""></a></li>
                </ul>
            </div>  -->

            <div class="container mx-auto">
                <ul
                    class="grid sm:grid-cols-3 grid-cols-2 sm:gap-5 gap-3 sm:mt-5 mt-10 sm:mx-[80px] sm:px-0 px-3 sm:pl-[100px] pl-[10px]">
                    <?php foreach ($home_data['data']['sections'][5]['resolved_content']['media'] as $data) { ?>
                         <li class="mx-auto"><a href="robotics.php" class=""><img
                                    class="border-[1px] border-blue-main  academic-box sm:w-[80%] w-[]"
                                    <?= cmsAssetImageAttrs($data['media_file'] ?? '') ?>
                                    alt=""></a></li>
                    <?php } ?>

                </ul>
            </div>
        </div>
    </div>

    <div>
        <!-- <h2 class="text-[28px] sm:text-[30px] font-[700] leading-10  text-blue-main relative text-center mt-10">
            Cambridge Curriculum</h2> -->
        <div class="mt-10 sm:flex sm:justify-center sm:items-center sm:mx-[100px] sm:px-0 px-10 gap-20">
            <div class="sm:w-[30%]">
                <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/r7CG61YuqFFYKlDUnAYXBCRLNiA8sQhr1hMnqA6w.png"
                    alt="">
            </div>

            <div class="sm:w-[40%]">
                <div>
                    <p class="mt-5 text-gray-600">At Allenhouse Public School, we offer Cambridge Curriculum
                    </p>
                </div>

                <div class="mt-3">
                    <a href="cambridge.php" class="text-[15px] text-blue-main font-[600]">Read More...</a>
                </div>
            </div>
        </div>
    </div>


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
            $videoId = ltrim($urlParts['path'], '/');
            $embedUrl = "https://www.youtube.com/embed/" . $videoId;
        }
    }
    ?>
    <div class="sm:mt-[100px] mt-10">
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto ">
            <?php if (!empty($embedUrl)): ?>
                <div class="relative ">
                    <div class="o-video mx-auto">

                        <iframe class="w-full h-full rounded-xl" src="<?php echo htmlspecialchars($embedUrl); ?>"
                            title="YouTube video" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-center text-black text-[30px] font-[500]">Video not available</p>
            <?php endif; ?>
        </div>
    </div>
    </div>


    <div class="sm:mt-12 mt-8 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto relative">
        <div class="mx-5">
            <div class="text-center">
                <h2 class="text-[30px] font-[700] leading-10 text-blue-main relative">Group Campuses</h2>
            </div>

            <div class="relative w-full glide-0333 mt-5 opne-hide-circle">
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php
                        foreach ($home_data['data']['sections'][8]['resolved_content']['items'] as $data) {
                            ?>
                            <li class="bg-white mb-5 rounded-[10px] "
                                style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                                <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> alt="<?= $data['title'] ?? "" ?>"
                                    alt="APS Rooma" class="w-[100%] rounded-[10px]">
                                <div class="mx-3 mt-4 mb-5">
                                    <h2 class="text-[22px] font-[700] leading-8 text-blue-main"><?= $data['title'] ?? "" ?>
                                    </h2>
                                    <div class="mt-3">
                                        <!-- <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Kulgaon road, National Highway 2, Chakeri Ward, Kanpur, Uttar Pradesh 208008">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Rooma, Kanpur
                                        </p>
                                    </div> -->
                                        <?= $data['description'] ?? "" ?>

                                        <button class="w-full rounded-full text-white bg-blue-main mt-5">
                                            <a href="<?= $data['link_url'] ?? "" ?>"
                                                class="flex items-center gap-2 p-2 justify-center">
                                                Visit Website

                                                <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                        stroke-width="1.5" stroke-linecap="round" />
                                                    <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                        stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>

                                            </a>
                                        </button>
                                    </div>
                                </div>


                            </li>
                        <?php } ?>
                        <!-- <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/Allenhouse-Panki.jpg" alt="APS Panki"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allenhouse Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]" alt="884 B Block, Panki Rd, MIG,
                                                Ratanpur, Colony, Panki, Kanpur, Uttar Pradesh 208020">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Panki, Kanpur
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:918853075656"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 8853075656</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">
                                        <a href="https://allenhousepanki.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/Allenhouse-Jhansi.jpg" alt="APS Jhansi"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allenhouse Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt=">Allenhouse Public School Phase I, 1st A Growth  Centre, Bijauli Jhansi, India, 284135">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Bijauli, Jhansi</p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:917380850614"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7380850614</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">
                                        <a href="https://allenhousejhansi.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
                            <img src="assets/images/Allenhouse-Lucknow.jpg" alt="APS  Lucknow"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allenhouse Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Allenhouse Public School Plot No. HS01, Sector 6C, Vrindavan Yojna Near Teli Bagh, Lucknow">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Vrindavan Yojna, Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a class="text-gray-500 capitalize text-[16px] w-[85%]">+91 9026624548 </a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenhouselucknow.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/Allenhouse-Ghaziabad.jpg" alt="APS Ghaziabad"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allenhouse Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Allenhouse Public School Sector 2A, Vasundhara, Ghaziabad, Uttar Pradesh, 201012">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Vasundhara, Ghaziabad
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:916390907005"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 6390907005</a>

                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenhouseghaziabad.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/Allenhouse-Agra.jpg" alt="APS Agra" class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allenhouse Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Shastripuram, Agra
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="918090155519"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 8090155519</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenhouseagra.com/"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                       
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/AK-Kakadeo.jpg" alt="AkidKakdeo"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allen
                                    Kids
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Kakadeo, Kanpur
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="917042676336"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7042676336</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenkidskakadeo.in/"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
                            <img src="assets/images/school/AK-Swaroop-Nagar.jpg" alt="AkidSwaropnagar"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allen Kids </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Swaroop Nagar, Kanpur
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="917800661660"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7800661660
                                            </a> </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenkidsswaroopnagar.in"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/all_media/z9rrvVC7r7uA1XAdtNYlWhM8RS1bcXFpg5USGD2m.webp"
                                alt="Akid MukherjiVihar" class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allen Kids
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Mukherji Vihar, Kanpur
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:916390907030"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 6390907030
                                            </a></p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenkidsmukherjivihar.in/"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/AK-Bareilly.jpg" alt="Akid Bareilly"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Allen
                                    Kids
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Veer Savarkar Nagar,
                                            Bareilly
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="919720010109"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 9720010109
                                            </a> </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://allenkidsbareilly.in"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                       
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Kalyanpur.jpg" alt="DPS Kalyanpur"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Kalyanpur, Kanpur
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:919044055605"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 9044055605
                                            </a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://dpskalyanpur.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Unnao.jpg" alt="DPS Unnao"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Akrampur, Unnao
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="919839513636"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 9839513636</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://www.dpsunnao.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Indira-Nagar.jpg" alt="DPS Indira Nagar"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Indira Nagar, Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:915222717293"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 5222717293</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://www.dpsindiranagar.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-ldeco.jpg" alt="DPS Eldeco"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi
                                    Public School</h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Eldeco Colony, Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:917522002115"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7522002115</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://www.dpseldeco.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>

                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Gomti-Nagar.jpg" alt="DPS Gomti Nagar Extension"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Gomti Nagar Extn.,
                                            Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:917275036866"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7275036866</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://www.dpsgomtinagar.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-JANKIPURAm.jpg" alt="DPS Jankipuram"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Jankipuram Extn.,
                                            Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:918737040977"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 8737040977</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="http://www.dpsgnext.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Amrapli-Yojna.jpg" alt="DPS Amrapali"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Amrapali Yojna, Dubagga,
                                            Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:918707354579"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 8707354579</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://dpsamrapali.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPSBareilly.jpg" alt="DPS Bareilly"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Parsakhera, Bareilly
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:917081444424"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7081444424</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://dpsbareilly.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Saharanpur.jpg" alt="DPS Saharanpur"
                                class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Delhi Road, Saharanpur
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:917088100160"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 7088100160</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="https://www.dpssaharanpur.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>

                        </li>
                        <li class="bg-white mb-5 rounded-[10px]"
                            style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">

                            <img src="assets/images/school/DPS-Gomti-Nagar-Jr-Branch.jpg"
                                alt="DPS Gomti Nagar Junior Branch" class="w-[100%] rounded-[10px]">
                            <div class="mx-3 mt-4 mb-5">
                                <h2 class="text-[22px] font-[700] leading-8 text-blue-main">Delhi Public School Jr.
                                </h2>
                                <div class="mt-3">
                                    <div class="flex gap-3">
                                        <span class="mt-1">
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/qKFSIgTCmpqF5xxyzQqjb5xmKnxOXS6ajDtprdxz.png"
                                                class="w-[20px] h-[20px]"
                                                alt="Plot No. C2, Sector-C2, Shastripuram, Agra, Uttar Pradesh-282007">
                                        </span>
                                        <p class="text-gray-500 capitalize text-[16px] w-[85%]">Gomti Nagar Vistar,
                                            Lucknow
                                        </p>
                                    </div>
                                    <div class="flex gap-3 mt-2 items-center">
                                        <span>
                                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                                class="w-[20px] h-[20px]" alt="2652 255 5468, 2652 255 5468">
                                        </span>
                                        <p><a href="tel:919151112813"
                                                class="text-gray-500 capitalize text-[16px] w-[85%]">+91 9151112813</a>
                                        </p>
                                    </div>
                                    <button class="w-full rounded-full text-white bg-blue-main mt-5">

                                        <a href="http://www.dpsgnext.com"
                                            class="flex items-center gap-2 p-2 justify-center">
                                            Visit Website

                                            <svg width="15" height="10" viewBox="0 0 15 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.36914 4.71826L13.1123 4.71826" stroke="white"
                                                    stroke-width="1.5" stroke-linecap="round" />
                                                <path d="M9.86719 0.955078L13.6309 4.71826L9.86719 8.48193"
                                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </a>
                                    </button>
                                </div>
                            </div>
                        </li> -->
                    </ul>
                </div>
                <!-- Controls -->
                <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
                <div class="absolute bottom-[-20px] flex items-center justify-center w-full gap-2"
                    data-glide-el="controls[nav]">
                    <button class=" group" data-glide-dir="=0" aria-label="goto slide 1"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                    <button class=" group" data-glide-dir="=1" aria-label="goto slide 2"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-non2"></span></button>
                    <button class=" group" data-glide-dir="=2" aria-label="goto slide 3"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                    <button class=" group" data-glide-dir="=3" aria-label="goto slide 4"><span
                            class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .swiper-container {
            width: 110%;
            height: auto;
            margin: 0 -88px;
            padding: 40px 0;
        }

        .swiper-slide {
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            transform: perspective(1000px) rotateX(2deg) !important;
            animation: curveWave 4s ease-in-out infinite alternate;
        }

        .swiper-slide img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .swiper-wrapper {
            height: auto !important
        }

        @keyframes curveWave {
            0% {
                transform: perspective(800px) rotateX(2deg) rotateY(-2deg);
            }

            100% {
                transform: perspective(800px) rotateX(-2deg) rotateY(2deg);
            }
        }
    </style>


    <div class="relative sm:py-6 py-5 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto mt-10">
        <?= $home_data['data']['sections'][9]['content'] ?? "" ?>
    </div>

    <div class="img-popup">
        <div class="popup-content">
            <img src="" alt="Popup Image">
            <div class="close-btn">
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
    </div>


    <div class="relative  mt-10" id="testimonials">
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 mx-3 px-3">
            <div class="text-center">
                <h2 class="text-[28px] sm:text-[30px] font-[700] leading-10 text-blue-main relative">Testimonials</h2>
            </div>
            <div class="relative  sm:pt-5 pt-2 ">
                <div id="tab-1" class="tab-content current Testimonials">
                    <div class=" overflow-hidden mt-1" data-glide-el="track">
                        <ul class="glide__slides">
                            <?php
                            foreach ($home_data['data']['sections'][10]['resolved_content']['items'] as $data) {
                                $testimonialName = htmlspecialchars(strip_tags((string) ($data['heading'] ?? $data['title'] ?? $data['name'] ?? '')), ENT_QUOTES, 'UTF-8');
                                ?>

                                <li
                                    class=" sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                    <div class="text-center sm:w-[30%] w-[90%]">
                                        <img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                            alt="<?= $testimonialName ?>"
                                            class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px]">
                                        <h2 class="font-[700] text-[16px] text-gray-100"><?= $testimonialName ?></h2>
                                    </div>
                                    <div class="sm:w-[50%] w-[90%] sm:mt-0 mt-3 sm:text-left text-center ">
                                        <p
                                            class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                            <?= strip_tags($data['description']) ?? "" ?>
                                        </p>
                                        <button class="moreless-button font-[600] text-white text-sm mt-1">Read
                                            more...</button>
                                    </div>
                                </li>
                            <?php } ?>

                            <!-- <li
                                class=" sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                <div class="text-center sm:w-[30%] w-[90%]">
                                    <img src="assets/images/t2.png" alt="Hadiya Fatima"
                                        class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px] ">
                                    <h2 class="font-[700] text-[16px] text-gray-100">Parents of Yug Raizada Class 3 A
                                    </h2>
                                </div>
                                <div class="sm:w-[60%] w-[90%] sm:mt-0 mt-3  sm:text-left text-center">
                                    <p
                                        class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                        We, as parents, are thrilled to share our outstanding experience with Allen
                                        House
                                        School! The team's empathy towards students is truly commendable.
                                        When our child became restless, cranky, and difficult to manage in class, they
                                        skillfully identified the root
                                        cause and addressed it with kindness, understanding, and patience. This approach
                                        has
                                        made a profound impact on our child's growth, development, and overall
                                        well-being
                                        The school's focus on nurturing each child's unique talent and proficiency is
                                        genuinely
                                        impressive. The engaging and interactive classes have helped our child gain
                                        comprehensive knowledge, confidence, and a love for learning. We are overjoyed
                                        to
                                        see
                                        him thrive in various fields, including sports, elocution, and even representing
                                        the
                                        school in inter-school events!
                                        We are deeply grateful to the school in all respects
                                        for fostering a supportive, encouraging, and inclusive environment. A special
                                        mention to
                                        the widened vision and involvement of the principal ma’am in nurturing the
                                        vision
                                        and
                                        qualities of an individual and getting the best out of each. Keep up the
                                        fantastic
                                        work,
                                        Allen House School! Your dedication to shaping young minds and inspiring future
                                        leaders
                                        is truly appreciated!
                                    </p>
                                    <button class="moreless-button font-[600] text-white text-sm mt-1">Read
                                        more...</button>
                                </div>
                            </li>
                            <li
                                class=" sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                <div class="text-center sm:w-[30%] w-[90%]">
                                    <img src="assets/images/t3.png" alt="Parents of Vedant Singh"
                                        class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px] ">
                                    <h2 class="font-[700] text-[16px] text-gray-100">Mother of Aarush Nigam Class 8A
                                    </h2>
                                </div>
                                <div class="sm:w-[60%] w-[90%] sm:mt-0 mt-3  sm:text-left text-center">
                                    <p
                                        class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                        Allen House Public School is doing excellent in all the fields especially giving
                                        a
                                        lot
                                        of exposure to children. Very nicely planned and organized Academic programme.
                                        Good
                                        efforts by all teachers.
                                        I am very grateful to all teachers, coordinator and Principal.
                                        My child is being groomed very well. I feel that my decision was right in
                                        sending my
                                        child to this School. Keep it up! I wish for a great success to Allen House
                                        Public
                                        School
                                    </p>
                                    <button class="moreless-button font-[600] text-white text-sm mt-1">Read
                                        more...</button>
                                </div>
                            </li>


                            <li
                                class=" sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                <div class="text-center sm:w-[30%] w-[90%]">
                                    <img src="assets/images/t4.png" alt="Parents of Kushagra Dubey"
                                        class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px] ">
                                    <h2 class="font-[700] text-[16px] text-gray-100">Father of Shikhar Singh Class 8A
                                    </h2>
                                </div>
                                <div class="sm:w-[60%] w-[90%] sm:mt-0 mt-3  sm:text-left text-center">
                                    <p
                                        class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                        Allenhouse Khalasi Lines provides numerous learning opportunities in academics
                                        as
                                        well
                                        as in sports. The school faculty is excellent and the teachers are always
                                        helpful.
                                    </p>
                                    <button class="moreless-button font-[600] text-white text-sm mt-1">Read
                                        more...</button>
                                </div>
                            </li>
                            <li
                                class=" sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                <div class="text-center sm:w-[30%] w-[90%]">
                                    <img src="assets/images/t5.png" alt="Parents of Rishik Jain"
                                        class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px] ">
                                    <h2 class="font-[700] text-[16px] text-gray-100">Mother of Krishan Jakhodia Class 6B
                                    </h2>
                                </div>
                                <div class="sm:w-[60%] w-[90%] sm:mt-0 mt-3  sm:text-left text-center">
                                    <p
                                        class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                        I am completely satisfied with the school, its faculty and the extra curriculars
                                        organized regularly. The teachers clear my child's concepts impressively
                                        and he has started participating keenly in sports and other activities.
                                        I have observed positive
                                        improvements and expect to see more results in the near future.
                                    </p>
                                    <button class="moreless-button font-[600] text-white text-sm mt-1">Read
                                        more...</button>
                                </div>
                            </li>
                            <li
                                class=" sm:flex items-start gap-2 mb-4 border-[1px] border-gray-300 p-3 rounded-[8px] bg-blue-main">
                                <div class="text-center sm:w-[30%] w-[90%]">
                                    <img src="assets/images/t6.png" alt="Dr. Insha Shamim"
                                        class="mb-2 mx-auto rounded-[10px] w-[130px] h-[130px] ">
                                    <h2 class="font-[700] text-[16px] text-gray-100">Mother of Mohd. Ashar Class 6-C
                                    </h2>
                                </div>
                                <div class="sm:w-[60%] w-[90%] sm:mt-0 mt-3  sm:text-left text-center">
                                    <p
                                        class="testimonial-text text-[16px] text-gray-200 text-center sm:text-left clamp-2">
                                        I'm a proud parent of Mohd. Ashar Class 6-C, I'm really excited to share that my
                                        son
                                        has
                                        learnt a lot during the wonderful six years in this prestigious institution.

                                        At
                                        Allenhouse students are encouraged to become independent thinkers and active
                                        learners.
                                        The teachers have a nurturing, professional, and supportive approach, which
                                        helps
                                        students achieve good academic results. Apart from academics, the school also
                                        lays
                                        emphasis on co-curricular activities which are quintessential for the overall
                                        development of a child. The wide range of activities such as basketball,
                                        swimming,
                                        robotics, animation, coding, literary events instill a sense of self confidence
                                        and
                                        enthusiasm among children. I'm really glad to see my child as a budding
                                        Allenites.
                                    </p>
                                    <button class="moreless-button font-[600] text-white text-sm mt-1">Read
                                        more...</button>
                                </div>
                            </li> -->

                        </ul>
                    </div>
                    <!-- Controls -->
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

        <div class="relative mt-8 mb-10">
            <!-- <div class="absolute top-[-235px] -z-50">
                <img src="https://res.cloudinary.com/dvzfuapyy/image/upload/v1730307222/Group_53_s3txur.png"
                    class="w-[100%] h-[100vh] object-top" alt="Testimonial Shape">
            </div> -->
            <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
                <div class="text-center">
                    <h2 class="text-[28px] sm:text-[32px] font-[700] leading-10  text-blue-main relative">Gallery
                    </h2>
                </div>
                <div class="relative Images sm:pt-5 pt-2  opne-hide-circle">

                    <div class="overflow-hidden mt-1" data-glide-el="track">
                        <ul
                            class="relative w-full overflow-hidden p-0 pb-5 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                            <?php
                            foreach ($home_data['data']['sections'][11]['resolved_content']['items'] as $data) {
                                ?>
                                <li class="mb-4">
                                    <div class="flex">
                                        <div><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?>
                                                alt="<?= $data['title'] ?? "" ?>"></div>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Controls -->
                    <div class="absolute left-0 hidden sm:flex items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                        data-glide-el="controls">
                        <button
                            class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button
                            class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>

                    <div class="absolute bottom-0 flex items-center justify-center w-full gap-2 hidden"
                        data-glide-el="controls[nav]">
                        <button class=" group" data-glide-dir="=0" aria-label="goto slide 1"><span
                                class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                        <button class=" group" data-glide-dir="=1" aria-label="goto slide 2"><span
                                class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-non2"></span></button>
                        <button class=" group" data-glide-dir="=2" aria-label="goto slide 3"><span
                                class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                        <button class=" group" data-glide-dir="=3" aria-label="goto slide 4"><span
                                class="block w-[10px] h-[10px] transition-colors duration-300 rounded-full bg-gray-300 focus:outline-none"></span></button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="photos.php"
                            class="text-[16px]font-[600] rounded-[20px] p-[5px] px-4 border-[1px] border-blue-main  hover:bg-red-500 hover:text-white hover:boder-red-500">View
                            All</a>
                    </div>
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
                    videos.forEach(otherVideo => {
                        if (otherVideo !== video) {
                            otherVideo.pause();
                        }
                    });
                });
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.0.2/glide.js"></script>
    <?php include "includes/foot.php" ?>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        //    Start 
        let glide1Initialized = false;
        let glide2Initialized = false;

        function initGlide(selector, perViewCount) {
            return new Glide(selector, {
                type: 'carousel',
                focusAt: 1,
                perView: perViewCount,
                autoplay: 3500,
                animationDuration: 700,
                gap: 10,
                breakpoints: {
                    1680: {
                        perView: perViewCount >= 4 ? 3 : 2
                    },
                    1024: {
                        perView: perViewCount >= 4 ? 2 : 2
                    },
                    820: {
                        perView: 1
                    },
                    640: {
                        perView: 1
                    }
                }
            });
        }

        // Initialize Glide for the first tab (Testimonials - 2 items)
        const glide1 = initGlide('.Testimonials', 2);
        glide1.mount();
        glide1Initialized = true;

        // Tab switch logic
        document.querySelectorAll('.tab-link').forEach(tab => {
            tab.addEventListener('click', function () {
                const tabId = this.getAttribute('data-tab');

                // Update active tab
                document.querySelectorAll('.tab-link').forEach(link => link.classList.remove('current'));
                this.classList.add('current');

                // Toggle tab content
                document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('current'));
                document.getElementById(tabId).classList.add('current');

                // Mount Glide2 when switching to tab-2 for the first time
                if (tabId === 'tab-2' && !glide2Initialized) {
                    const glide2 = initGlide('.Testimonials2', 4); // Show 4 slides
                    glide2.mount();
                    glide2Initialized = true;
                }
            });
        });
    </script>
    <script>
        var glide03 = new Glide('.glide-0333', {
            type: 'carousel',
            focusAt: 'center',
            perView: 3,
            autoplay: 3000,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1024: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
            },
        });

        glide03.mount();

        var glide022 = new Glide('.glide-0222', {
            type: 'carousel',
            focusAt: 'center',
            perView: 3,
            autoplay: 3000,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1024: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
            },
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
            slidesPerView: 4,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            breakpoints: {
                1024: {
                    slidesPerView: 4
                },
                768: {
                    slidesPerView: 2
                },
                480: {
                    slidesPerView: 1
                }
            }
        });
    </script>
    <script>
        $('.moreless-button').click(function () {
            const moreText = $(this).siblings('.moretext');
            moreText.slideToggle();

            if ($(this).text() == "Read less") {
                $(this).text("Read more...");
            } else {
                $(this).text("Read less");
            }
        });
    </script>
    <script>
        var Images = new Glide('.Images', {
            type: 'carousel',
            focusAt: 1,
            perView: 4,
            autoplay: 3500,
            animationDuration: 700,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1680: {
                    perView: 4
                },
                1024: {
                    perView: 3
                },
                820: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
            },
        });
        Images.mount();

        var Videos = new Glide('.videos', {
            type: 'carousel',
            focusAt: 1,
            perView: 4,
            autoplay: 3500,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1680: {
                    perView: 4
                },
                1024: {
                    perView: 3
                },
                820: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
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

                if (startnumber == item.dataset.number) {
                    clearInterval(stop)
                }
            }

            let stop = setInterval(function () {
                counterup()
            }, .002)

        })
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            new Swiper(".mySwiper", {
                slidesPerView: 4,
                spaceBetween: 20,
                loop: true,  // keep looping enabled
                speed: 700,
                autoplay: {
                    delay: 300000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1,
                    },
                    640: {
                        slidesPerView: 2,
                    },
                    950: {
                        slidesPerView: 2,
                    },
                    1150: {
                        slidesPerView: 3,
                    },
                    1280: {
                        slidesPerView: 3,
                    },
                    1380: {
                        slidesPerView: 4,
                    }
                }
            });
        });
    </script>




    <script>
        $(document).ready(function () {
            var imgPopup = $('.img-popup');
            var popupImage = $('.img-popup img');
            var closeBtn = $('.close-btn');

            // Open on image click
            $('.popup-img').on('click', function () {
                var img_src = $(this).attr('src');
                popupImage.attr('src', img_src);
                imgPopup.addClass('opened');
            });

            // Close popup
            imgPopup.on('click', function () {
                imgPopup.removeClass('opened');
                popupImage.attr('src', '');
            });

            closeBtn.on('click', function () {
                imgPopup.removeClass('opened');
                popupImage.attr('src', '');
            });

            popupImage.on('click', function (e) {
                e.stopPropagation();
            });

            // ESC key to close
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

                    this.textContent = para.classList.contains("expanded") ? "Read less" :
                        "Read more...";
                });
            });
        });
    </script>
    <script>
        window.addEventListener('load', () => {
            document.getElementById('formOverlay').classList.remove('hidden');
        });

        document.getElementById('dismissPopup').addEventListener('click', () => {
            document.getElementById('formOverlay').classList.add('hidden');
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".tab-link");
            const contents = document.querySelectorAll(".tab-content");

            tabs.forEach(tab => {
                tab.addEventListener("click", function () {
                    const tabId = this.getAttribute("data-tab");

                    // Remove 'current' from all tabs and contents
                    tabs.forEach(t => t.classList.remove("current"));
                    contents.forEach(c => c.classList.remove("current"));

                    // Add 'current' to the clicked tab and its content
                    this.classList.add("current");
                    document.getElementById(tabId).classList.add("current");

                    // Stop all videos if switching away from video tab
                    if (tabId !== "tab-2") {
                        const videos = document.querySelectorAll("#tab-2 video");
                        videos.forEach(video => {
                            video.pause();
                            video.currentTime = 0; // Optional: reset to beginning
                        });
                    }
                });
            });
        });
    </script>




</body>

</html>