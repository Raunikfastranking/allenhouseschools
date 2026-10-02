<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $entrepreneur_data['title'] ?? $entrepreneur_data['data']['title'] ?? "";
    $meta_desc     = $entrepreneur_data['meta_description'] ?? $entrepreneur_data['data']['meta_description'] ?? "";
    $meta_keywords = $entrepreneur_data['meta_keywords'] ?? $entrepreneur_data['data']['meta_keywords'] ?? "";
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
                        <div class="absolute top-[-100px] -z-50">
                            <!-- <img src="assets/images/dream.jpg"
                                class="w-[100%] object-top" alt=""> -->
                        </div>
                        <h1 class="text-[32px] sm:hidden block  font-[700] text-blue-main  text-center mb-5 hr-line relative leading-9">Entrepreneurs’ <span class="sm:hidden"> <br></span> Dream Hub
                        </h1>
                        <div class="sm:flex gap-9">
                            <!-- <div class="sm:w-[40%]">
                                <img src="assets/images/dream.jpg"
                                    alt="A motivational image reflecting the aspirations of students at Allenhouse Public School Group.">
                            </div>
                            <div class="sm:w-[60%]">
                               <h2 class="text-[32px] font-[700] sm:block hidden text-blue-main  mb-5 hr-line relative leading-9">
                                 Entrepreneur's  Dream Hub
                              </h2>
                                <p class="sm:text-[16px] text-[16px] text-gray-500 font-[400] mt-3">
                                    The Entrepreneur's Dream Hub at Allenhouse Public School is dedicated to nurturing the next generation of innovators and entrepreneurs. This initiative aims to make school education more relevant. It creates an industry-fit skilled workforce by equipping students with the skills, knowledge and confidence to succeed in the dynamic world of business. By encouraging natural and efficient interactions between students, seasoned professionals, successful business people, investors, venture capitalists and corporations, the Entrepreneurs’ Dream Hub strives to create a true entrepreneurial ecosystem where young aspirants can grow, study and develop into thriving entrepreneurs.
                                 </p> -->
                                  <div class="md:grid grid-cols-2 gap-10 justify-between gap-6">
                        <?php if (!empty($entrepreneur_data['data']['sections'][1]['columns'])): ?>
                            <?php foreach ($entrepreneur_data['data']['sections'][1]['columns'] as $column): ?>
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
      
</body>

</html>