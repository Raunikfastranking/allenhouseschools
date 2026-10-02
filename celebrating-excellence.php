<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $celebratingexcellence_data['title'] ?? $celebratingexcellence_data['data']['title'] ?? "";
    $meta_desc     = $celebratingexcellence_data['meta_description'] ?? $celebratingexcellence_data['data']['meta_description'] ?? "";
    $meta_keywords = $celebratingexcellence_data['meta_keywords'] ?? $celebratingexcellence_data['data']['meta_keywords'] ?? "";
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
                    class="text-[32px] font-[700] block sm:hidden text-blue-main text-center mb-5 hr-line relative leading-9">
                    Celebrating
                    <span class="sm:hidden"> <br></span> Excellence
                </h1>
                <div class="sm:flex gap-7">
                    <div class="md:grid grid-cols-2 gap-10  justify-between gap-6">
                        <?php if (!empty($celebratingexcellence_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($celebratingexcellence_data['data']['sections'][1]['columns'] as $column): ?>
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
                <div class="mt-3">
                    <!-- <h2 class="text-[22px] font-[700] hr-line relative leading-9">Personal Growth:</h2>
                    <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-1">
                        Excellence at Allenhouse is not confined to academics alone. We believe in nurturing
                        well-rounded individuals who excel in personal development. Our students actively participate in
                        a wide range of co-curricular activities, from debating and public speaking to music, arts, and
                        drama. These activities help them build confidence, develop leadership skills, and cultivate a
                        strong sense of self-awareness. Our recent Inter-House Debate Competition saw an exceptional
                        display of oratory skills, critical thinking, and teamwork, with participants showcasing their
                        ability to articulate and argue convincingly on various topics.
                    </p>
                </div>
                <div>
                    <h2 class="text-[22px] font-[700] hr-line relative leading-9">Professional Readiness:</h2>
                    <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-2"> Preparing students for the
                        professional world is a cornerstone of our educational philosophy. We provide numerous
                        opportunities for students to engage in internships, workshops, and career counselling sessions.
                        These initiatives equip them with the necessary skills and knowledge to excel in their chosen
                        career paths. Our partnership with leading industries and organisations ensures that our
                        students receive practical exposure and insights into the professional world. This year, several
                        of our students have secured prestigious internships and placements, reflecting their readiness
                        to take on real-world challenges.
                    </p>
                    <div class="mt-3">
                        <h2 class="text-[22px] font-[700] hr-line relative leading-9">Sports Achievements:</h2>
                        <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-1">
                            Excellence in sports is another hallmark of Allenhouse Schools. Our students have shown
                            exceptional talent and sportsmanship across various disciplines. From athletics to team
                            sports, they have brought laurels to the school with their remarkable performances. The
                            recent Allenhouse Sports Meet was a testament to their dedication, with numerous records
                            broken and personal bests achieved. Our basketball and cricket teams have particularly
                            shone, winning inter-school championships and earning accolades for their skill and
                            teamwork.
                        </p>
                    </div>
                    <div class="mt-3">
                        <h2 class="text-[22px] font-[700] hr-line relative leading-9">Community Engagement:</h2>
                        <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-1">
                            Excellence also extends to our students' commitment to making a positive impact on society.
                            Through various community service initiatives, they demonstrate compassion, empathy, and a
                            strong sense of social responsibility. Our students have organised successful charity
                            drives, environmental campaigns, and awareness programmes, contributing significantly to the
                            betterment of our community. Their efforts not only enrich their own lives but also inspire
                            others to strive for excellence in serving others.
                        </p>
                        <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-1">
                            At Allenhouse Schools, we celebrate the achievements of our students, recognising their
                            relentless pursuit of excellence in all facets of life. Their successes are a testament to
                            their hard work, determination, and the unwavering support of their teachers and parents. As
                            we continue to nurture and celebrate excellence, we look forward to even greater
                            accomplishments in the future, reaffirming our commitment to developing outstanding
                            individuals who will make a meaningful impact on the world.
                        </p>
                        
                    </div>
                    <div>
                        <p class="sm:text-[18px] text-[16px] text-gray-500 font-[400] mt-2">
                            Together, let us continue to celebrate and cultivate excellence in every endeavour.
                        </p>
                    </div> -->
                     <?= $celebratingexcellence_data['data']['sections'][2]['content'] ?? "" ?>
                </div>


            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
</body>

</html>