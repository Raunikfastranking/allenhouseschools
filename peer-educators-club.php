<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $peereducators_data['title'] ?? $peereducators_data['data']['title'] ?? "";
    $meta_desc     = $peereducators_data['meta_description'] ?? $peereducators_data['data']['meta_description'] ?? "";
    $meta_keywords = $peereducators_data['meta_keywords'] ?? $peereducators_data['data']['meta_keywords'] ?? "";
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
                    class="text-[32px] sm:hidden block font-[700] text-blue-main  text-center mb-5 hr-line relative leading-9">
                    The Peer <span class="sm:hidden"> <br></span>Educators Club
                </h1>
                <div class="sm:flex gap-9">
                    <!-- <div class="sm:w-[40%]">
                        <img src="assets/images/b4.jpg" alt="" class="w-[100%]"
                            alt="A collaborative student project at Allenhouse Public School Group.">
                    </div>
                    <div class="sm:w-[60%]">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main   sm:mb-1 hr-line relative leading-9">
                            The Peer
                            <span class="sm:hidden"></span> Educators Club
                        </h2>
                        <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-3">
                            Allenhouse Public School is dedicated to fostering a supportive, inclusive, and empowering
                            environment where students can share knowledge, develop leadership skills, and contribute
                            positively to the school community. Our mission is to Educate, Enrich, and Empower a network
                            of well-informed individuals who can act as resources and role models for their peers. </p>
                        <div class="mt-5">
                            <div>
                                <h3 class="text-gray-600 text-[18px]">Goals-</h3>
                                <ul class="mt-3 sm:ml-8 ml-4" style="list-style:disc">
                                    <li class="text-gray-500 text-[16px] mb-2"> Facilitate Peer Learning </li>
                                    <li class="text-gray-500 text-[16px] mb-2"> Develop Leadership Competencies</li>
                                    <li class="text-gray-500 text-[16px] mb-2"> Increase Awareness </li>
                                    <li class="text-gray-500 text-[16px] mb-2"> Strengthen Community Ties</li>
                                </ul>
                            </div>
                        </div> -->
                        <div class="md:grid grid-cols-2 gap-10 justify-between gap-6">
                        <?php if (!empty($peereducators_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($peereducators_data['data']['sections'][1]['columns'] as $column): ?>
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
    </div>

    <?php include "includes/footer.php" ?>

    <?php include "includes/foot.php" ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.0.2/glide.js"></script>
    <script>
        var glide01 = new Glide('.glide-01', {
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
        glide01.mount();

    </script>
</body>

</html>