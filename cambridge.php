<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $cambridgecurriculum_data['title'] ?? $cambridgecurriculum_data['data']['title'] ?? "";
    $meta_desc     = $cambridgecurriculum_data['meta_description'] ?? $cambridgecurriculum_data['data']['meta_description'] ?? "";
    $meta_keywords = $cambridgecurriculum_data['meta_keywords'] ?? $cambridgecurriculum_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
    <?php include "includes/head.php" ?>
</head>

<body>

    <?php include "includes/header.php" ?>
   
    <div class="main relative  mb-[40px] sm:mb-[120px] ">
        <!-- <div class="bg-center flex items-center text-center h-[300px] comman-banner">
            <div>
                <h1
                    class="text-[32px] sm:hidden block font-[700] text-white text-left pl-4 mb-5 sm:mb-8 hr-line relative leading-9">
                    Cambridge Curriculum
                </h1>
            </div>

            <div class="md:w-[100%]">
                <h1
                    class="sm:text-[32px] sm:block hidden font-[700] text-white text-left sm:mb-1 hr-line relative leading-9 ml-[7rem]">
                    Cambridge
                    <span class="sm:hidden"></span>Curriculum
                </h1>
            </div>
        </div>

        <div class="flex m-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center sm:text-sm text-xs font-medium text-blue-main">
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="ms-1 sm:text-sm text-xs font-medium text-blue-main">Academics</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <a href="cambridge" class="ms-1 sm:text-sm text-xs font-medium text-blue-main">Cambridge
                            Curriculum</a>
                    </div>
                </li>
            </ol>
        </div> -->

        <div class="mt-10 mx-4 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-4">
            <div class="relative">
                <div class="mt-8 sm:mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 ">
                    <div>
                        <div class="mt-8 sm:mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[800px] sm:mx-auto sm:px-5 ">
                            <div>
                                <!-- <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Cambridge Primary</h3>
                                <p class="text-gray-600 text-[16px] mt-2">Introducing our new and improved curricula and
                                    assessments!</p>
                                <p class="text-gray-600 text-[16px] mt-2">Cambridge Primary starts learners on an
                                    exciting educational journey, helping them to
                                    become confident, responsible, reflective, innovative and engaged. It is typically
                                    for
                                    students aged 5 to 11 years.</p>
                                <p class="text-gray-600 text-[16px] mt-2">By offering Cambridge Primary, you can provide
                                    a broad and balanced education for your
                                    learners, helping them to thrive throughout their schooling, work and life.</p>
                                <p class="text-gray-600 text-[16px] mt-2">You can shape the curriculum around how you
                                    want your students to learn. Because
                                    Cambridge Primary is flexible, you can adapt
                                    the content to suit your context, culture
                                    and ethos.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Curriculum</h3>
                                <p class="text-gray-600 text-[16px] mt-2">With 13 subjects to choose from, including
                                    English, mathematics and science, our primary
                                    programme provides excellent foundations for the next stage of education, as well as
                                    plenty of opportunities to develop creativity, expression and personal wellbeing in
                                    a
                                    variety of ways.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Support</h3>
                                <p class="text-gray-600 text-[16px] mt-2">We support Cambridge Primary with high-quality
                                    resources to help you plan and deliver
                                    the programme, including Curriculum frameworks, Teacher Guides and Schemes of Work.
                                </p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Assessments</h3>
                                <p class="text-gray-600 text-[16px] mt-2">Choose from a range of optional assessments
                                    that prove and improve learning, whether you
                                    are looking to assess learner performance, inform teaching or report progress to
                                    students and parents:</p>
                                <ul class="text-gray-600 text-[16px] mt-2">
                                    <li>• Measure potential:
                                        Accurately measuring a student’s potential and progress can transform learning
                                        and help
                                        you make informed decisions about individual students and their educational
                                        needs. Our
                                        baseline assessment Cambridge Primary Insight, helps you measure and benchmark
                                        learners’
                                        potential.</li>
                                    <li>• Provide feedback:
                                        We encourage you to assess our creative subjects in the classroom through
                                        discussion,
                                        observation and lesson outputs as opposed to asking learners to sit a test. We
                                        provide
                                        assessment guidance to help you give formative feedback on the skills you want
                                        learners
                                        to develop so that they can reflect on, and improve, their performance.</li>
                                    <li>• Monitor progress:
                                    <li>• Cambridge Primary Progression Tests will help you check learners’ progress at
                                        the end
                                        of Stages 3, 4, 5 and 6. The tests are marked in school and, from 2022 onwards,
                                        will be
                                        updated annually.</li>
                                    <li>• Measure achievement:
                                    <li>• Monitor individual and group performance at the end of the primary programme
                                        using
                                        Cambridge Primary Checkpoint tests. See how your learners are performing in
                                        comparison
                                        to the rest of their class and against an international benchmark. Marked by
                                        Cambridge
                                        International.</li>
                                </ul>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Progression</h3>
                                <p class="text-gray-600 text-[16px] mt-2">Our primary programme is part of the Cambridge
                                    Pathway. This pathway leads seamlessly
                                    from primary to secondary and pre-university years. Each stage builds on the
                                    learners’
                                    development from the previous one or from other educational systems.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">An integrated programme</h3>
                                <p class="text-gray-600 text-[16px] mt-2">We believe education works best when
                                    curriculum, teaching, learning and assessment
                                    align. Cambridge Primary prepares students for the next stage by developing
                                    knowledge,
                                    understanding and skills across the programme.</p>
                                <p class="text-gray-600 text-[16px] mt-2">We encourage teaching practice that engages
                                    the youngest students in their own learning,
                                    and we support our programmes with high quality resources.</p>
                                <p class="text-gray-600 text-[16px] mt-2">Our view is that assessment should both prove
                                    and improve students’ learning, giving
                                    them focus, pace and challenge. We organise our primary assessments in a way that
                                    maximises time for teaching and learning.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Artificial intelligence in
                                    teaching, learning
                                    and assessment</h3>
                                <p class="text-gray-600 text-[16px] mt-2">Cambridge is developing a strong understanding
                                    of how the use of artificial intelligence
                                    will evolve in teaching, learning and assessment. We have published guidance on
                                    policy
                                    and practice on our public website to support you and your schools as you look to
                                    embed
                                    these new models.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Wellbeing</h3>
                                <p class="text-gray-600 text-[16px] mt-2">To support you in integrating learner
                                    wellbeing into your school curriculum, we have
                                    created the Cambridge Primary Wellbeing curriculum. More information can be found on
                                    the
                                    Cambridge Primary Wellbeing subject page.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">Sustainability</h3>
                                <p class="text-gray-600 text-[16px] mt-2">As part of the University of Cambridge, we
                                    consider carefully the social impact of our
                                    actions, and how we can improve society and the environment through our products and
                                    services. We aim to inform and educate people around the world in order to empower
                                    diverse, sustainable and vibrant communities.</p>
                                <p class="text-gray-600 text-[16px] mt-2">We believe that education is the most powerful
                                    long-term solution to poverty, conflict
                                    and many of the issues facing the world today. By aligning our work to increase
                                    knowledge and understanding of sustainability issues and developing curriculums,
                                    publishing research, educational materials and programmes and delivering assessments
                                    with the sustainability principles and the UN Sustainable Development Goals in mind,
                                    we
                                    recognise that we can be an even more effective agent for global change.</p>
                                <h3 class="text-gray-600 text-[20px] mt-4 font-[700]">What is on this site?</h3>
                                <p class="text-gray-600 text-[16px] mt-2">This short video shows you where to find
                                    everything you need on the Cambridge Primary
                                    support site.</p>
                                <a href="https://player.vimeo.com/video/757909188?h=c29bf3c1ce"
                                    class="mt-2 text-blue-600 text-[16px]">https://player.vimeo.com/video/757909188?h=c29bf3c1ce</a> -->
                                    <?= $cambridgecurriculum_data['data']['sections'][1]['content'] ?? "" ?>
                              



                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>



        <div>
        </div>



    </div>
    </div>
    </div>
    </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>