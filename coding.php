<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $coding_data['title'] ?? $coding_data['data']['title'] ?? "";
    $meta_desc     = $coding_data['meta_description'] ?? $coding_data['data']['meta_description'] ?? "";
    $meta_keywords = $coding_data['meta_keywords'] ?? $coding_data['data']['meta_keywords'] ?? "";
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
                <div class="absolute top-[-100px] -z-50">


                </div>
                <h1
                    class="text-[32px] sm:hidden block font-[700] text-blue-main  text-center mb-5 sm:mb-8 hr-line relative leading-9">
                    Coding Academy
                </h1>
                <div class="md:flex gap-9">
                    <!-- <div class="md:w-[40%]">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/JuY0UZh3yqD5em2c6smI2u4d7eAGW2paUyDlgSHz.png"
                            alt="" class="w-[100%]" alt="Robotics">
                    </div>
                    <div class="md:w-[60%]">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main   sm:mb-1 hr-line relative leading-9">
                            Coding
                            <span class="sm:hidden"></span> Academy
                        </h2>
                        <h2 class="text-[22px] font-[700] sm:mt-0 mt-2 hr-line relative leading-9">
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            Coding is the set of instructions we create to communicate with computers. Through coding,
                            we're able to make computers perform tasks. Computer coding empowers kids to not only
                            consume digital media and technology but also to create it. Instead of simply playing a
                            video game or using an app, they can make their own video game or even their website.
                        </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            Superhouse Education Foundation runs a Coding Academy in more than 15 schools. The academy
                            focuses on inducing problem-solving and analysis skills, such as finding errors, thinking
                            logically, and developing teamwork and interpersonal skills. </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">Here at <strong> ALLEN
                                CODING ACADEMY</strong>, students learn the basics of all software and familiarise
                            themselves with all trends of coding in the market. Knowledge and skills in coding can open
                            doors to a wide range of career opportunities. “Creativity is the goal. Coding is just to
                            allow that. Creativity is in the front seat; technology is in the backseat. It is sort of
                            the blend with both of these that you can do such powerful things now.”</p>
                    </div> -->
                    <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                        <?php if (!empty($coding_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($coding_data['data']['sections'][1]['columns'] as $column): ?>
                                <div class="w-full">
                                    <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                        <div data-aos="zoom-in-right" data-aos-duration="1000"
                                            class="aos-init aos-animate mb-6 mt-6">
                                            <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                                alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>"
                                                class="w-[80%] rounded-xl">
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
                    While selecting the coding we should keep some points in mind about how coding can help in future -
                </p>

                <ul class="mt-3 ml-8" style="list-style: disc;">
                    <li class="text-gray-500 text-[16px] mb-2">
                        Coding can help you understand technology
                    </li>
                    <li class="text-gray-500 text-[16px] mb-2">
                        It can enhance problem-solving skills
                    </li>
                    <li class="text-gray-500 text-[16px] mb-2">
                        Coding can complement creativity
                    </li>
                    <li class="text-gray-500 text-[16px] mb-2">
                        Coding can be applied to data visualisation
                    </li>
                    <li class="text-gray-500 text-[16px] mb-2">
                        Coding can improve career prospects
                    </li> -->
                    <?= $coding_data['data']['sections'][2]['content'] ?? "" ?>
                </ul>




            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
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