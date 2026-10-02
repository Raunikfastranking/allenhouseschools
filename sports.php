<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $sports_data['title'] ?? $sports_data['data']['title'] ?? "";
    $meta_desc     = $sports_data['meta_description'] ?? $sports_data['data']['meta_description'] ?? "";
    $meta_keywords = $sports_data['meta_keywords'] ?? $sports_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative top-[91px] mb-[120px] mx-0 sm:mx-2">
        <div class="mt-8 mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <div class="mt-10 relative">

                <h1
                    class="text-[32px] font-[700] text-blue-main block sm:hidden  text-center mb-5 hr-line relative leading-9">
                    Sports
                    <span class="sm:hidden"> <br></span>
                </h1>
                <div class="sm:flex gap-10">
                    <!-- <div class="sm:w-[40%]">
                        <img src="assets/images/sports4.jpg" alt="" class="w-[105%]"
                            alt="Students engaging in sports activities at Allenhouse Public School Group, promoting fitness and teamwork.">
                    </div>
                    <div class="sm:w-[60%] sm:mt-0 mt-3">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main   sm:mb-1 hr-line relative leading-9">
                            Sports
                        </h2>
                        <h2 class="text-[20px] font-[700] hr-line relative leading-8  text-gray-600"> Nurturing
                            Champions of the Future
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            North West Sports Academy (NWSA) ardently believes in the holistic development of every
                            child and realises that sports are an integral part of a child's learning cycle. To make
                            this thought a reality, we launched the North West Sports Academy (NWSA) to provide an
                            international sporting experience to students. The academy is spread over 17 locations
                            across Lucknow, Kanpur, Ghaziabad, Bareilly, Jhansi and Saharanpur.
                        </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            The academy boasts world-class infrastructure and renowned coaches who have undergone formal
                            training in their respective fields. Moreover, the basic framework of the North West Sports
                            Academy has been developed in consultation with the players and coaches of National
                            &International repute bringing the best international practices to respective games. A
                            best-structured curriculum with assessment has been designed by the academy that aims to
                            provide a global learning experience. Our programs prepare our players for several sporting
                            platforms and competitions.
                        </p> 
                         </div>-->
                        <div class="md:grid grid-cols-2 gap-10  justify-between gap-6">
                        <?php if (!empty($sports_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($sports_data['data']['sections'][1]['columns'] as $column): ?>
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

            <div class="mt-5">
                <!-- <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                    Their overall development is taken care of by providing world-class infrastructure, thus
                    facilitating them to become champions in the games of their choice.
                </p>
                <div class="mt-5">
                    <h3 class="text-[20px] font-[700] text-gray-600">World Class Facilities</h3>
                    <h4 class="text-[16px] font-[500] mt-2 text-gray-500">NWSA offers a range of state-of-the-art
                        facilities, including:</h4>
                    <ul class="sm:ml-8 ml-3 text-gray-500 mt-2" style="list-style: disc;">
                        <li class="mb-2 text-[16px] sm:text-[16px]">Under Shade Swimming Pool</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Synthetic Basketball Court</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Independent Lawn Tennis Court</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Indoor Badminton Court</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Lush Green Football Ground</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">International standard main turf pitch</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Dedicated knocking zones</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Gymnasium with instructors for sport-specific body
                            development and muscles</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Dedicated arena for Skating</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Indoor facility for Basketball and Table Tennis</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Cashless Fee transactions</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Biometric attendance system</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Sports Skills & Fitness report card</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Professionally structured sports curriculum for all
                            the games</li>
                        <li class="mb-2 text-[16px] sm:text-[16px]">Sports excellence programs</li>
                    </ul>
                </div>
            </div>
            <div class="mt-5">

                <h3 class="text-[20px] font-[700] text-gray-600">High-Level Sporting Exposure</h3>
                <h4 class="text-[16px] font-[500] mt-2 text-gray-500">NWSA ensures high-level sporting exposure through
                    various initiatives, such as:</h4>
                <ul class="sm:ml-8 ml-3 text-gray-500 mt-2" style="list-style: disc;">
                    <li class="mb-2 text-[16px] sm:text-[16px]">Organising matches on weekends and holidays</li>
                    <li class="mb-2 text-[16px] sm:text-[16px]">In-house tournaments like the NWSA Champions Trophy</li>
                    <li class="mb-2 text-[16px] sm:text-[16px]">Participation in local and outstation tournaments</li>
                    <li class="mb-2 text-[16px] sm:text-[16px]">Summer and Winter Camps</li>
                </ul>
                <p class="text-gray-500 font-[1px] text-[16px] sm:text-[16px]">
                    By providing a comprehensive and structured sporting experience, NWSA aims to empower its students
                    with the skills, confidence and passion to excel in their chosen sports, ultimately contributing to
                    their holistic development.

                </p> -->
                <?= $sports_data['data']['sections'][2]['content'] ?? "" ?>

            </div>

        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>