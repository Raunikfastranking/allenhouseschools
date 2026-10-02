<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $faqs_data['title'] ?? $faqs_data['data']['title'] ?? "";
    $meta_desc     = $faqs_data['meta_description'] ?? $faqs_data['data']['meta_description'] ?? "";
    $meta_keywords = $faqs_data['meta_keywords'] ?? $faqs_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
</head>

<body>

    <?php $page_data = $faqs_data; $hero_fallback_title = "FAQ's"; include "includes/header.php"; ?>

    <div class="main relative  mb-[40px] sm:mb-[120px] ">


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
                        <a href="/faq" class="ms-1 sm:text-sm text-xs font-medium text-blue-main">FAQ's</a>
                    </div>
                </li>
            </ol>
        </div>

        <div class="mt-10 mx-4 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-4">
            <!-- <div class="relative">
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">1. What grades does Allenhouse Public School
                    offer?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Allenhouse Public School,
                    Kanpur offers a whole education journey from
                    grade 1 to grade 12.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">2. How do I enroll my child at Allenhouse Public
                    School?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: To enroll your child at our
                    school, visit our Admission page or contact us page. You can
                    also apply online through our registration form.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">3. What are the school timings?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Allenhouse Public School
                    timings start from [Start Time] to [End Time],
                    Monday through Friday.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">4. Which Board is the school affiliated to?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: We are affiliated to the
                    Central Board of Secondary Examination, New Delhi (CBSE) bearing
                    affiliation number ……….</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">5. What is the student-teacher ratio at Allenhouse
                    ?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: 30:1 is the pupil-teacher ratio
                    (PTR) mandated by The Central Board of Secondary
                    Education (CBSE). The meaning of this is that for every 30 students, there should be one
                    teacher. Additionally, a section teacher ratio of 1:1.5 is also required, meaning 1.5 teachers
                    per section. As per CBSE ratio, our student-teacher ratio is ……..</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">6. What extracurricular activities are available?
                </h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: We offer a wide range of
                    extracurricular activities in our school including ………</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">7. Does the school have boarding (residential)
                    facilities?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: No, We do not provide
                    residential facilities. Allenhouse Public School is a
                    day school that gets over by 4:00 pm.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">8. Does the APS offer lunch or cafeteria services?
                </h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Yes, we give healthy and tasty
                    meals to our students through our in-house cafeteria.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">9. How often will there be PTM’s?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Based on School Content.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">10. Are computer classes available?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans.Yes, computer classes are
                    available at our school. We offer a comprehensive computer
                    education programme that includes coding like………. Also, these are supported by
                    textbooks like……</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">11. Are medical rooms available at Allenhouse
                    Public School for student health
                    care?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Yes, Allenhouse Public School
                    provides medical facilities on campus. Here
                    at our school we have a well-equipped medical room staffed by qualified professionals to
                    handle first aid and basic health needs.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">12. Why choose Allenhouse Public School for my
                    child’s education?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: APS offers balanced education
                    in both academics and extracurriculars, and
                    especially our beyond curriculum makes us different from the other school in which we help
                    in developing the students with future ready skills which includes coding, animation, oluxi
                    smart classes, etc.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">13. How does Allenhouse Public School ensure
                    student safety and security?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Student safety is our top
                    priority. Allenhouse Public School has 24/7
                    security and CCTV facilities available.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">14. Who is the owner of Allenhouse Public Schools?
                </h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Mr. Mukhtarul Amin, Chairman
                    and Managing Director of the Superhouse Group, is also the
                    proud owner of Allenhouse Public School. His commitment to contributing to India's education
                    sector is both clear and inspiring. With a vision to educate millions of children, he is dedicated
                    to shaping the future of the nation through continuous efforts in building strong educational
                    foundations.</p>
                <h2 class="text-[24px] font-[700] text-blue-main text-center mt-5">ADMISSION</h2>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">15. What is the fee structure of the School?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Allenhouse Public School,
                    Kanpur fees designed the way that it is worth
                    every penny of the amount as we offer an overall development of our students mentally, and
                    physically.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">16. Is there an admission fee or application fee?
                </h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Yes, there is [Amount]
                    non-refundable application fee required at the time of submission.
                    Visit our Admissions page for more details.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">17. What is the age criteria for Admission?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Answer as per school</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">18. Can I transfer my child mid-year?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: It depends on a case-by-case
                    basis, based on seat availability and academic compatibility.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">19. What documents are required for admission?
                </h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: These are the following
                    documents i.e. required to take admission in APS .</p>
                <ul class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">
                    <li>● birth certificate</li>
                    <li>● transfer certificate (if applicable)</li>
                    <li>● recent passport-size photos,</li>
                    <li>● previous report cards.</li>
                </ul>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">20. Is there an entrance exam for admission?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Based on School.</p>
                <h2 class="text-[24px] font-[700] text-blue-main text-center mt-5">TRANSPORTATION</h2>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">21. Does APS offer transportation services?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Yes, The school provides
                    transportation services for students across Kanpur. To know
                    the exact pick-up points, click here.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">22. Which areas are covered by the school bus
                    service?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Our buses cover all the nearby
                    areas. You can check our Transportation page for a
                    detailed bus route.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">23. What are the school bus timings?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Bus timings may depend on
                    location. After enrollment, You will receive a schedule for
                    transportation service.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">24. Are the school buses safe and well-maintained?
                </h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Yes. Our buses are equipped
                    with all the safety measures including GPS, CCTV, and
                    first-aid kits (or given by school) and undergo on the regular basis for safety inspections and
                    maintenance checks.</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">25. Do the school buses have trained staff?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: Yes, each bus is accompanied by
                    a trained driver and a female bus attendant to ensure
                    student safety and supervision. (Change based on School)</p>
                <h3 class="text-[20px] font-[700] text-gray-600 mt-5">26. Who do I contact for transportation-related
                    queries or issues?</h3>
                <p class="sm:text-[16px] text-[16px] text-gray-600 font-[400] mt-2">Ans: For any transportation-related
                    queries or issues, you can reach out to our Transport
                    Coordinator at [Phone Number] or email [Email Address]</p>
            </div> -->
            <?= $faqs_data['data']['sections'][1]['content'] ?? "" ?>
        </div>
    </div>
    </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>