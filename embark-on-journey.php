<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $embark_data['title'] ?? $embark_data['data']['title'] ?? "";
    $meta_desc     = $embark_data['meta_description'] ?? $embark_data['data']['meta_description'] ?? "";
    $meta_keywords = $embark_data['meta_keywords'] ?? $embark_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative top-[91px] mb-[120px] mx-0 sm:mx-2 mx-3">
        <div class="mt-8 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <div class="mt-10 relative">

                <h1
                    class="text-[32px] sm:hidden block font-[700] text-blue-main  text-center mb-5 hr-line relative leading-9">
                    Embark on a Journey
                    <span class="sm:hidden"> <br></span> of Excellence
                </h1>
                <div class="sm:flex gap-5">
                    <!-- <div class="sm:w-[40%]">
                        <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/KIzbEc71DUYLtPz2fDpIzThWFWHU2orQ4uhcF47Q.webp"
                            alt="" class="w-[100%]" alt="">
                    </div>
                    <div class="sm:w-[60%] sm:mt-0 mt-3">
                        <h2
                            class="text-[32px] hidden sm:block font-[700] text-blue-main  mb-5 hr-line relative leading-9">
                            Embark on a Journey of Excellence
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            At Allenhouse Schools, the pursuit of excellence is more than a goal; it is a commitment
                            that permeates every aspect of student life. From the moment a child steps into our campus,
                            they are embraced by an environment that fosters academic, personal, and professional
                            growth, guiding them towards a path of lifelong success.
                        </p>
                        <div class="mt-3">
                            <h2 class="text-[22px] font-[700] hr-line relative leading-9">A Nurturing Beginning</h2>
                            <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                                From the foundational years, our curriculum is designed to ignite curiosity and instil a
                                love for learning. The nurturing environment at Allenhouse Schools encourages students
                                to explore their interests and discover their potential. With a strong emphasis on
                                academic rigour, our teachers employ innovative teaching methodologies that cater to
                                diverse learning styles, ensuring that each student receives a personalised education.
                            </p>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-[22px] font-[700] hr-line relative leading-9">Academic Excellence</h2>
                            <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                                Our academic programmes are a blend of traditional and contemporary approaches,
                                preparing students to excel in their examinations and beyond. Our students consistently
                                achieve outstanding results, a testament to the dedication and expertise of our faculty.
                                We offer a wide range of subjects and extracurricular activities, ensuring a holistic
                                education that equips students with the knowledge and skills needed to thrive in an
                                ever-changing world.
                            </p> -->
                            <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                        <?php if (!empty($embark_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($embark_data['data']['sections'][1]['columns'] as $column): ?>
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
                    <!-- <h2 class="text-[22px] font-[700] hr-line relative leading-9">Personal Development</h2>
                    <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                        At Allenhouse Schools, we believe that education extends beyond the classroom. We are committed
                        to developing well-rounded individuals who are confident, compassionate, and resilient. Our
                        students are encouraged to participate in sports, arts, and community service, fostering a sense
                        of responsibility and teamwork. Through various leadership programmes and extracurricular
                        activities, students gain valuable life skills and the confidence to pursue their passions.
                    </p>
                    <div class="mt-3">
                        <h2 class="text-[22px] font-[700] hr-line relative leading-9">Professional Preparation</h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                            Our commitment to excellence also encompasses professional development. We provide students
                            with the tools and opportunities to explore potential career paths and develop essential
                            skills for the future. Through internships, career counselling,
                            and industry partnerships, students gain practical experience and insights that prepare them
                            for success in their chosen fields.
                        </p>
                    </div>
                    <div class="mt-3">
                        <h2 class="text-[22px] font-[700] hr-line relative leading-9">Celebrating Achievements</h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                            At Allenhouse Schools, we take immense pride in our students' achievements. Whether it is
                            academic accolades, sports victories, or artistic triumphs, we celebrate every milestone.
                            Our alumni have gone on to excel in various fields, embodying the values of excellence and
                            integrity that are the cornerstone of our institution.
                        </p>
                    </div>
                    <div class="mt-3">
                        <h2 class="text-[22px] font-[700] hr-line relative leading-9">Join Us on This Journey</h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                            We invite you to join us on this journey of excellence. At Allenhouse Schools, every
                            student's potential is recognised and nurtured, paving the way for a future filled with
                            success and fulfilment. Together, we strive to create an environment where excellence is not
                            just an aspiration but a way of life.
                        </p>
                    </div>
                    <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-1">
                        Embark on a journey of excellence with Allenhouse Schools, where your child's future begins
                        today.
                    </p> -->
                    <?= $embark_data['data']['sections'][2]['content'] ?? "" ?>
                </div>
            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
</body>

</html>