<?php
include "includes/apis.php";

function getJobsList($jobsData)
{
    $raw = $jobsData['data'] ?? $jobsData ?? [];
    if (!is_array($raw)) {
        return [];
    }
    if (isset($raw['data']) && is_array($raw['data'])) {
        $raw = $raw['data'];
    }
    return array_values(array_filter($raw, 'is_array'));
}

function jobTimeAgo($datetime)
{
    if (empty($datetime)) {
        return '';
    }
    try {
        $time = new DateTime($datetime, new DateTimeZone('UTC'));
        $time->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $diff = $now->diff($time);
    } catch (Exception $e) {
        return '';
    }
    if ($diff->y) return $diff->y . ' Year' . ($diff->y > 1 ? 's' : '') . ' Ago';
    if ($diff->m) return $diff->m . ' Month' . ($diff->m > 1 ? 's' : '') . ' Ago';
    if ($diff->d) return $diff->d . ' Day' . ($diff->d > 1 ? 's' : '') . ' Ago';
    if ($diff->h) return $diff->h . ' Hour' . ($diff->h > 1 ? 's' : '') . ' Ago';
    if ($diff->i) return $diff->i . ' Minute' . ($diff->i > 1 ? 's' : '') . ' Ago';
    return 'Just Now';
}

$jobs = getJobsList($jobs_data ?? null);
$totalJobs = count($jobs);
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Careers at Allenhouse" />
    <meta property="og:description"
        content="Explore exciting job opportunities at Allenhouse Public School and become part of our dedicated faculty." />
    <meta property="og:url" content="https://www.allenhouseschools.com/job-openings" />
    <title>Careers at Allenhouse</title>
    <?php include "includes/head.php" ?>
    <link rel="canonical" href="https://www.allenhouseschools.com/job-openings" />

    <meta name="description"
        content="Explore exciting job opportunities at Allenhouse Public School and become part of our dedicated faculty.">
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative  mb-[120px]">
        <div class="bg-center flex items-center text-center h-[400px]"
            style=" background-image: url(https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/MlDOqmZJk2yuYkcb5ZIIUJ7hErFEn4TPnkw3Yuvj.png);background-position: top;">
            <div class="sm:w-full sm:max-w-screen-xl mx-auto mx-3">
                <div>
                    <h1 class=" text-[36px] font-[700]  text-white">Career</h1>
                    <p class="text-white text-[20px] font-[400]">We require well qualified , experienced, innovative,
                        energetic and <br />
                        dedicated learners to join our team.</p>
                </div>
            </div>
        </div>

        <div
            class="px-7 py-12 bg-white rounded-[25px] sm:flex block items-center gap-9 mx-auto mt-[-60px] border border-gray-200 w-3/4">
            <input id="jobSearchTitle"
                class="rounded-full py-2 px-4 sm:w-1/4 w-full sm:mt-0 mt-2 border border-gray-200 outline-none"
                type="text" placeholder="Job Title" />
            <input id="jobSearchType"
                class="rounded-full py-2 px-4 sm:w-1/4 w-full sm:mt-0 mt-2 border border-gray-200 outline-none"
                type="text" placeholder="Job Type" />
            <input id="jobSearchLocation"
                class="rounded-full py-2 px-4 sm:w-1/4 w-full sm:mt-0 mt-2 border border-gray-200 outline-none"
                type="text" placeholder="Location" />
            <button type="button" id="jobSearchBtn"
                class="flex items-center text-center justify-center gap-1 text-white font-semibold bg-blue-main rounded-full sm:w-1/4 w-full sm:mt-0 mt-2 py-2 px-4">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.1667 14.1667L17.5 17.5M2.5 9.16667C2.5 10.9348 3.20238 12.6305 4.45262 13.8807C5.70286 15.131 7.39856 15.8333 9.16667 15.8333C10.9348 15.8333 12.6305 15.131 13.8807 13.8807C15.131 12.6305 15.8333 10.9348 15.8333 9.16667C15.8333 7.39856 15.131 5.70286 13.8807 4.45262C12.6305 3.20238 10.9348 2.5 9.16667 2.5C7.39856 2.5 5.70286 3.20238 4.45262 4.45262C3.20238 5.70286 2.5 7.39856 2.5 9.16667Z"
                        stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Search
            </button>
        </div>

        <?php if (empty($jobs)): ?>
        <p class="text-center text-gray-600 mt-10 px-4">No job openings are available at the moment. Please check back later.</p>
        <?php else: ?>

        <div id="jobsGrid"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 bg-white container mx-auto mt-10 gap-7 sm:px-0 px-10">
            <?php foreach ($jobs as $job):
                $jobId = (string) ($job['id'] ?? '');
                $title = htmlspecialchars($job['job_title'] ?? $job['title'] ?? 'Opening', ENT_QUOTES, 'UTF-8');
                $jobType = htmlspecialchars($job['job_type'] ?? '', ENT_QUOTES, 'UTF-8');
                $minExp = trim((string) ($job['min_exp'] ?? ''));
                $maxExp = trim((string) ($job['max_exp'] ?? ''));
                $exp = '';
                if ($minExp !== '' || $maxExp !== '') {
                    $exp = $minExp !== '' && $maxExp !== '' ? $minExp . ' - ' . $maxExp . ' years' : ($minExp !== '' ? $minExp . ' years' : $maxExp . ' years');
                }
                $minSalary = trim((string) ($job['min_salary'] ?? ''));
                $maxSalary = trim((string) ($job['max_salary'] ?? ''));
                $salary = '';
                if ($minSalary !== '' || $maxSalary !== '') {
                    $salary = $minSalary !== '' && $maxSalary !== '' ? $minSalary . ' - ' . $maxSalary : ($minSalary !== '' ? $minSalary : $maxSalary);
                }
                $address = htmlspecialchars($job['job_address'] ?? $job['branch']['address'] ?? '', ENT_QUOTES, 'UTF-8');
                $qualification = htmlspecialchars($job['req_qualification'] ?? '', ENT_QUOTES, 'UTF-8');
                $createdAt = jobTimeAgo($job['created_at'] ?? '');
                $applyUrl = $jobId !== '' ? 'job-apply?id=' . urlencode($jobId) . '&applied_for=' . urlencode($title) : '#';
                $jd = trim((string) ($job['jd'] ?? $job['job_description_url'] ?? ''));
                $searchBlob = strtolower($title . ' ' . $jobType . ' ' . $address . ' ' . $qualification);
            ?>
            <div class="cms-job-card p-4 rounded-[12px] border border-gray-200"
                data-title="<?= strtolower($title) ?>"
                data-type="<?= strtolower($jobType) ?>"
                data-location="<?= strtolower($address) ?>"
                data-search="<?= htmlspecialchars($searchBlob, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($jd !== ''): ?>
                <a href="<?= htmlspecialchars($jd, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
                    class="text-blue-main justify-end flex items-center gap-1 font-semibold text-[14px]">
                    View Job Description
                </a>
                <?php endif; ?>

                <h2 class="mt-3 font-[700] text-[22px] sm:text-[28px]" style="color:rgba(16, 24, 40, 1)"><?= $title ?></h2>
                <div
                    class="mt-3 sm:flex items-center justify-between text-[14px] font-[600] text-[#474D6A] sm:tracking-[1px]">
                    <?php if ($jobType !== ''): ?>
                    <p class="sm:mb-0 mb-2"><?= $jobType ?></p>
                    <?php endif; ?>
                    <?php if ($exp !== ''): ?>
                    <p class="hidden sm:block">|</p>
                    <p class="flex items-center gap-1 text-[#474D6A] sm:tracking-[1px] sm:mb-0 mb-2">
                        Required Experience <?= $exp ?>
                    </p>
                    <?php endif; ?>
                    <?php if ($salary !== ''): ?>
                    <p class="hidden sm:block">|</p>
                    <p class="flex items-center gap-1 text-[#474D6A] sm:tracking-[1px] sm:mb-0 mb-2">
                        <?= $salary ?>
                    </p>
                    <?php endif; ?>
                </div>

                <ul class="mt-3 ">
                    <?php if ($address !== ''): ?>
                    <li class="flex items-center gap-1 text-[14px] font-[600] mb-2 text-[#474D6A] sm:tracking-[1px]">
                        <?= $address ?>
                    </li>
                    <?php endif; ?>
                    <?php if ($qualification !== ''): ?>
                    <li class="flex sm:items-center gap-1 text-[14px] font-[600] mb-2 text-[#474D6A] sm:tracking-[1px]">
                        <?= $qualification ?>
                    </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?= $applyUrl ?>">
                            <button type="button" class="w-full rounded-full text-center text-white bg-blue-main p-2 mt-5">Apply Now</button>
                        </a>
                    </li>
                </ul>

                <?php if ($createdAt !== ''): ?>
                <div class="text-end mt-3 text-[12px] text-[#A9A9A9] sm:tracking-[1px]">
                    <?= $createdAt ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="jobsPagination" class="mt-10"></div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var grid = document.getElementById("jobsGrid");
                var pagination = document.getElementById("jobsPagination");
                if (!grid) return;

                var cards = Array.prototype.slice.call(grid.querySelectorAll(".cms-job-card"));
                var perPage = 9;
                var currentPage = 1;
                var filtered = cards.slice();

                function getSearchTerms() {
                    return {
                        title: (document.getElementById("jobSearchTitle") || {}).value || "",
                        type: (document.getElementById("jobSearchType") || {}).value || "",
                        location: (document.getElementById("jobSearchLocation") || {}).value || ""
                    };
                }

                function applyFilter() {
                    var terms = getSearchTerms();
                    var titleQ = terms.title.trim().toLowerCase();
                    var typeQ = terms.type.trim().toLowerCase();
                    var locQ = terms.location.trim().toLowerCase();

                    filtered = cards.filter(function (card) {
                        var title = (card.getAttribute("data-title") || "").toLowerCase();
                        var type = (card.getAttribute("data-type") || "").toLowerCase();
                        var location = (card.getAttribute("data-location") || "").toLowerCase();
                        var blob = (card.getAttribute("data-search") || "").toLowerCase();
                        if (titleQ && title.indexOf(titleQ) === -1) return false;
                        if (typeQ && type.indexOf(typeQ) === -1) return false;
                        if (locQ && location.indexOf(locQ) === -1 && blob.indexOf(locQ) === -1) return false;
                        return true;
                    });

                    currentPage = 1;
                    render();
                }

                function render() {
                    cards.forEach(function (card) { card.style.display = "none"; });

                    if (!filtered.length) {
                        if (pagination) pagination.innerHTML = "";
                        return;
                    }

                    var totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
                    if (currentPage > totalPages) currentPage = totalPages;
                    var start = (currentPage - 1) * perPage;
                    filtered.slice(start, start + perPage).forEach(function (card) {
                        card.style.display = "";
                    });

                    if (pagination) {
                        var html = '<ul class="font-[400] text-[#313131] text-[14px] flex items-center justify-center gap-[6px] mx-auto">';
                        for (var p = 1; p <= totalPages; p++) {
                            var active = p === currentPage ? ' bg-[#223B71] text-white font-semibold' : '';
                            html += '<li class="px-3 py-2 border border-gray-200 rounded-[4px] hover:bg-[#223B71] hover:text-white hover:font-semibold' + active + '">';
                            html += '<button type="button" class="jobs-page-btn" data-page="' + p + '">' + p + '</button></li>';
                        }
                        if (currentPage < totalPages) {
                            html += '<li class="page-prenext px-3 py-2 border border-gray-200 rounded-[4px] hover:bg-[#223B71] hover:text-white hover:font-semibold">';
                            html += '<button type="button" class="jobs-page-btn flex items-center gap-2" data-page="' + (currentPage + 1) + '">Next</button></li>';
                        }
                        html += '</ul>';
                        pagination.innerHTML = totalPages > 1 ? html : '';

                        pagination.querySelectorAll(".jobs-page-btn").forEach(function (btn) {
                            btn.addEventListener("click", function () {
                                currentPage = parseInt(btn.getAttribute("data-page"), 10) || 1;
                                render();
                                grid.scrollIntoView({ behavior: "smooth", block: "start" });
                            });
                        });
                    }
                }

                var searchBtn = document.getElementById("jobSearchBtn");
                if (searchBtn) searchBtn.addEventListener("click", applyFilter);
                ["jobSearchTitle", "jobSearchType", "jobSearchLocation"].forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) el.addEventListener("keydown", function (e) {
                        if (e.key === "Enter") { e.preventDefault(); applyFilter(); }
                    });
                });

                render();
            });
        </script>

        <?php endif; ?>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>
