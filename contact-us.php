<?php
include "includes/apis.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $page_title    = $contactus_data['title'] ?? $contactus_data['data']['title'] ?? "";
    $meta_desc     = $contactus_data['meta_description'] ?? $contactus_data['data']['meta_description'] ?? "";
    $meta_keywords = $contactus_data['meta_keywords'] ?? $contactus_data['data']['meta_keywords'] ?? "";
    ?>
    <title><?= $page_title ?></title>
    <?php include "includes/head.php" ?>
    <meta name="description" content="<?= $meta_desc ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
    <link rel="canonical" href="https://allenhouseschools.com/contact-us/" />
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative">
    
        <div class="lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto  sm:px-5 px-5 mb-10 relative mt-10">

            <div class="sm:flex  sm:mx-2 bg-images">
                <div class="sm:w-[50%] sm:mt-4 mt-10">
                    <div class="sm:text-left">
                        <!-- <h2 class="sm:text-[32px] text-[28px] font-[700] text-blue-main uppercase leading-9">Let's talk
                            with us</h2>
                        <p class="sm:text-[20px] text-[18px] text-gray-500 font-[400] sm:mt-3 mt-2">Fill out the form &
                            we'll be in <br> touch soon!</p>
                    </div>
                    <div class=" mt-4 sm:mt-6">
                        <div class="flex gap-2 mb-3">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/ZmL7hSpo40CpVDMhScotlXkFAz0XlzJyoGhO2Pq4.png"
                                alt="" class="w-[28px] block h-[30px] mt-[3px]">
                            <p class="text-gray-700 font-[400] sm:text-[18px] text-[16px]">15/288 Civil Lines, Kanpur,
                                208001</p>
                        </div>
                        <div class="flex gap-2 mb-3">
                            <img src="https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/oJ6mhPYvNt2N9dgrQ8zY1IeW1ds6f8l9E9yvAiDS.png"
                                alt="" class="w-[23px] block h-[23px]">
                            <p class="text-gray-700 font-[400] sm:text-[18px] text-[16px]"><a
                                    href="tel:919151935515">+91 9151935515</a> </p>
                        </div> -->
                         <?= $contactus_data['data']['sections'][1]['columns'][0]['content'] ?? "" ?>


                    </div>
                    
                </div>
               <div class="sm:w-[50%]">
                <div class="mt-5">
                    <div id="successPopup" class="relative   bg-green-500 text-white px-4 py-2 rounded mb-5 hidden"
                        style="z-index:999">
                        Form submitted successfully!
                    </div>
                    <form id="contactForm">
                        <div>
                            <div>
                                <input type="text" id="cname" placeholder="Name"
                                    class="w-full border-[1px] p-[11px] rounded-[5px] outline-none" required>
                                <span id="cname-error" class="text-red-500 text-sm mt-1 hidden">Only letters and spaces allowed.</span>
                            </div>

                            <div class="mt-4">
                                <input type="text" placeholder="Mobile" id="cmobile"
                                    class="w-full border-[1px] p-[11px] rounded-[5px] outline-none" required>
                                <div id="mobileErrorss" class="text-red-500 text-sm mt-1 hidden">Please enter valid phone number</div>
                            </div>

                            <div class="mt-4">
                                <input type="text" placeholder="E-mail" id="cemail"
                                    class="w-full border-[1px] p-[11px] rounded-[5px] outline-none" required>
                                <span id="emailErrorss" class="text-red-500 text-sm mt-1 hidden">Please enter a valid email address.</span>
                            </div>

                            <div class="mt-4">
                                <select name="class-selection" id="cquery" required
                                    class="w-full border border-gray-300 p-2 rounded-md text-gray-500 text-[#808080d4]">
                                    <option value="" disabled selected>Select Query</option>
                                    <option value="General">General</option>
                                    <option value="Admission Related">Admission Related</option>
                                    <option value="Job Related">Job Related</option>
                                    <option value="Suggestion/Feedback">Suggestion/Feedback</option>
                                </select>
                            </div>

                            <div class="mt-4">
                                <textarea id="cmessage" class="w-full border-[1px] p-[11px] rounded-[5px]"
                                    placeholder="Message" required></textarea>
                            </div>

                            <div class="mt-4">
                                <button type="submit" id="contactSubmitBtn"
                                    class="uppercase p-3 bg-blue-main w-full text-white font-[600] text-[18px] transition hover:bg-red-500">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    <div class="mt-10">
        <iframe class="w-full"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3571.4261256097493!2d80.34815377513073!3d26.47422127879762!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399c38a6945ae28f%3A0x786602ab7fe4e70b!2s15%2F288%2C%20near%20Bhargava%20Hospital%2C%20Civil%20Lines%2C%20Kanpur%2C%20Uttar%20Pradesh%20208001!5e0!3m2!1sen!2sin!4v1759929492150!5m2!1sen!2sin"
            height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>

    </div>

    <script>
        (function () {
        // Regex patterns
        const nameRegexs = /^[A-Za-z\s]+$/;
        const mobileRegexs = /^[6-9]\d{9}$/;
        const emailRegexs = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // DOM elements
        const cnameInput = document.getElementById("cname");
        const cmobileInput = document.getElementById("cmobile");
        const cemailInput = document.getElementById("cemail");

        const cnameError = document.getElementById("cname-error");
        const mobileErrorss = document.getElementById("mobileErrorss");
        const emailErrorss = document.getElementById("emailErrorss");

        // Name validation
        cnameInput.addEventListener("input", function() {
            cnameError.classList.toggle("hidden", !this.value || nameRegexs.test(this.value));
        });

        // Mobile validation
        cmobileInput.addEventListener("input", function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10); // Digits only, max 10
            mobileErrorss.classList.toggle("hidden", !this.value || mobileRegexs.test(this.value));
        });

        // Email validation
        cemailInput.addEventListener("input", function() {
            this.value = this.value.toLowerCase();
            emailErrorss.classList.toggle("hidden", !this.value || emailRegexs.test(this.value));
        });

        // Form submission
        document.getElementById("contactForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById("contactSubmitBtn");
            submitBtn.disabled = true;
            submitBtn.textContent = "Submitting...";

            // Inputs
            const cname = document.getElementById("cname").value.trim();
            const cmobile = document.getElementById("cmobile").value.trim();
            const cemail = document.getElementById("cemail").value.trim();
            const cquery = document.getElementById("cquery").value;
            const cmessage = document.getElementById("cmessage").value.trim();

            // Error Elements
            const mobileError = document.getElementById("mobileErrorss");
            const emailError = document.getElementById("emailErrorss");

            let isValid = true;

            // Name Validation
            if (!nameRegexs.test(cname) || cname === '') {
                cnameError.classList.remove("hidden");
                isValid = false;
            } else {
                cnameError.classList.add("hidden");
            }

            // Mobile Validation
            const mobileRegex = /^[6-9]\d{9}$/;
            if (!mobileRegex.test(cmobile)) {
                mobileError.classList.remove("hidden");
                isValid = false;
            } else {
                mobileError.classList.add("hidden");
            }

            // Email Validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(cemail)) {
                emailError.classList.remove("hidden");
                isValid = false;
            } else {
                emailError.classList.add("hidden");
            }

            if (!isValid) {
                submitBtn.disabled = false;
                submitBtn.textContent = "Submit";
                return;
            }

            // API Payload
            const payload = {
                name: cname,
                mobile: cmobile,
                email: cemail,
                query: cquery,
                message: cmessage,
                source: 'website',
                source_type: 'organic'
            };

            fetch("https://allenhouseadmin.fastranking.tech/api/save-contact-us-form/SCLID000001", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify(payload)
                })
                .then(response => {
                    if (!response.ok) throw new Error("Network error or invalid response");
                    return response.json();
                })
                .then(data => {
                    if (data && data.success === false) throw new Error(data.message || "Submission failed");
                    // Show success popup
                    const popup = document.getElementById("successPopup");
                    if (popup) {
                        popup.classList.remove("hidden");
                        setTimeout(() => popup.classList.add("hidden"), 3000);
                    }

                    // Reset form
                    document.getElementById("contactForm").reset();
                })
                .catch(error => {
                    alert(error.message || "There was an error submitting the form. Please try again.");
                    console.error("Error:", error);
                })
                .finally(() => {
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.textContent = "Submit";
                });
        });
        })();
    </script>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>




    </div>
</body>

</html>