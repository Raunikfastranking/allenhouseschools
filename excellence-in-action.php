<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $excellenceaction_data['title'] ?? $excellenceaction_data['data']['title'] ?? "";
    $meta_desc     = $excellenceaction_data['meta_description'] ?? $excellenceaction_data['data']['meta_description'] ?? "";
    $meta_keywords = $excellenceaction_data['meta_keywords'] ?? $excellenceaction_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative top-[91px] mb-[120px] mx-0 sm:mx-2 mx-3">
        <div class="mt-8 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto  sm:px-5 px-3">
            <div class="mt-10 relative">

                <h1
                    class="text-[32px] font-[700] sm:hidden block text-blue-main  text-center mb-5 hr-line relative leading-9">
                    Excellence In
                    <span class="sm:hidden"> <br></span> Action
                </h1>
                <div class="sm:flex gap-7">
                    <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                        <?php if (!empty($excellenceaction_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($excellenceaction_data['data']['sections'][1]['columns'] as $column): ?>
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
                    <strong> Academic Excellence</strong>: Physical activity is linked to improved academic performance.
                    Sports enhance concentration, memory, and cognitive function, supporting students' academic success.
                </p>
                <div class="mt-4">
                    <h2 class="text-[20px] font-[700] hr-line relative leading-7">Our Sports Facilities and Programmes
                    </h2>
                    <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">Allenhouse Schools offer modern
                        sports facilities and a variety of programmes. From football and basketball to cricket and
                        athletics, our campuses provide the perfect environment for students to explore their sporting
                        interests and talents.
                    </p>

                    <div>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">Each campus has modern
                            sports facilities and trained coaches who help students hone their skills and achieve
                            excellence in their chosen sports.
                        </p>
                        <h3 class="text-[19px] text-gray-500 my-3">Celebrating Achievements</h3>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            At Allenhouse, we celebrate our students' achievements on and off the field. Our sports
                            programmes have produced numerous champions at various levels of competition. We believe in
                            every student's potential for greatness and help them realise their dreams through our
                            commitment to excellence in sports.

                        </p> -->
                         <?= $excellenceaction_data['data']['sections'][2]['content'] ?? "" ?>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
</body>

</html>