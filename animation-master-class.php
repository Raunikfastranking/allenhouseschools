<?php
include "includes/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $animationmaster_data['title'] ?? $animationmaster_data['data']['title'] ?? "";
    $meta_desc     = $animationmaster_data['meta_description'] ?? $animationmaster_data['data']['meta_description'] ?? "";
    $meta_keywords = $animationmaster_data['meta_keywords'] ?? $animationmaster_data['data']['meta_keywords'] ?? "";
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
                    Animation
                    <span class="sm:hidden"> <br></span> Master Class
                </h1>
                <div class="sm:flex gap-9">
                    <!-- <div class="sm:w-[40%]">
                        <img src="assets/images/animation.jpg" alt="" class="w-[100%]"
                            alt="A dedicated animation lab at Allenhouse Public School Group, encouraging creativity in digital arts.">
                    </div>
                    <div class="sm:w-[60%]">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main   sm:mb-1 hr-line relative leading-9">
                            Animation Master Class
                        </h2>
                        <p class="sm:text-[16px] text-[16px] text-gray-500  mt-3">
                            Super House Foundation in its endeavour to provide holistic Education proudly announces the
                            launch of Animation Master Class. The Animation School, besides developing the right values
                            and attitude in the students will also develop their sensorial skills and aesthetic
                            sensitivity necessary for the creative field. The school boasts of an in-house dedicated
                            team for content development which has created an age-appropriate curriculum keeping in mind
                            the profile of students. Besides this, we have a team of experts for training the faculty in
                            curriculum implementation & latest developments in the field of Animation.
                        </p>
                        <div class="mt-3">
                            <h3 class="text-[20px] font-[700] text-gray-600">About Animation </h3>
                            <p class="sm:text-[16px] text-[16px] text-gray-500 ">Animation is a new dimension of art
                                that uses technology to develop ideas for the creation of moving visuals. Today Digital
                                Animation & VFX are used in Advertising, Web design, Television, Films, Medicine,
                                Training & Education, e-learning, Legal & Insurance, 3D Visualization, Architecture etc.
                                Another exciting area of application is the designing of games for the PC, internet,
                                mobiles & gaming consoles (PlayStation/Xbox). The program at Animation Masterclass is
                                packed with interesting assignments, live projects & competitions which makes learning
                                fun & exciting. Students will work on the latest software & state of the art machines.
                            </p>
                        </div> 
                    </div>-->
                    <div class="md:grid grid-cols-2 gap-10 justify-between gap-6">
                        <?php if (!empty($animationmaster_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($animationmaster_data['data']['sections'][1]['columns'] as $column): ?>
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

            <div class="mt-10">



                <div class="mt-4">
                    <!-- <h3 class="text-[20px] font-[700] text-gray-600">Why Animation for Children
                    </h3>
                    <p class="sm:text-[16px] text-[16px] text-gray-500 ">
                        This course provides an exciting opportunity for students to develop their aesthetic,
                        imaginative &
                        expressive abilities through a combination of Art and Animation.
                    </p>
                </div>
                <div class="mt-4">
                    <h3 class="text-[20px] font-[700] text-gray-600">Developing Creative skills in the students
                    </h3>
                    <p class="sm:text-[16px] text-[16px] text-gray-500 ">
                        In today’s era of Globalization and the Web, creative thinking and problem-solving are important
                        attributes for success. Animation training provides the necessary direction, facilities and
                        experience to develop creativity and thereby help each individual discover his/her own identity
                        and
                        potential. A child develops an understanding of the multi-disciplinary nature of design and the
                        relationship of design with environment, culture, human senses and emotions.
                    </p>
                </div>
                <div class="mt-4">
                    <h3 class="text-[20px] font-[700] text-gray-600">Special Highlights
                    </h3>
                    <ul class="mt-3 ml-8" style="list-style: disc;">
                        <li class="text-gray-500 text-[18px]">Concept Development & Visualizations</li>
                        <li class="text-gray-500 text-[18px]">Graphics Design & Image Editing </li>
                        <li class="text-gray-500 text-[18px]">3D Architecture & Design </li>
                        <li class="text-gray-500 text-[18px]">Visual Effects </li>
                        <li class="text-gray-500 text-[18px]">Visual & Sound Editing</li>
                    </ul>
                </div>
                <div class="mt-4">
                    <h2 class="text-[20px] font-[700] text-gray-600 underline">Our Programs</h2>
                    <h3 class="text-[20px] font-[700] text-gray-600">Primary Level Programs (Class – 3rd& 4th) </h3>
                    <ul class="mt-3 ml-8" style="list-style: disc;">
                        <li class="text-gray-500 text-[18px]">An introduction world of graphics where our kids learn
                            with
                            fun and develop their creative skills.</li>
                        <li class="text-gray-500 text-[18px]">Teaching children how they can create more effective
                            thoughts
                            in digital space. </li>
                        <li class="text-gray-500 text-[18px]">Exploring their talents and getting familiar with the
                            advanced
                            yet creative technology at a young age.</li>
                        <li class="text-gray-500 text-[18px]">Understanding the basic concept of digital drawing,
                            editing
                            and photo manipulations.</li>
                    </ul>
                </div>
                <div class="mt-4">
                    <h3 class="text-[20px] font-[700] text-gray-600">Middle Level Programs (Class – 5th&6th)</h3>
                    <ul class="mt-3 ml-8" style="list-style: disc;">
                        <li class="text-gray-500 text-[18px]">Developing advanced skills in graphics and Image Editing
                            software. </li>
                        <li class="text-gray-500 text-[18px]">Creating banners, posters, logos and graphics-related
                            projects. </li>
                        <li class="text-gray-500 text-[18px]">Learning image editing, colour & image correction,
                            Layouts,
                            and script-based designing.</li>
                        <li class="text-gray-500 text-[18px]">Creating interesting effects of Images and photos.</li>
                    </ul>
                </div>
                <div class="mt-4">
                    <h3 class="text-[20px] font-[700] text-gray-600">Advanced Level Programs (Class – 7th&8th)</h3>
                    <ul class="mt-3 ml-8" style="list-style: disc;">
                        <li class="text-gray-500 text-[18px]">Developing an understanding of 3D concepts.</li>
                        <li class="text-gray-500 text-[18px]">Creating innovative casting for events & movies.</li>
                        <li class="text-gray-500 text-[18px]">Creating special visual effects for films.</li>
                        <li class="text-gray-500 text-[18px]">Sound and video editing for films and events.</li>
                    </ul>
                </div>
                <div class="mt-4">
                    <h3 class="text-[20px] font-[700] text-gray-600">Our course structure is meticulously designed to
                        cater
                        to different age groups:</h3>
                    <ul class="mt-3 ml-4">
                        <li class="text-gray-500 text-[18px]"><strong>Classes III:</strong> Students learn design basics
                            using shapes and tools to create caricatures and simple logos, laying a strong foundation in
                            visual creativity.
                        </li>
                        <li class="text-gray-500 text-[18px]"><strong>Class IV:</strong> The focus shifts to colour
                            theory,
                            colour concepts, paint and design using brush and selection tools. Students create sketches,
                            cartoonish effects and basic digital paintings, which enhances their artistic skills.
                        </li>
                        <li class="text-gray-500 text-[18px]"><strong>Class V:</strong> Students engage in complex
                            design
                            projects, including banners, logos, brochures and cards, using article writing and tracing
                            methods to refine their creative abilities.
                        </li>
                        <li class="text-gray-500 text-[18px]"><strong>Class VI:</strong> The curriculum includes colour
                            correction, photo retouching for photo shoots and magazines, creating VFX posters and using
                            scripts and green screens, providing a comprehensive understanding of photo and video
                            editing.
                        </li>
                        <li class="text-gray-500 text-[18px]"><strong>Class VII: </strong>Students delve into VFX,
                            motion
                            graphics, green screens and composition and gain hands-on experience in advanced animation
                            techniques.
                        </li>
                        <li class="text-gray-500 text-[18px]"><strong>Class VIII:</strong> The focus is on designing in
                            a 3D
                            environment, with projects involving architectural interiors and exterior designs, preparing
                            students for sophisticated animation work.
                        </li> -->
                         <?= $animationmaster_data['data']['sections'][2]['content'] ?? "" ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>