<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $excellencespotlight_data['title'] ?? $excellencespotlight_data['data']['title'] ?? "";
    $meta_desc     = $excellencespotlight_data['meta_description'] ?? $excellencespotlight_data['data']['meta_description'] ?? "";
    $meta_keywords = $excellencespotlight_data['meta_keywords'] ?? $excellencespotlight_data['data']['meta_keywords'] ?? "";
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
                    Excellence in
                    <span class="sm:hidden"> <br></span> the Spotlight
                </h1>
                <div class="sm:flex gap-5">
                    <!-- <div class="sm:w-[40%]">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/Du96XDXzB5nwFJTFm0Sll3t6K7YI78qauQbyaaLV.webp"
                            alt="" class="w-[100%]" alt="">
                    </div>
                    <div class="sm:w-[60%]">
                        <h2
                            class="text-[32px] font-[700] hidden sm:block text-blue-main  mb-3 hr-line relative leading-9">
                            Excellence in the Spotlight
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            At Allenhouse, the pursuit of excellence is not confined to the classroom. We believe that
                            true excellence encompasses academic, personal, and professional growth,
                            nurtured through a diverse range of activities. This holistic approach ensures that our
                            students excel in all aspects of their development.
                        </p>
                        <div class="mt-3">
                            <h2 class="text-[20px] font-[700] hr-line relative leading-7">Performing Arts: A Showcase of
                                Talent and Dedication:</h2>
                            <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                                Our students' participation in performing arts, such as dance and music, is a testament
                                to their dedication and passion. These activities are not merely extracurricular; they
                                are integral to our ethos of excellence. Through the performing arts, students learn the
                                importance of discipline, creativity, and self-expression, all of which are essential
                                components of personal and professional success.
                            </p>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-[20px] font-[700] hr-line relative leading-7">Dance: The Rhythm of
                                Excellence
                            </h2>
                            <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                                Dance at Allenhouse is more than just movement; it is an art form that encourages
                                students to explore their physical capabilities, express their emotions, and tell
                                stories through rhythm and grace. Our dance programmes cater to various styles, from
                                classical to contemporary,
                            </p>
                        </div>
                    </div> -->
                    <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                        <?php if (!empty($excellencespotlight_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($excellencespotlight_data['data']['sections'][1]['columns'] as $column): ?>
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
                <!-- <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                    allowing students to find their unique expression. Participation in dance helps students develop
                    physical stamina, mental agility, and a profound sense of artistic achievement.
                </p>
                <div>
                    <h2 class="text-[20px] font-[700] hr-line relative leading-9">Music: Harmony and Precision</h2>
                    <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                        Music education at Allenhouse fosters a deep appreciation for the art and science of sound.
                        Whether learning an instrument, singing in the choir, or composing original pieces, our students
                        engage with music on multiple levels. This engagement cultivates patience, precision, and a deep
                        understanding of cultural heritage and innovation. Music performances are a regular feature at
                        school events, showcasing our students' talents and the high standards they achieve.
                    </p>
                    <div class="mt-3">
                        <h2 class="text-[20px] font-[700] hr-line relative leading-7">Integrating Excellence into Daily
                            Life :</h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                            Our commitment to excellence in the performing arts is reflected in the opportunities we
                            provide for students to showcase their talents. Regular performances, competitions, and
                            workshops with industry professionals ensure that students receive both recognition and
                            constructive feedback. This constant striving for improvement aligns with our broader
                            educational goals, encouraging students to pursue excellence in every endeavour.
                        </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                            At Allenhouse, excellence in performing arts is not an end in itself but a journey. It is a
                            journey that teaches resilience, inspires creativity, and instils a lifelong love for the
                            arts. By supporting our students in these pursuits, we help them build a foundation for
                            success in all areas of life.

                        </p> -->
                         <?= $excellencespotlight_data['data']['sections'][2]['content'] ?? "" ?>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
</body>

</html>