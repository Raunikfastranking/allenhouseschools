<?php
include "includes/apis.php"; ?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Allenhouse School Photos" />
    <meta property="og:description"
        content="Browse a collection of photos showcasing student life, events, and learning experiences at Allenhouse Public School." />
    <meta property="og:url" content="https://www.allenhouseschools.com/photos" />
    <title>Allenhouse School Videos</title>
    <link rel="canonical" href="https://www.allenhouseschools.com/photos" />
    <?php include "includes/head.php"; ?>

    <meta name="description"
        content="Browse a collection of photos showcasing student life, events, and learning experiences at Allenhouse Public School.">
</head>
<style>
    [aria-selected="true"] {
        background-color: #354054;
        color: #fff !important;
    }
</style>

<body>

    <?php include "includes/header.php"; ?>

    <div class="main relative  mb:[40px] sm:mb-[120px] mx-0 sm:mx-2">
        <div class="mt-8 mx-4 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-4 mb-32">
            <div class="sm:mt-10 relative">

                <h1
                    class="text-[32px] sm:hidden block font-[700] text-blue-main  text-center mb-5 sm:mb-8 hr-line relative leading-9">
                    Videos
                </h1>
                <div>

                    <div class="md:w-[100%]">
                        <h2
                            class="sm:text-[32px] sm:block hidden font-[700] text-blue-main  text-center sm:mb-1 hr-line relative leading-9">
                            Videos
                        </h2>
                        <div>

                            <div class="tabs sm:mt-10 ">
                                <div class="flex item-center  gap-2 sm:justify-between ">
                                    <ul class="flex gap-2 sm:gap-4 border-b bg-gray-50 " style="border-radius:12px;">
                                        <li class="flex-1">
                                            <a href="#section1"
                                                class="active tab-link block text-center py-2.5 px-2 sm:text-[16px] text-[12px] sm:py-3 sm:px-5 font-semibold  text-gray-700  transition-colors hover:bg-slate-700 hover:text-white"
                                                aria-controls="section1" role="tab" tabindex="-1">Title</a>
                                        </li>
                                        <li class="flex-1">
                                            <a href="#section2"
                                                class="tab-link block text-center  py-2.5 sm:py-3 px-2 sm:px-5 sm:text-[16px] text-[12px] font-semibold   text-gray-700 transition-colors hover:bg-slate-700 hover:text-white"
                                                aria-controls="section2" role="tab" tabindex="-1">Category</a>
                                        </li>
                                        <li class="flex-1">
                                            <a href="#section3"
                                                class="tab-link block text-center py-2.5   sm:py-3 px-2 sm:px-5 sm:text-[16px] text-[12px] font-semibold   text-gray-700  transition-colors hover:bg-slate-700 hover:text-white"
                                                aria-controls="section3" role="tab" tabindex="-1">Year</a>
                                        </li>

                                    </ul>

                                    <input type="text" id="first_name"
                                        class="bg-gray-100 w-[50%] border-b  text-gray-900 sm:text-[16px] text-[12px]  outline-none focus:ring-0 block px-5 py-2 "
                                        style="border-radius:9px;" placeholder="Search" required />

                                </div>



                                <section id="section1" class="tab-panel  hidden mt-5" role="tabpanel"
                                    aria-hidden="true">
                                    <div class="grid grid-cols-1 md:grid-cols-3 sm:grid-cols-2 mx-auto gap-4 ">
                                        <?php foreach ($video_data["data"] as $data) {
                                            $rawDate = !empty($data['created_at']) ? $data['created_at'] : '';
                                            $day = date("d", strtotime($rawDate));
                                            $year = date("Y", strtotime($rawDate));
                                            $month = date("M", strtotime($rawDate));

                                            // Extract the original media URL
                                            $media_url = $data['media'][0]['media_url'] ?? "";

                                            // Convert YouTube URLs to embeddable format
                                            if (strpos($media_url, 'youtu.be/') !== false) {
                                                // Short YouTube URL: https://youtu.be/VIDEO_ID
                                                $video_id = substr(parse_url($media_url, PHP_URL_PATH), 1);
                                                $embed_url = "https://www.youtube.com/embed/" . $video_id;
                                            } elseif (strpos($media_url, 'youtube.com/watch') !== false) {
                                                // Long YouTube URL: https://www.youtube.com/watch?v=VIDEO_ID
                                                parse_str(parse_url($media_url, PHP_URL_QUERY), $query_vars);
                                                $video_id = $query_vars['v'] ?? '';
                                                $embed_url = "https://www.youtube.com/embed/" . $video_id;
                                            } else {
                                                // Assume it's already an embeddable URL
                                                $embed_url = $media_url;
                                            }
                                            ?>
                                            <div
                                                class="max-w-sm bg-white border border-gray-200 rounded-lg shadow hover:shadow-[rgba(0,0,0,0.15)_0px_15px_25px,rgba(0,0,0,0.05)_0px_5px_10px] transition-shadow duration-300">

                                                <iframe class="w-[100%] rounded-t-lg" height="240"
                                                    src="<?= htmlspecialchars($embed_url) ?>" frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen>
                                                </iframe>

                                                <div class="sm:p-4 p-1 flex flex-col justify-between relative">
                                                    <div class="flex gap-4">
                                                        <div class="w-[30%]">
                                                            <div
                                                                class="bg-blue-main text-white text-center rounded-t-lg p-1 font-[700] text-[18px]">
                                                                <?= htmlspecialchars($year) ?>
                                                            </div>
                                                            <div
                                                                class="text-center font-[700] text-[24px] text-[#D9A414] rounded-b-lg border-[1px] border-gray-300">
                                                                <?= htmlspecialchars($day) ?><br>
                                                                <span class="text-[#223B71] text-[14px]">
                                                                    <?= htmlspecialchars($month) ?>
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <div class="w-[70%]">
                                                            <div class="text-blue-main text-[1rem] font-[700] m-2">
                                                                <?= htmlspecialchars($data['title'] ?? '') ?>
                                                            </div>
                                                            <hr>
                                                            <div class="flex gap-2 text-[9px] text-[#3B3B3B] m-2">
                                                                <div>Total Photo(s):
                                                                    <strong><?= count($data['media'] ?? []) ?></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>

                                </section>


                                <section id="section2" class="tab-panel  hidden mt-5" role="tabpanel"
                                    aria-hidden="true">
                                    NOT PROVIDED
                                </section>


                                <section id="section3" class="tab-panel  hidden mt-5" role="tabpanel"
                                    aria-hidden="true">
                                    NOT PROVIDED
                                </section>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/foot.php"; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabLinks = document.querySelectorAll('.tab-link');
            const tabPanels = document.querySelectorAll('.tab-panel');
            const indicator = document.getElementById('indicator');

            let activeTab = tabLinks[0];
            let activePanel = tabPanels[0];

            function changeTab(newTab) {
                // Hide all panels
                tabPanels.forEach(panel => panel.classList.add('hidden'));

                // Remove aria-selected and tabindex from all tabs
                tabLinks.forEach(tab => {
                    tab.setAttribute('aria-selected', 'false');
                    tab.setAttribute('tabindex', '-1');
                });

                // Show new tab's panel
                const targetPanel = document.getElementById(newTab.getAttribute('aria-controls'));
                targetPanel.classList.remove('hidden');
                targetPanel.setAttribute('aria-hidden', 'false');

                // Set aria-selected and tabindex on the new tab
                newTab.setAttribute('aria-selected', 'true');
                newTab.setAttribute('tabindex', '0');

                // Move indicator
                const offset = newTab.offsetLeft;
                const width = newTab.offsetWidth;
                indicator.style.left = `${offset}px`;
                indicator.style.width = `${width}px`;
            }

            function handleKeydown(event) {
                const keyCode = event.keyCode;
                let newTab;

                if (keyCode === 37) { // Left arrow
                    newTab = activeTab.previousElementSibling?.querySelector('.tab-link');
                } else if (keyCode === 39) { // Right arrow
                    newTab = activeTab.nextElementSibling?.querySelector('.tab-link');
                }

                if (newTab) {
                    changeTab(newTab);
                    activeTab = newTab;
                }
            }

            tabLinks.forEach(tabLink => {
                tabLink.addEventListener('click', (event) => {
                    event.preventDefault();
                    activeTab = event.target;
                    changeTab(activeTab);
                });
                tabLink.addEventListener('keydown', handleKeydown);
            });

            // Initialize the first tab as active
            changeTab(activeTab);
        });
    </script>

</body>

</html>