<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $debateclub_data['title'] ?? $debateclub_data['data']['title'] ?? "";
    $meta_desc     = $debateclub_data['meta_description'] ?? $debateclub_data['data']['meta_description'] ?? "";
    $meta_keywords = $debateclub_data['meta_keywords'] ?? $debateclub_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php include "includes/header.php" ?>
    <div class="main relative top-[91px] mb-[120px]  ">
        <div class="mt-8 mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <div class="mt-10 relative">

                <h1
                    class="text-[32px] font-[700] text-blue-main  sm:hidden block uppercase text-center mb-5 hr-line relative leading-9">
                    Debate Club
                </h1>
                <div class="sm:flex gap-10">
                    <!-- <div class="sm:w-[40%]">
                        <img src="assets/images/debate.jpg" width="100%"
                            alt="Students actively participating in a debate competition at Allenhouse Public School Group.">
                    </div>
                    <div class="sm:w-[60%]">
                        <h2
                            class="text-[32px] font-[700] text-blue-main  sm:block hidden  mb-2 hr-line relative leading-9">
                            Debate <span class="sm:hidden"> <br></span> Club
                        </h2>
                        <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-5">
                            The Debate Club at Allenhouse Public School fosters an environment of critical thinking,
                            articulate expression, and well-informed debate among our students. Our club offers a
                            vibrant setting for students to refine their debating abilities, partake in intellectual
                            dialogues, and gain a comprehensive grasp of diverse subjects. The Debate Club makes sure
                            our students not only have a strong basis in logical reasoning and critical analysis but
                            also present their arguments in a way that resonates emotionally, so ensuring that they are
                            effective communicators and leaders of tomorrow with both intellectual quotient ( IQ) and
                            emotional quotient ( EQ). </p>
                    </div> -->
                    <div class="md:grid grid-cols-2 gap-10 justify-between gap-6">
                        <?php if (!empty($debateclub_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($debateclub_data['data']['sections'][1]['columns'] as $column): ?>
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