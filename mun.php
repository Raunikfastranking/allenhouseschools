<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $mun_data['title'] ?? $mun_data['data']['title'] ?? "";
    $meta_desc     = $mun_data['meta_description'] ?? $mun_data['data']['meta_description'] ?? "";
    $meta_keywords = $mun_data['meta_keywords'] ?? $mun_data['data']['meta_keywords'] ?? "";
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
                <div class="absolute top-[-100px] -z-50 ">
                    <!-- <img src="assets/images/mun.jpg"
                       class="w-[100%] object-top" alt=""> -->
                </div>
                <h1
                    class="text-[32px] font-[700] block sm:hidden text-blue-main  text-center mb-5 hr-line relative leading-9">
                    Model
                    <span class="sm:hidden"> <br></span> United Nations (MUN)
                </h1>
                <div class="sm:flex block gap-10">
                    <!-- <div class="sm:w-[40%]">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/Jd2DvOMLnagJk3WBrj72q3ZrxNE32t1Xu1MJJuaY.png"
                            alt="Students at Allenhouse Public School Group participating in a Model United Nations (MUN) conference">
                    </div>
                    <div class="sm:w-[60%]">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main   sm:mb-1 hr-line relative leading-9">
                            Model
                            <span class="sm:hidden"></span> United Nations (MUN)
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-3">
                            Model United Nations (MUN) is a transformative experience that equips students with the
                            knowledge and skills necessary to navigate and influence the complex world of international
                            relations. Through research, public speaking, debating and writing, students develop
                            critical thinking, teamwork and leadership abilities. By participating in MUN, our students
                            not only become more informed global citizens but also acquire the competencies needed for
                            their future careers, making them well-prepared to tackle the challenges of the 21st
                            century.

                        </p>
                    </div> -->
                    <div class="md:grid grid-cols-2 gap-10 justify-between gap-6">
                        <?php if (!empty($mun_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($mun_data['data']['sections'][1]['columns'] as $column): ?>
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

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>