<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $academics_data['title'] ?? $academics_data['data']['title'] ?? "";
    $meta_desc     = $academics_data['meta_description'] ?? $academics_data['data']['meta_description'] ?? "";
    $meta_keywords = $academics_data['meta_keywords'] ?? $academics_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php $page_data = $academics_data; $hero_fallback_title = 'Academics'; include "includes/header.php"; ?>

    <div class="main relative ">

        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 mx-3 sm:pb-9 pb-5">
                <div class="p-3 pt-7 sm:pt-10 text-center">
                    <!-- <h1 class=" text-[32px] font-[700] text-blue-main leading-8">Academics Overview</h1> -->

                </div>
                <div class="text-left sm:text-center sm:mx-3">
                    <!-- <p class="text-gray-500 text-[16px]">Academic Programmes Offered:</p>
                    <h2 class="font-[700] text-blue-main text-[16px] leading-5">Pre-Primary, Primary, <span
                            class="sm:hidden"> <br></span> Secondary and
                        Senior Secondary <span class="sm:hidden"> <br></span> Education</h2>
                    <p class="mt-3 text-gray-500 text-[16px]">Allenhouse Schools offers a comprehensive academic pathway, beginning with the Pre-Primary program and extending to the Senior Secondary School.
                    </p> -->

                </div>
                <?= $academics_data['data']['sections'][1]['content_heading'] ?? "" ?>
        </div>
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 mx-3 mt-3  mb-10">
            <div class="bg-center mt-5">
                <div class="relative w-full bg-white rounded glide-01 opne-hide-circle">
                    <!-- Slides -->
                    <div class="overflow-hidden" data-glide-el="track">
                        <ul
                            class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                            <!-- <li class="relative">
                                <img src="assets/images/Holistic-Development.png" alt="Holistic development programs at Allenhouse Public School Group for well-rounded growth." class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img src="assets/images/Innovative-Curriculum.png" alt="Innovative curriculum at Allenhouse Public School Group, designed for experiential learning." class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img alt="Supportive learning approach at Allenhouse Public School Group, fostering student growth." src="assets/images/Supportive-Learning.png" class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img src="assets/images/Innovative-Curriculum.png" alt="Innovative curriculum at Allenhouse Public School Group, designed for experiential learning." class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img src="assets/images/Multi-dimensional-Approach.png" alt="A group of students working together at Allenhouse Public School Group." class="w-[100%]">
                            </li> -->
                            <?php foreach ($academics_data['data']['sections'][1]['resolved_content']['items'] as $data) { ?>
                                <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Controls -->
                    <div class="absolute left-0  sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                        data-glide-el="controls">
                        <button
                            class="inline-flex items-center relative sm:left-[-66px]  justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button
                            class="inline-flex items-center relative sm:right-[-66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>

                </div>
                <div class="mt-4">
                    <p class="text-gray-500 text-[16px]">
                        <!-- The Pre-Primary program emphasises more on childhood development, fostering engagement and essential skills through interactive and play-based learning.
                    </p>
                    <p class="text-gray-500 text-[16px] mt-1">Our educational program for the primary years promotes academic excellence and holistic development.  </p>
                    <p class="text-gray-500 text-[16px] mt-1">The Secondary programme aims to enhance subject knowledge, critical reasoning, and practical application, preparing students for higher education and equipping them with essential life skills.   </p>
                    <p class="text-gray-500 text-[16px] mt-1">The Senior Secondary School provides specialized streams in Science, Commerce, and Humanities, facilitated by experienced faculty and advanced resources ensuring students are well-prepared for college and future success.  </p>
                    <p class="text-gray-500 text-[16px] mt-1">The training phases at Allenhouse are designed to enhance intellectual, emotional, and social skills, providing students with the necessary abilities and knowledge to succeed in a rapidly evolving environment.</p> -->
                        <?= $academics_data['data']['sections'][1]['content'] ?? "" ?>
                </div>
            </div>

            <div class="bg-center mt-8 relative">

                <div class="text-center">
                    <!-- <h2 class="text-[28px] font-[700] leading-7  text-blue-main">Highlights of <span
                            class="sm:hidden"> <br></span>Curriculum
                    </h2> -->
                    <!-- <p class="text-gray-500 text-[16px] mt-3">At Allenhouse Schools, we impart a mix of traditional
                        academic values and modern educational practices. We follow a thoughtfully designed curriculum
                        that combines theoretical knowledge with real-life application.</p> -->
                    <?= $academics_data['data']['sections'][2]['content_heading'] ?? "" ?>
                </div>
                <div class="relative w-full  bg-white rounded  glide-02 mt-5 opne-hide-circle">
                    <!-- Slides -->
                    <div class="overflow-hidden" data-glide-el="track">
                        <ul
                            class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                            <!-- <li class="mb-4">
                                <div class="text-center">
                                    <img src="assets/images/a1.jpg" width="100%" alt="A classroom interaction at Allenhouse Public School Group, encouraging active participation." class="mb-2 mx-auto">
                                </div>
                            </li>
                            <li class="mb-4">
                                <div class="text-center">
                                    <img src="assets/images/aa2.jpg" width="100%" alt="A student-led presentation or competition at Allenhouse Public School Group." class="mb-2 mx-auto">
                                </div>
                            </li>
                            <li class="mb-4">
                                <div class="text-center">
                                    <img src="assets/images/a3.jpg" width="100%" alt="A special event or performance by students at Allenhouse Public School Group." class="mb-2 mx-auto">
                                </div>
                            </li>
                            <li class="mb-4">
                                <div class="text-center">
                                    <img src="assets/images/aa4.jpg" width="100%" alt="A candid moment from student life at Allenhouse Public School Group." class="mb-2 mx-auto">
                                </div>
                            </li>
                            <li class="mb-4">
                                <div class="text-center">
                                    <img src="assets/images/a5.jpg" width="100%" alt="A creative project displayed by students at Allenhouse Public School Group." class="mb-2 mx-auto">
                                </div>
                            </li> -->
                            <?php foreach ($academics_data['data']['sections'][2]['resolved_content']['items'] as $data) { ?>
                                <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Controls -->
                    <div class="absolute left-0  sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                        data-glide-el="controls">
                        <button
                            class="inline-flex items-center justify-center relative sm:left-[-66px] hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button
                            class="inline-flex items-center justify-center relative sm:right-[-66px] hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>
                </div>
                <style>
                    ::marker {
                        color: rgb(156 163 175);
                        font-size: 18px;
                    }
                </style>
                <div class="mt-3 sm:mt-1">
                    <ul class="pl-4" style="list-style: number;">
                        <!-- <li>
                            <p class="text-gray-500 text-[16px] mt-3">Our programme places a strong emphasis on STEM
                                (science, technology, engineering and mathematics) carefully balanced with humanities
                                and the arts for the overall development of a child.</p>
                        </li>
                        <li>
                            <p class="text-gray-500 text-[16px] mt-3">We have multiple extracurricular activities, such
                                as the Robotics Club, Superhouse Sports Academy and Animation Academy to develop
                                technological prowess in our students and essential life skills. This infuses
                                experiential learning in kids with the help of projects, lab work, field trips, and
                                museum trips making education more interactive and fun.</p>
                        </li>
                        <li>
                            <p class="text-gray-500 text-[16px] mt-3">We place significant emphasis on digital literacy
                                and financial education, preparing our students for the technological and economic
                                demands of the future.</p>
                        </li>
                    </ul>
                    <p class="text-gray-500 text-[16px] mt-3"> Our commitment to providing the best education ensures
                        that every student is enriched with the knowledge, skills, and values needed to excel
                        academically and personally.</p> -->
                        <?= $academics_data['data']['sections'][2]['content'] ?? "" ?>
                </div>
            </div>
        </div>

        <!-- TEACHING Methods -->
        <div class="mt-8 sm:mt-10">

            <div
                class="text-center mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
                <!-- <h2 class="text-[28px] font-[700] leading-7  text-blue-main">Teaching and <span class="sm:hidden">
                        <br></span>Learning</h2>
                <p class="text-gray-500 text-[16px] mt-3">Our experts at Allenhouse Schools guarantee that every student
                    may reach their best by using a range of teaching strategies specifically adapted to different
                    learning environments. Small sizes classes are our main focus since they help to provide a conducive
                    learning environment and individual attention. Modern technologies include smart boards and
                    sophisticated tools that abound in our classrooms to enhance cognitive learning.</p> -->
                <?= $academics_data['data']['sections'][3]['content'] ?? "" ?>
            </div>
            <div class="mt-5 relative ab-cr-bg sm:py-10">
                <div
                    class="relative  2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 md:flex gap-4">
                    <!-- <div class="mx-3 md:w-[50%]">
                        <img src="assets/images/a01.jpg"
                            alt="A structured learning session at Allenhouse Public School Group.">
                    </div>
                    <div class="bg-blue-main sm:mt-0 mt-[-100px]  md:w-[50%]">
                        <div class="2xl:pt-[120px] lg:pt-1 md:pt-1 pt-[120px] mx-3 pb-5">
                            <p class="text-white text-[16px]">The accentuation is on creating a dynamic and interesting
                                environment where kids may explore, acquire clear instructions on subject areas, and
                                develop a long-lasting passion for learning.
                                We try to adopt the most recent teaching strategies and apply benchmark assessments to
                                track development and direct pupils toward the resolution of all their issues.
                                Furthermore, we support peer learning and group projects to help students acquire
                                fundamental social and cooperative skills. Allenhouse Schools ensure a complete
                                educational experience by including creative teaching methodologies in a consistent and
                                growing environment.</p>
                        </div> -->
                    <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                        <?php if (!empty($academics_data['data']['sections'][3]['columns'])): ?>
                            <?php foreach ($academics_data['data']['sections'][3]['columns'] as $column): ?>
                                <div class="w-full">
                                    <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                        <div data-aos="zoom-in-right" data-aos-duration="1000"
                                            class="aos-init aos-animate mb-6 mt-6">
                                            <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                                alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>"
                                                class="w-[100%] rounded-xl">
                                        </div>
                                    <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                        <div class="text-content mt-6">
                                            <?= $column['content']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END -->

    <div class="sm:mt-10 mt-8 relative">

        <div class="text-center mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <h2 class="text-[28px] font-[700] leading-7  text-blue-main">
                <!-- Online Library -->
            </h2>
            <!-- <p class="text-gray-500 text-[16px] mt-3">We, at Allenhouse Schools, provide an abundance of academic
                resources through our online platforms. Our digital course catalogue offers detailed descriptions of
                our programmes, course structures and learning outcomes. Students and parents can explore the
                educational plan, including exclusive subjects and elective options available at every academic
                level. Moreover, our online library is a huge storehouse of educational materials, including digital
                books, academic journals, research papers and multimedia resources.</p> -->
            <?= $academics_data['data']['sections'][4]['content'] ?? "" ?>
        </div>
        <div class="mt-5 ab-cr-bg sm:py-10">
            <div
                class="relative 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 sm:flex gap-5 sm:flex-row-reverse">
                <!--
                <div class="bg-blue-main sm:mt-0 mt-[-100px] sm:w-[50%]">
                    <div class="2xl:pt-[120px] lg:pt-1 md:pt-1 pt-[120px] mx-3 pb-5">
                        <p class="text-white text-[16px]">This digital library supports our dedication to lifelong
                            learning and research, therefore arming students with access to data wherever, and
                            whenever they so need it. Interactive learning portals and instructional tools support
                            classroom instruction, therefore offering a combination of conventional and digital
                            education. Our resources are updated to reflect the newest instructional tools and
                            technological advances to ensure students have the tools they need to succeed. Using
                            these extensive materials helps us to foster a free learning culture and keep
                            intellectual curiosity ablaze.  </p>
                    </div> 
                    <div class="mx-3 sm:w-[50%]">
                    <img src="assets/images/online-labrary.jpg"
                        alt="The digital learning resources and online library at Allenhouse Public School Group.">
                </div>  -->
                <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                    <?php if (!empty($academics_data['data']['sections'][4]['columns'])): ?>
                        <?php foreach ($academics_data['data']['sections'][4]['columns'] as $column): ?>
                            <div class="w-full">
                                <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                    <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                        <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                            alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>"
                                            class="w-[100%] rounded-xl">
                                    </div>
                                <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                    <div class="text-content mt-6">
                                        <?= $column['content']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 ">

        <div class="mt-8 sm:mt-10 relative sm:mx-0 mx-3">

            <div class="text-center">
                <!-- <h2 class="text-[28px] font-[700] leading-7  text-blue-main">Brilliance <span class="sm:hidden">
                        <br></span> Curriculum
                    Model</h2> -->
                <!-- <p class="text-gray-500 text-[16px] mt-2">Cultivating Brilliance Through <span class="sm:hidden">
                        <br></span> Play, Discovery and
                    Joy</p> -->
                <?= $academics_data['data']['sections'][5]['content_heading'] ?? "" ?>
            </div>
            <div class="relative w-full  bg-white rounded glide-03 mt-4 opne-hide-circle">
                <!-- Slides -->
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="relative w-full p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <!-- <li class="relative">
                            <img src="assets/images/img8.jpg"
                                alt="A hands-on science experiment conducted at Allenhouse Public School Group."
                                class="w-[100%]">
                        </li>
                        <li class="relative">
                            <img alt="A student demonstrating skills in a classroom setting at Allenhouse Public School Group."
                                src="assets/images/img11.jpg" class="w-[100%]">
                        </li>
                        <li class="relative">
                            <img alt="A group discussion or teamwork session at Allenhouse Public School Group."
                                src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/fe2aGPJexrDrqBV5SKq0fVtTaKmQRPOJZbQvgBse.png"
                                class="w-[100%]">
                        </li>
                        <li class="relative">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/hO2Zq7GhGThnsWTJSdttF6A0WzGP5SN5YZEVDApg.png"
                                alt="A well-equipped library space at Allenhouse Public School Group." class="w-[100%]">
                        </li> -->
                        <?php foreach ($academics_data['data']['sections'][5]['resolved_content']['items'] as $data) { ?>
                            <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- Controls -->
                <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center  relative sm:left-[-66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center justify-center relative sm:right-[-66px] hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            </div>
            <div class="mt-5">
                <!-- <p class="text-gray-700">
                    The Brilliance Model is carefully crafted to nurture young minds during their crucial
                    developmental stages.
                    By embracing play, discovery, and joy, this program fosters a love of learning and empowers
                    children.
                    It emphasizes ten essential dimensions designed to ignite a lifelong passion for knowledge.
                </p>  -->


                <div id="contentContainer" class="mt-4 space-y-4 text-gray-700">
                    <?php
                    $fullContent = $academics_data['data']['sections'][5]['content'] ?? "";
                    // Strip HTML tags to count words properly
                    $plainText = strip_tags($fullContent);
                    $words = explode(' ', $plainText);
                    $shortText = implode(' ', array_slice($words, 0, 42)); // First 50 words
                    ?>

                    <div id="shortContent">
                        <?= $shortText ?>...
                    </div>

                    <div id="fullContent" class="hidden">
                        <?= $fullContent ?>
                    </div>
                </div>

                <!-- Button -->
                <button id="readMoreBtn" onclick="toggleReadMore()"
                    class="mt-4 inline-block text-blue-main hover:underline font-medium text-sm focus:outline-none">
                    Read More
                </button>




            </div>
        </div>
        <div class="bg-center mt-8 mb-5 relative sm:mx-0 mx-3">

            <div class="text-center">
                <!-- <h2 class="text-[28px] font-[700] leading-7  text-blue-main">Achiever <span class="sm:hidden">
                        <br></span>Curriculum Model
                </h2>
                <p class="text-gray-500 text-[16px] mt-3">The Achiever curriculum model emphasizes eight critical
                    dimensions that are designed to improve student performance and equip them with the necessary
                    skills for lifelong learning and success.</p> -->
                <?= $academics_data['data']['sections'][6]['content_heading'] ?? "" ?>
            </div>
            <div class="relative w-full  bg-white rounded glide-04 mt-4 opne-hide-circle">
                <!-- Slides -->
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="relative w-full p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <!-- <li class="relative">
                            <img src="assets/images/aa6.jpg"
                                alt="Interactive digital learning resources at Allenhouse Public School Group."
                                class="w-[100%]">
                        </li>
                        <li class="relative">
                            <img src="assets/images/a7.jpg"
                                alt="A creative project display by students at Allenhouse Public School Group."
                                class="w-[100%]">
                        </li>
                        <li class="relative">
                            <img src="assets/images/a8.jpg"
                                alt="A student presentation showcasing innovative ideas at Allenhouse Public School Group."
                                class="w-[100%]">
                        </li>
                        <li class="relative">
                            <img src="assets/images/aa2.jpg"
                                alt="A student-led presentation or competition at Allenhouse Public School Group."
                                class="w-[100%]">
                        </li> -->
                        <?php foreach ($academics_data['data']['sections'][6]['resolved_content']['items'] as $data) { ?>
                            <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- Controls -->
                <div class="absolute left-0 flex items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center  relative sm:left-[-66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center justify-center relative sm:right-[-66px] hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            </div>
            <div class="mt-4 ">
                <div id="contentContainer2" class="mt-4 space-y-4 text-gray-700">
                    <?php
                    $fullContent2 = $academics_data['data']['sections'][6]['content'] ?? "";
                    $plainText2 = strip_tags($fullContent2);
                    $words2 = explode(' ', $plainText2);
                    $shortText2 = implode(' ', array_slice($words2, 0, 13)); // First 42 words
                    ?>

                    <div id="shortContent2">
                        <?= $shortText2 ?>...
                    </div>

                    <div id="fullContent2" class="hidden">
                        <?= $fullContent2 ?>
                    </div>
                </div>

                <!-- Button -->
                <button id="readMoreBtn2" onclick="toggleReadMore2()"
                    class="mt-4 inline-block text-blue-main hover:underline font-medium text-sm focus:outline-none">
                    Read More
                </button>
            </div>
        </div>
    </div>
    </div>
    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
    <script>
        var glide01 = new Glide('.glide-01', {
            type: 'carousel',
            focusAt: 'center',
            perView: 3,
            autoplay: 3500,
            animationDuration: 700,
            gap: 2,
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
        glide01.mount();

        var glide02 = new Glide('.glide-02', {
            type: 'carousel',
            focusAt: 'center',
            perView: 3.5,
            autoplay: 3500,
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
        glide02.mount();

        var glide03 = new Glide('.glide-03', {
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
                1024: {
                    perView: 4
                },
                640: {
                    perView: 1
                }
            },
        });
        glide03.mount();

        var glide04 = new Glide('.glide-04', {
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
                1024: {
                    perView: 4
                },
                640: {
                    perView: 1
                }
            },
        });
        glide04.mount();
    </script>
    <script>
        function toggleReadMore() {
            const shortContent = document.getElementById("shortContent");
            const fullContent = document.getElementById("fullContent");
            const btn = document.getElementById("readMoreBtn");

            if (fullContent.classList.contains("hidden")) {
                shortContent.classList.add("hidden");
                fullContent.classList.remove("hidden");
                btn.textContent = "Read Less";
            } else {
                shortContent.classList.remove("hidden");
                fullContent.classList.add("hidden");
                btn.textContent = "Read More";
            }
        }
        function toggleReadMore2() {
            const shortContent2 = document.getElementById("shortContent2");
            const fullContent2 = document.getElementById("fullContent2");
            const btn2 = document.getElementById("readMoreBtn2");

            if (fullContent2.classList.contains("hidden")) {
                shortContent2.classList.add("hidden");
                fullContent2.classList.remove("hidden");
                btn2.textContent = "Read Less";
            } else {
                shortContent2.classList.remove("hidden");
                fullContent2.classList.add("hidden");
                btn2.textContent = "Read More";
            }
        }
    </script>
    <script>
        function toggleSection(contentId, btnId) {
            const content = document.getElementById(contentId);
            const button = document.getElementById(btnId);

            content.classList.toggle("hidden");
            if (content.classList.contains("hidden")) {
                button.innerText = "Read More";
            } else {
                button.innerText = "Read Less";
            }
        }
    </script>
</body>

</html>