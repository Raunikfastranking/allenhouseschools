<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $robotics_data['title'] ?? $robotics_data['data']['title'] ?? "";
    $meta_desc     = $robotics_data['meta_description'] ?? $robotics_data['data']['meta_description'] ?? "";
    $meta_keywords = $robotics_data['meta_keywords'] ?? $robotics_data['data']['meta_keywords'] ?? "";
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
                    class="text-[32px] sm:hidden block font-[700] text-blue-main  text-center mb-5 sm:mb-8 hr-line relative leading-9">
                    Robotics
                    <span class="sm:hidden"> <br></span> Academy
                </h1>
                <div class="md:flex gap-9">
                    <!-- <div class="md:w-[40%]">
                        <img src="assets/images/robotics.jpg" alt="" class="w-[100%]" alt="Robotics">
                    </div>
                    <div class="md:w-[60%]">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main   sm:mb-1 hr-line relative leading-9">
                            Robotics
                            <span class="sm:hidden"></span> Academy
                        </h2>
                        <h2 class="text-[20px] font-[700] sm:mt-0 mt-2 hr-line relative leading-9">Growing Future
                            Innovators with Robotics
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            At Allenhouse Public School, we feel that enabling the future generation to solve the
                            challenging problems of the twenty-first century depends on funding STEM education. Our
                            Robotics Academy gives students a vibrant stage on which to investigate the fascinating
                            field of robotics and its interdisciplinary uses.
                        </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            Robotics is a portal to useful, hands-on education bridging the gap between theory and
                            practice, not only a topic. Through robots, kids learn more about fundamental STEM
                            disciplines including physics, mathematics, design, construction, structures, engineering,
                            and
                        </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-5"> design. This practical
                            approach improves their conceptual understanding as well as their critical thinking,
                            problem-solving, and collaborative abilities—qualities needed for success in the modern job.
                        </p>
                        <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-2">
                            Modern facilities allow our Robotics Academy to offer our young students professional
                            direction as they design, build, and program their robots. This process of discovery and
                            development helps children to be creative, imaginative, and entrepreneurial, therefore
                            arming them to be future innovators and problem solvers
                        </p>
                    </div> -->
                    <div class="md:grid grid-cols-2 gap-10  justify-between gap-6">
                        <?php if (!empty($robotics_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($robotics_data['data']['sections'][1]['columns'] as $column): ?>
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
                    Students from many backgrounds join together at the Robotics Academy to exchange ideas, grow
                    personally, and challenge the limits of what is feasible. Focusing on vital skills like coding,
                    artificial intelligence, Iota, prototyping, virtual laboratories, and project-based learning, our
                    programs are designed to fit well with the newest CBSE curriculum and NEP policy framework.
                </p>
                <div>
                    <h3 class="text-gray-600 text-[18px] mt-4 font-[500]">Among the main abilities students develop are:
                    </h3>
                    <ul class="mt-3 ml-4 sm:ml-8" style="list-style: disc;">
                        <li class="text-gray-500 text-[16px] mb-2">Programming: Combining sophisticated movements and
                            sensors, coding for robot motion and behaviour.
                        </li>
                        <li class="text-gray-500 text-[16px] mb-2">
                            Knowing circuits and using them for robot purposes including actuator control and sensor
                            data processing helps one.
                        </li>
                        <li class="text-gray-500 text-[16px] mb-2">Debugging robot hardware or software means spotting
                            and fixing problems.
                        </li>
                        <li class="text-gray-500 text-[16px] mb-2">Design Thinking: Using design concepts, produce
                            effective and useful robotic solutions.
                        </li>
                        <li class="text-gray-500 text-[16px] mb-2">Changing conditions or challenges allows one to
                            modify robot behaviour. Using the Robotics Academy, we hope to inspire the next generation
                            of inventors prepared to creatively, skillfully, and confidently confront the challenges of
                            the future.
                        </li>
                    </ul>
                </div> -->
                <?= $robotics_data['data']['sections'][2]['content'] ?? "" ?>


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