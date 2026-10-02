<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $oluxismart_data['title'] ?? $oluxismart_data['data']['title'] ?? "";
    $meta_desc     = $oluxismart_data['meta_description'] ?? $oluxismart_data['data']['meta_description'] ?? "";
    $meta_keywords = $oluxismart_data['meta_keywords'] ?? $oluxismart_data['data']['meta_keywords'] ?? "";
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
            
                <h1 class="text-[32px] block sm:hidden font-[700] text-blue-main  text-center mb-5 hr-line relative leading-9">
                    Oluxi
                    <span class="sm:hidden"> <br></span> Smart Skills
                </h1>
                <div class="sm:flex gap-9">
                    <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                        <?php if (!empty($oluxismart_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($oluxismart_data['data']['sections'][1]['columns'] as $column): ?>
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
                <div>
                    <!-- <h3 class="text-gray-600 text-[18px]">Achievements stemming from the Oluxi Smart Skills program:
                    </h3>
                    <ul class="mt-3 sm:ml-8 ml-4" style="list-style: disc;">
                        <li class="text-gray-500 text-[16px] mb-2">Cultivating effective communication and interpersonal
                            proficiencies.
                        </li>
                        <li class="text-gray-500 text-[16px] mb-2">Nurturing eloquence and proficiency in public
                            speaking.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Building a captivating and magnetic personality.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Instilling core values, discipline and a strong sense
                            of punctuality.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Recognising the merits of demonstrating respect and
                            courtesy.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Recognising the merits of demonstrating respect and
                            courtesy.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Fostering empathy and gratitude within the students.
                        </li>
                        <li class="text-gray-500 text-[16px] mb-2">Cultivating emotional intelligence to recognise,
                            understand, manage and effectively use emotions.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Inculcating resilience and courage in the face of
                            challenges and making children fit to survive.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Nurturing the ability to make thoughtful decisions
                            and honing logical reasoning skills.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Empowering the child to thrive and adapt
                            successfully.</li>
                        <li class="text-gray-500 text-[16px] mb-2">Developing leadership acumen and collaborative
                            teamwork, instilling within them the virtues of guidance and cohesive synergy.</li>
                    </ul> -->
                    <?= $oluxismart_data['data']['sections'][2]['content'] ?? "" ?>
                </div>
            </div>
             
            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
</body>

</html>