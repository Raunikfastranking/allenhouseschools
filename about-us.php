<?php
include "includes/apis.php";
// print_r($about_data);
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $about_data['title'] ?? $about_data['data']['title'] ?? "";
    $meta_desc     = $about_data['meta_description'] ?? $about_data['data']['meta_description'] ?? "";
    $meta_keywords = $about_data['meta_keywords'] ?? $about_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
    <link rel="canonical" href="https://allenhouseschools.com/about-us/" />
</head>

<body>

    <?php $page_data = $about_data; $hero_fallback_title = 'About Us'; include "includes/header.php"; ?>

    <div class="main relative   mb-10">


        <div
            class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 mx-4 sm:py-10 py-0 sm:p-20 p-0">
            <div class="text-center">

                <?= $about_data['data']['sections'][1]['content'] ?? "" ?>
            </div>
            <div class="md:grid grid-cols-2 gap-10 justify-between gap-6">
                <?php if (!empty($about_data['data']['sections'][1]['columns'])): ?>
                    <?php foreach ($about_data['data']['sections'][1]['columns'] as $column): ?>
                        <div class="w-full">
                            <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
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

        <div class="bg-blue-main px-4 sm:px-5 sm:py-5 mt-8">
            <div class=" 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto pb-5">

                <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                    <?php if (!empty($about_data['data']['sections'][2]['columns'])): ?>
                        <?php foreach ($about_data['data']['sections'][2]['columns'] as $column): ?>
                            <div class="w-full">
                                <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                    <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                        <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                            alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>" class="w-[100%]">
                                    </div>
                                <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                    <div class="text-content sm:mt-6">
                                        <?= $column['content']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div
            class=" 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-4 sm:mt-3 bg-center sm:mb-10 mb-0 sm:px-20 p-0 relative">

            <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                <?php if (!empty($about_data['data']['sections'][3]['columns'])): ?>
                    <?php foreach ($about_data['data']['sections'][3]['columns'] as $column): ?>
                        <div class="w-full">
                            <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                    <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                        alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>" class="w-[100%]">
                                </div>
                            <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                <div class="text-content sm:mt-6">
                                    <?= $column['content']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <div
            class=" 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-4 sm:mt-0 bg-center sm:mb-10 mb-0 sm:px-20 p-0 relative">
            <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">

                <?php if (!empty($about_data['data']['sections'][4]['columns'])): ?>
                    <?php foreach ($about_data['data']['sections'][4]['columns'] as $column): ?>
                        <div class="w-full">
                            <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                    <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                        alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>" class="w-[100%]">
                                </div>
                            <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                <div class="text-content sm:mt-6">
                                    <?= $column['content']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-8 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto px-4 sm:px-5">

            <div class="md:grid grid-cols-2 gap-10 items-center justify-between gap-6">
                <?php if (!empty($about_data['data']['sections'][5]['columns'])): ?>
                    <?php foreach ($about_data['data']['sections'][5]['columns'] as $column): ?>
                        <div class="w-full">
                            <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                    <img src="<?= htmlspecialchars($column['image_path']); ?>"
                                        alt="<?= htmlspecialchars($column['title'] ?? 'section-image'); ?>" class="w-[100%]">
                                    <div>
                                        <?= $column['content'] ?? "" ?>
                                    </div>
                                </div>
                            <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                <div class="text-content sm:mt-6">
                                    <?= $column['content']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>


        <div class="mb-5 ab-cr-bg sm:mt-10 sm:p-4">
            <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto">
                <div class="relative about-carousel opne-hide-circle">
                    <h2
                        class="text-[30px] font-[700]  sm:text-white text-blue-main   text-center mb-5 hr-line relative">
                        Our
                        Heritage</h2>
                    <!-- Slides -->
                    <div class="overflow-hidden mt-5 mx-4 " data-glide-el="track">
                        <ul
                            class="mt-5 relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                            <?php foreach ($about_data['data']['sections'][6]['resolved_content']['items'] as $data) { ?>
                                <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Controls -->
                    <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                        data-glide-el="controls">
                        <button
                            class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button
                            class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>
                </div>
                <div class="bg-blue-main px-4 mt-[-140px] pt-[160px] pb-5">
                    <?= $about_data['data']['sections'][6]['content'] ?? "" ?>
                </div>
            </div>
        </div>

        <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto px-4 mb-5">
            <div class="relative about-carousel2  opne-hide-circle">
                <h2 class="text-[30px] font-[700] text-blue-main   text-center hr-line relative mt-10 capitalize">
                    <!-- State-of-the-art infrastructure -->
                    <?= $about_data['data']['sections'][7]['content_heading'] ?? "" ?>
                </h2>
                <!-- Slides -->
                <div class="overflow-hidden" data-glide-el="track">
                    <ul
                        class="mt-5 relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                        <?php foreach ($about_data['data']['sections'][7]['resolved_content']['items'] as $data) { ?>
                            <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- Controls -->
                <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-[14.25rem] hide-circle"
                    data-glide-el="controls">
                    <button
                        class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir="<" aria-label="prev slide">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <button
                        class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                        data-glide-dir=">" aria-label="next slide">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            </div>
            <div class="mt-3">
                <?= $about_data['data']['sections'][7]['content'] ?? "" ?>
            </div>
        </div>

        <div class="mb-5 ab-cr-bg ">
            <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto">
                <!-- <h2 class="text-[30px] font-[700] sm:text-white text-[#053b7a]  text-center pt-5 hr-line relative mx-4">
                Holistic Development
                and Extracurricular Activities</h2> -->
                <?= $about_data['data']['sections'][8]['content_heading'] ?? "" ?>
                <div class="relative glide-03 px-4" style="min-height: 300px;">
                    <!-- Slides -->
                    <div class="overflow-hidden " data-glide-el="track">
                        <ul
                            class="mt-5 relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
                            <?php foreach ($about_data['data']['sections'][8]['resolved_content']['items'] as $data) { ?>
                                <li><img <?= cmsAssetImageAttrs($data['image_url'] ?? '') ?> class="w-full max-w-full m-auto" />
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Controls -->
                    <div class="absolute left-0 sm:flex hidden items-center justify-between w-full h-0 px-4 top-1/2 hide-circle"
                        data-glide-el="controls">
                        <button
                            class="inline-flex items-center relative sm:right-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir="<" aria-label="prev slide">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button
                            class="inline-flex items-center relative sm:left-[66px] justify-center hover:bg-red-500 hover:text-white w-8 h-8 transition duration-300 border rounded-full lg:w-10 lg:h-10 text-slate-700 border-slate-700 hover:text-slate-900 hover:border-slate-900 focus-visible:outline-none bg-white/20"
                            data-glide-dir=">" aria-label="next slide">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>
                </div>
                <div class="bg-blue-main sm:px-5 px-4 sm:mt-5 sm:pt-0 mt-[-140px] pt-[160px] pb-5">
                    <?= $about_data['data']['sections'][8]['content'] ?? "" ?>
                </div>
            </div>
        </div>

        <div
            class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 mx-4 sm:py-10 py-0 sm:p-20 p-0 sm:mb-0 mb-5 ">
            <div class="text-center">
                <h2 class="text-[30px] font-[700] text-blue-main hr-line capitalize ">
                    <?= $about_data['data']['sections'][9]['content'] ?? "" ?>
                </h2>

            </div>
        </div>
    </div>

    </div>

    <?php include "includes/footer.php" ?>

    <?php include "includes/foot.php" ?>
    <script>
        $('.moreless-button').click(function () {
            const moreText = $(this).siblings('.moretext');

            $('.moretext').not(moreText).slideUp();
            $('.moreless-button').not(this).text('Read more');

            // Toggle the current one
            moreText.slideToggle();

            if ($(this).text() == "Read more") {
                $(this).text("Read less");
            } else {
                $(this).text("Read more");
            }
        });

        var aboutCarousel = new Glide('.about-carousel', {
            type: 'carousel',
            focusAt: 1,
            perView: 4,
            autoplay: 3500,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1024: {
                    perView: 4
                },
                640: {
                    perView: 1
                }
            },
        });
        aboutCarousel.mount();

        var aboutCarousel2 = new Glide('.about-carousel2', {
            type: 'carousel',
            focusAt: 1,
            perView: 4,
            autoplay: 3500,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1680: {
                    perView: 4
                },
                1024: {
                    perView: 3
                },
                820: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
            },
        });
        aboutCarousel2.mount();

        var ab_testimonial = new Glide('.ab_testimonial', {
            type: 'carousel',
            focusAt: 'center',
            perView: 4,
            autoplay: 3500,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1680: {
                    perView: 4
                },
                1024: {
                    perView: 3
                },
                820: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
            },
        });
        ab_testimonial.mount();



        
        var latestNews2 = new Glide('.latestNews2', {
            type: 'carousel',
            focusAt: 1,
            perView: 4,
            autoplay: 3500,
            animationDuration: 700,
            gap: 24,
            classes: {
                activeNav: '[&>*]:bg-slate-700',
            },
            breakpoints: {
                1680: {
                    perView: 4
                },
                1024: {
                    perView: 3
                },
                820: {
                    perView: 2
                },
                640: {
                    perView: 1
                }
            },
        });
        latestNews2.mount();
    </script>
    
    <script>
        // Initialize glide-03 carousel
        setTimeout(function() {
            var glide03Element = document.querySelector('.glide-03');
            
            if (glide03Element && typeof Glide !== 'undefined') {
                var glide03 = new Glide('.glide-03', {
                    type: 'carousel',
                    focusAt: 1,
                    perView: 4,
                    autoplay: 3500,
                    animationDuration: 700,
                    gap: 24,
                    classes: {
                        activeNav: '[&>*]:bg-slate-700',
                    },
                    breakpoints: {
                        1680: {
                            perView: 4
                        },
                        1024: {
                            perView: 3
                        },
                        820: {
                            perView: 2
                        },
                        640: {
                            perView: 1
                        }
                    },
                });
                glide03.mount();
            }
        }, 1000);
    </script>
</body>

</html>