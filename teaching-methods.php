<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $teaching_data['title'] ?? $teaching_data['data']['title'] ?? "";
    $meta_desc     = $teaching_data['meta_description'] ?? $teaching_data['data']['meta_description'] ?? "";
    $meta_keywords = $teaching_data['meta_keywords'] ?? $teaching_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php $page_data = $teaching_data; $hero_fallback_title = 'Teaching Methods'; include "includes/header.php"; ?>

    <div class="main relative  ">


        <div class=" mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <div class=" mt-0 relative">
                <div class="absolute top-[-100px] -z-50">

                </div>
                <h1
                    class="text-[32px] font-[700] text-blue-main  pt-7 pb-3  sm:hidden block  text-center hr-line relative hidden">
                    Teaching Methods
                </h1>

                <div class="p-3 pt-7 sm:pt-10 text-center sm:block hidden">
                    <!-- <h2 class=" text-[32px] font-[700] text-blue-main leading-8 ">Teaching Methods</h2> -->
                </div>
            </div>
            <div>
                <!-- <p class="sm:mt-5 text-gray-500 text-[16px]  sm:pb-8">"The way we teach at Allenhouse Schools is
                        designed to work with all kinds of learning styles and help every student reach their full
                        potential." We use a variety of methods to teach, such as joint learning, group projects, and
                        hands-on learning. </p> -->
                <?= $teaching_data['data']['sections'][1]['content_heading'] ?? "" ?>
            </div>
        </div>
    </div>
    <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 mx-3 mt-3 mb-10">
        <div class="bg-center mt-8">
            <div class="relative w-full  bg-white rounded glide-01 opne-hide-circle">
                <!-- Slides -->
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <!-- <li class="relative">
                                <img src="assets/images/Experential-Learning-2.png"
                                    alt="Experiential learning approach at Allenhouse Public School Group, promoting hands-on education."
                                    class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img src="assets/images/Holistic-Development-2.png"
                                    alt="Student development initiatives at Allenhouse Public School Group for personal and academic growth."
                                    class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img src="assets/images/Holistic-Development-3.png"
                                    alt="Comprehensive approach to holistic development at Allenhouse Public School Group."
                                    class="w-[100%]">
                            </li>
                            <li class="relative">
                                <img src="assets/images/Multi-dimensional-Approach.png" class="w-[100%]">
                            </li> -->
                        <?php foreach ($teaching_data['data']['sections'][1]['resolved_content']['items'] as $data) { ?>
                            <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- Controls -->
                <div class="absolute left-0 sm:flex block items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center justify-center relative left-[-66px] hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center justify-center relative right-[-66px] hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            </div>
            <div class="mt-4">
                <!-- <p class="text-gray-500 text-[16px] text-center">
                        Modern academic methods are used by our teachers to make learning fun and effective. They use
                        technology and interactive tools to make learning better. Because they are always learning new
                        things, our teachers are always up to date on the latest ways to teach. Small class sizes let
                        each student get the care they need and create a friendly space where they can learn and grow.
                        We stress critical thinking, creativity, and problem-solving skills to prepare kids for future
                        success in school and the workplace. Teachers can tailor their lessons to each student's needs
                        by giving tests and notes on a regular basis. This way, each student can progress at their own
                        pace."
                    </p> -->
                <?= $teaching_data['data']['sections'][1]['content'] ?? "" ?>

            </div>
        </div>
    </div>

    <div class="mt-8  relative">
        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">

            <div class="text-center mx-3">
                <!-- <h2 class="text-[28px] font-[700] leading-7  text-blue-main">Personalised<span class="sm:hidden">
                            <br></span> Learning Centre
                    </h2>
                    <p class="text-gray-500 text-[16px] mt-3">Allenhouse Schools' Personalised Learning Centre is
                        dedicated to providing customised learning opportunities that fit the particular requirements of
                        every student. Resources and tools in this centre help teachers to provide tailored education,
                        so allowing them to handle various learning environments. </p> -->
                <?= $teaching_data['data']['sections'][2]['content'] ?? "" ?>
            </div>
        </div>
        <div class="mt-5 ab-cr-bg sm:py-10">
            <div
                class="relative sm:flex 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
                <!-- <div class="mx-3 sm:w-[50%]">
                        <img src="assets/images/a01.jpg" alt="">
                    </div>
                    <div class="bg-blue-main sm:mt-0 mt-[-100px] sm:w-[50%] ">
                        <div class="2xl:pt-[120px] lg:pt-0 md:pt-1 pt-[120px] mx-3 pb-5">
                            <p class="text-white text-[16px]"> Students are provided with personalized learning plans
                                that address their strengths and areas that need improvement. This approach encourages
                                them to fully grasp the content and strive for academic achievement. The centre provides
                                specialized support for students with distinct learning needs, ensuring equitable
                                opportunities for success. The Personalized Learning Centre facilitates student
                                achievement of educational objectives and fosters a lifelong passion for learning
                                through individualised tutoring, small group sessions, and adaptive learning
                                technologies.</p>
                        </div>
                    </div> -->
                <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                    <?php if (!empty($teaching_data['data']['sections'][2]['columns'])): ?>
                        <?php foreach ($teaching_data['data']['sections'][2]['columns'] as $column): ?>
                            <div class="w-full">
                                <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                    <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                        <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                            alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>" class="w-[100%]">
                                    </div>
                                <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                    <div class="text-content sm:mt-6">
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

    <div class="mt-8  relative ">

        <div class=" text-center mx-3">
            <!-- <h2 class="text-[28px] font-[700] leading-7  text-blue-main text-center ">Facilities</h2>
            <p class="text-gray-500 text-[16px] mt-2">Allenhouse Schools boast state-of-the-art <br>facilities
                designed
                to support a comprehensive and engaging educational experience. <br> Our campus includes:</p> -->
            <?= $teaching_data['data']['sections'][3]['content_heading'] ?? "" ?>
        </div>
        <div class="mt-5 mx-3 sm:mt-10 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <div class="grid sm:grid-cols-4 grid-cols-1 gap-3 relative">
                <!-- <div class="flex">
                    <div class="sm:w-auto "></div>
                    <div class="  sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/wQ4nWPuRDPVQzYqMoGh8syV2quguJdyT25fUQwRP.png"
                            alt=" A well-equipped computer lab at Allenhouse Public School Group, fostering digital literacy among students."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2"><strong>Computer Lab:</strong> Equipped with
                            cutting-edge technology to promote digital literacy and IT skills.</p>
                    </div>
                </div>
                <div class="flex ">
                    <div class="sm:w-auto [80%] mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/x17pM1tiaCIzkjUpKP62ek9lfVIoXsZ3AtrKkKRl.png"
                            alt="A modern science lab at Allenhouse Public School Group, designed for hands-on learning and experiments."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2">The<strong>Science Laboratory:</strong> provides
                            hands-on learning opportunities in biology, chemistry, and physics.</p>
                    </div>
                    <div class="sm:w-auto "></div>
                </div>
                <div class="flex ">
                    <div class="sm:w-auto "></div>
                    <div class="  sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/uDO7pL24ybgdHVOFHEhqxEJHE8VHqDlvByzIceCq.png"
                            alt="A well-stocked library at Allenhouse Public School Group, fostering a love for reading and research."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2"><strong>Library:</strong> Provides a large
                            collection of books, academic journals, and digital tools for research and reading.</p>
                    </div>
                </div> -->
                <?php foreach ($teaching_data['data']['sections'][3]['resolved_content']['media'] as $data) { ?>

                    <div class="flex ">
                        <div class=" sm:mx-auto ">
                            <img <?= cmsAssetImageAttrs($data['media_file'] ?? '') ?>
                                alt="<?= strip_tags($data['content'])  ?? "" ?>"
                                class="w-[100%]">
                                 <?= $data['content'] ?>
                        </div>
                        <div class="sm:w-auto "></div>
                    </div>
                <?php } ?>


            </div>
        </div>

        <div class="mt-5 bg-blue-main sm:py-12 sm:pt-[65px]">
            <div
                class="grid sm:grid-cols-4 grid-cols-1 gap-3 relative mx-3  sm:top-0 top-[-80px]  2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
                <!-- <div class="flex ">
                    <div class="sm:w-auto "></div>
                    <div class="  sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/Ynbh4YhbDJbwA6rly2l4eZ9QxjHBa0s81TxLIkiA.png"
                            alt="A vibrant playground at Allenhouse Public School Group, offering students space for recreation and outdoor activities."
                            class="w-[100%]">
                        <p class="text-white text-[16px] mt-2">A <strong>Playground</strong>is a designated area
                            that is properly maintained, providing a safe and quiet environment for children and
                            their families to engage in outdoor play.</p>
                    </div>
                </div>
                <div class="flex ">
                    <div class="  sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/YWukPAAJT1X9s2Fb5EsBHRqeppNgBh2wvW3aGHet.png"
                            alt="A well-equipped coding lab at Allenhouse Public School Group, fostering programming skills."
                            class="w-[100%]">
                        <p class="text-white text-[16px] mt-2"><strong>Coding Lab: </strong>Dedicated to the
                            teaching of computational thinking and programming skills.</p>
                    </div>
                    <div class="sm:w-auto "></div>
                </div>
                <div class="flex ">
                    <div class="sm:w-auto "></div>
                    <div class="  sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/y8OhgkFdk0akeMELsZMQmIcW0RmPxO4bOxCKSLVG.png"
                            alt="A cutting-edge animation lab at Allenhouse Public School Group, providing hands-on experience in digital design."
                            class="w-[100%]">
                        <p class="text-white text-[16px] mt-2">The<strong>Animation Lab: </strong>provides tools and
                            software for learning animation and digital arts.</p>
                    </div>
                </div> -->
                <?php foreach ($teaching_data['data']['sections'][4]['resolved_content']['media'] as $data) { ?>

                    <div class="flex ">
                        <div class=" sm:mx-auto ">
                            <img <?= cmsAssetImageAttrs($data['media_file'] ?? '') ?>
                                alt="<?= strip_tags($data['content'])  ?? "" ?>"
                                class="w-[100%]">
                                 <?= $data['content'] ?>
                        </div>
                        <div class="sm:w-auto "></div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="mt-5 sm:mt-12 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto mx-3  px-3 ">
            <div class="grid sm:grid-cols-4 grid-cols-1 gap-3 relative  sm:top-0 top-[-80px] sm:mt-0 mt-[120px]">
                <!-- <div class="flex ">
                    <div class=" sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/5Wlgp65cxRPhYd4ic8OTcRKgbxSXzs3Q8KZoivhb.png"
                            alt="A creative arts and crafts session at Allenhouse Public School Group, encouraging student expression."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2"><strong>Arts/Crafts: </strong>Rooms designed for
                            creative undertakings and artistic expression.</p>
                    </div>
                    <div class="sm:w-auto "></div>
                </div>
                <div class="flex ">
                    <div class="sm:w-auto "></div>
                    <div class=" sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/Lcs3abRe0Q2f5vgNN0Q4h3lPrsPjctm8iT4tKO0X.png"
                            alt="A state-of-the-art audio-visual room at Allenhouse Public School Group, enhancing interactive learning experiences."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2"><strong>Audio Visual Rooms: </strong> Spaces for
                            multimedia learning and presentation.</p>
                    </div>
                </div>
                <div class="flex ">
                    <div class=" sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/bwRKBVPd1R4fpRdDEufcbTu9IErtK8Y0e1hpWgI0.png"
                            alt="Indoor and outdoor sports facilities at Allenhouse Public School Group, promoting physical fitness and teamwork."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2"><strong>Indoor and Outdoor Game Area: </strong>
                            spaces for different sports and recreational activities. </p>
                    </div>
                    <div class="sm:w-auto "></div>
                </div>
                <div class="flex sm:mt-0  mt-3">
                    <div class="sm:w-auto "></div>
                    <div class=" sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/WH1oEL9fdwoUHdM98ElcQPnWcKOD6JOHIJdEvsuf.png"
                            alt="A professional studio portrait of a student from Allenhouse Public School Group in formal attire."
                            class="w-[100%]">
                        <p class="text-gray-500 text-[16px] mt-2"><strong>Studio: </strong> A professional
                            environment for media production and creative initiatives.</p>
                    </div> -->
                    <?php foreach ($teaching_data['data']['sections'][5]['resolved_content']['media'] as $data) { ?>

                    <div class="flex ">
                        <div class=" sm:mx-auto ">
                            <img <?= cmsAssetImageAttrs($data['media_file'] ?? '') ?>
                                alt="<?= strip_tags($data['content'])  ?? "" ?>"
                                class="w-[100%]">
                                 <?= $data['content'] ?>
                        </div>
                        <div class="sm:w-auto "></div>
                    </div>
                <?php } ?>
                </div>
            </div>

        </div>

        <div class="mt-5 sm:mt-12 bg-blue-main sm:py-12 sm:pt-[65px] mb-10">
            <div
                class="grid sm:grid-cols-4 grid-cols-1 gap-3 relative mx-3  sm:top-0 top-[-80px]  2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
                <!-- <div class="flex">
                    <div class="sm:w-auto "></div>
                    <div class=" sm:mx-auto "> -->
                        <!-- <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/S3eWe658qYrr9bTCfYxa4nBOwrc1Ovbk1J56maq3.png"
                            alt="A dedicated personality development room at Allenhouse Public School Group, nurturing leadership and confidence."
                            class="w-[100%]">
                        <p class="text-white text-[16px] mt-2"><strong>Personality Development Rooms: </strong>
                            Spaces for activities that promote personal growth and soft skills.</p>
                    </div>
                </div>
                <div class="flex ">
                    <div class=" sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/SbH9YkZQnKfamBbW9rINKlfmwicSItLdDLoF8uUn.png"
                            alt=" A fully equipped infirmary at Allenhouse Public School Group, ensuring student health and well-being"
                            class="w-[100%]">
                        <p class="text-white text-[16px] mt-2"><strong>Infirmary:</strong> A well-equipped
                            medical facility to ensure student health and safety.</p>
                    </div>
                    <div class="sm:w-auto "></div>
                </div>
                <div class="flex ">
                    <div class="sm:w-auto "></div>
                    <div class="  sm:mx-auto ">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/MigIU29AwgrrXxgcu1EHUmJcKCuPFV6mPim0f1XK.png"
                            alt="A modern classroom at Allenhouse Public School Group, designed for an engaging and interactive learning environment."
                            class="w-[100%]">
                        <p class="text-white text-[16px] mt-2"><strong>Classrooms:</strong> Bright and airy,
                            designed to create an optimal learning environment.</p>
                    </div> -->
                     <?php foreach ($teaching_data['data']['sections'][6]['resolved_content']['media'] as $data) { ?>

                    <div class="flex ">
                        <div class=" sm:mx-auto ">
                            <img <?= cmsAssetImageAttrs($data['media_file'] ?? '') ?>
                                alt="<?= strip_tags($data['content'])  ?? "" ?>"
                                class="w-[100%]">
                                 <?= $data['content'] ?>
                        </div>
                        <div class="sm:w-auto "></div>
                    </div>
                <?php } ?>
                
                </div>
            </div>
        </div>

    </div>
    </div>
    <!-- <div class="mt-8">
        <div style="background-image: url(https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/LB84hw6S9HtVmNso1uxf3xPutjZ9C8QDcdWFkNLq.png);"
            class="mb-8 sm:py-20 py-10 sm:py-10">
            <div class="sm:grid grid-cols-5 ">
                <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                    <span class="w-[50%] inline-block "><img src="assets/images/icons/thump.png" alt="Years"
                            class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]" style="margin: 0 0 0 auto;"></span>
                    <div class="inline-block w-[50%]">
                        <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">27+</h2>
                        <h3 class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px] ">
                            Years</h3>
                    </div>
                </div>
                <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                    <span class="w-[50%] inline-block "><img src="assets/images/icons/campus.png" alt="Campus"
                            class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]" style="margin: 0 0 0 auto;"></span>
                    <div class="inline-block w-[50%]">
                        <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">25+</h2>
                        <h3 class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                            Campus</h3>
                    </div>
                </div>
                <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                    <span class="w-[50%] inline-block "><img src="assets/images/icons/students.png" alt="Students"
                            class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]" style="margin: 0 0 0 auto;"></span>
                    <div class="inline-block w-[50%]">
                        <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">30,000+</h2>
                        <h3 class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                            Students</h3>
                    </div>
                </div>
                <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                    <span class="w-[50%] inline-block "><img src="assets/images/icons/staff.png" alt="Staff"
                            class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]" style="margin: 0 0 0 auto;"></span>
                    <div class="inline-block w-[50%]">
                        <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] 
                        ">1850+</h2>
                        <h3 class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                            Staff</h3>
                    </div>
                </div>
                <div class="flex justify-center gap-4 items-center sm:pb-0 pb-10">
                    <span class="w-[50%] inline-block "><img src="assets/images/icons/allumi.png" alt="Alumni"
                            class="w-[50px] 2xl:w-[50px] lg:w-[45px] md:w-[40px]" style="margin: 0 0 0 auto;"></span>
                    <div class="inline-block w-[50%]">
                        <h2 class="text-white font-[700] text-[35px] 2xl:text-[30px] lg:text-[20px] md:text-[20px] ">
                            15000+</h2>
                        <h3 class="text-white font-[700]  text-[22px] 2xl:text-[20px] lg:text-[15px] md:text-[15px]">
                            Alumni</h3>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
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
        glide01.mount();
    </script>
</body>

</html>