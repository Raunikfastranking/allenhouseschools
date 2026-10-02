<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.0.2/glide.js"></script>
<script src="assets/js/wind.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var scrollEl = document.getElementById("scroll");
        if (!scrollEl) return;

        window.addEventListener("scroll", function () {
            scrollEl.style.display = window.scrollY > 100 ? "block" : "none";
        });

        scrollEl.addEventListener("click", function () {
            setTimeout(function () {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            }, 500); // 500ms delay
        });
    });
</script>
<script>
    $(document).ready(function () {
        $(".footer-ul-click").click(function () {
            $(".footer-ul-content").toggle(300);
        });
    });
</script>

<script>
    var glide09 = new Glide('.glide-marque', {
        type: 'carousel',
        autoplay: 1,
        animationDuration: 4500,
        animationTimingFunc: 'linear',
        perView: 3,
        classes: {
            activeNav: '[&>*]:bg-slate-700',
        },
        breakpoints: {
            1024: {
                perView: 2
            },
            640: {
                perView: 1,
                gap: 36
            }
        },
    });

    glide09.mount();
</script>

<script>
    const openPopupEl = document.getElementById('openPopup');
    const closePopupEl = document.getElementById('closePopup');
    const popupForm = document.getElementById('popupForm');

    openPopupEl.addEventListener('click', (e) => {
        e.preventDefault(); // Prevents default anchor behavior
        popupForm.classList.remove('hidden');
    });

    closePopupEl.addEventListener('click', () => {
        popupForm.classList.add('hidden');
    });

    popupForm.addEventListener('click', (e) => {
        if (e.target === popupForm) {
            popupForm.classList.add('hidden');
        }
    });
</script>
<script>
    const openEnquiryBtn = document.getElementById('ctaEnquireBtn');
    const closeEnquiryBtn = document.getElementById('customCloseBtn');
    const enquiryPopup = document.getElementById('customEnquiryPopup');

    openEnquiryBtn.addEventListener('click', (e) => {
        e.preventDefault();
        enquiryPopup.classList.remove('hidden');
    });

    closeEnquiryBtn.addEventListener('click', () => {
        enquiryPopup.classList.add('hidden');
    });

    enquiryPopup.addEventListener('click', (e) => {
        if (e.target === enquiryPopup) {
            enquiryPopup.classList.add('hidden');
        }
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggles = document.querySelectorAll('input[type="checkbox"]');

        toggles.forEach((toggle) => {
            toggle.addEventListener('change', function () {
                if (this.checked) {
                    toggles.forEach((otherToggle) => {
                        if (otherToggle !== this) {
                            otherToggle.checked = false;
                        }
                    });
                }
            });
        });
    });
</script>

<script>
    document.getElementById("openPopup").addEventListener("click", function (e) {
        e.preventDefault();
        document.getElementById("popupForm").classList.remove("hidden");
    });

    document.getElementById("closePopup").addEventListener("click", function () {
        document.getElementById("popupForm").classList.add("hidden");
    });

    function closePopup() {
        document.getElementById("popupForm").classList.add("hidden");
    }
</script>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        const popupForm = document.getElementById("popupForm");
        const openBtn = document.querySelector(".desktopEnquiry button"); // Enquiry Form button
        const closeBtn = document.getElementById("closePopup");

        // Open Popup
        openBtn.addEventListener("click", () => {
            popupForm.classList.remove("hidden");
        });

        // Close Popup (via X button)
        closeBtn.addEventListener("click", () => {
            popupForm.classList.add("hidden");
        });

        // Close when clicking outside form
        popupForm.addEventListener("click", (e) => {
            if (e.target === popupForm) {
                popupForm.classList.add("hidden");
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const branchSelect = document.getElementById("branchSelect");
        const schoolSelect = document.getElementById("schoolSelect");
        const gradeSelect = document.getElementById("gradeSelect");

        // Data mapping
        const data = {
            allenkids: {
                "Allen Kids Bareilly": ["Playgroup 1", "Playgroup 2", "Nursery", "Prep", "Class 1", "Class 2", "Class 3", "DayCare"],
                "Allen Kids Swaroop Nagar": ["Toddler", "Nursery", "Playgroup 1", "Playgroup 2", "Nursery", "Prep"],
                "Allen Kids Mukherji Vihar": ["Playgroup 1", "Playgroup 2", "Nursery", "Prep", "Class 1", "Class 2", "DayCare"],
                "Allen Kids Kakadeo": ["Toddler", "Playgroup 1", "Playgroup 2", "Nursery", "Prep", "Class 1"]
            },
            aps: {
                "APS Agra": ["Playgroup 1", "Playgroup 2", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII"],
                "APS Ghaziabad": ["Playgroup 1", "Playgroup 2", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "APS Jhansi": ["Playgroup 1", "Playgroup 2", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "APS Khalasiline": ["I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "APS Lucknow": ["Playgroup 1", "Playgroup 2", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "APS Rooma": ["Playgroup 2", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "APS Panki": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"]
            },
            dps: {
                "DPS Gomtinagar Sr.": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Bareilly": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Gomtinagar Jr.": ["Playgroup", "Nursery", "Prep", "I", "II", "III"],
                "DPS Amrapali": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII"],
                "DPS Eldeco": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Indiranagar": ["Pre Nursery", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Kalyanpur": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Saharanpur": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Unnao": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"],
                "DPS Jankipuram": ["Playgroup", "Nursery", "Prep", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"]
            }
        };

        // Populate Schools when Branch changes
        branchSelect.addEventListener("change", function () {
            const branch = this.value;
            schoolSelect.innerHTML = `<option value="" disabled selected>Select School</option>`;
            gradeSelect.innerHTML = `<option value="" disabled selected>Select Grade</option>`;
            gradeSelect.disabled = true;

            if (branch && data[branch]) {
                Object.keys(data[branch]).forEach(school => {
                    const option = document.createElement("option");
                    option.value = school;
                    option.textContent = school;
                    schoolSelect.appendChild(option);
                });
                schoolSelect.disabled = false;
            } else {
                schoolSelect.disabled = true;
            }
        });

        // Populate Grades when School changes
        schoolSelect.addEventListener("change", function () {
            const branch = branchSelect.value;
            const school = this.value;
            gradeSelect.innerHTML = `<option value="" disabled selected>Select Grade</option>`;

            if (school && data[branch][school]) {
                data[branch][school].forEach(grade => {
                    const option = document.createElement("option");
                    option.value = grade;
                    option.textContent = grade;
                    gradeSelect.appendChild(option);
                });
                gradeSelect.disabled = false;
            } else {
                gradeSelect.disabled = true;
            }
        });
    });
</script>

<script>
    // Validation regex patterns
    const nameRegex = /^[A-Za-z\s]+$/;
    const mobileRegex = /^[6-9]\d{9}$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const pincodeRegex = /^[1-9][0-9]{5}$/;

    // Error elements
    const studentError = document.getElementById("student-error");
    const parentError = document.getElementById("parent-error");
    const mobileError = document.getElementById("mobile-error");
    const emailError = document.getElementById("email-error");
    const pincodeError = document.getElementById("pincode-error");


    document.getElementById("estudent_name").addEventListener("input", function () {
        studentError.classList.toggle("hidden", !this.value || nameRegex.test(this.value));
    });

    document.getElementById("eparent_name").addEventListener("input", function () {
        parentError.classList.toggle("hidden", !this.value || nameRegex.test(this.value));
    });

    document.getElementById("emobile").addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        mobileError.classList.toggle("hidden", !this.value || mobileRegex.test(this.value));
    });

    document.getElementById("eemail").addEventListener("input", function () {
        this.value = this.value.toLowerCase();
        emailError.classList.toggle("hidden", !this.value || emailRegex.test(this.value));
    });

    document.getElementById("epincode").addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
        pincodeError.classList.toggle("hidden", !this.value || pincodeRegex.test(this.value));
    });

    // Submit Validation
    document.getElementById("enquiryForm").addEventListener("submit", function (e) {
        e.preventDefault();
        const submitBtn = document.getElementById("submitBtn");
        submitBtn.disabled = true;
        submitBtn.textContent = "Submitting...";

        // Inputs
        const egrade = document.getElementById("gradeSelect").value.trim();
        const estudent_name = document.getElementById("estudent_name").value.trim();
        const eparent_name = document.getElementById("eparent_name").value.trim();
        const emobile = document.getElementById("emobile").value.trim();
        const eemail = document.getElementById("eemail").value.trim();
        const ecity = document.getElementById("ecity").value.trim();
        const epincode = document.getElementById("epincode").value.trim();


        let isValid = true;

        if (!nameRegex.test(estudent_name)) {
            studentError.textContent = "Only letters and spaces allowed.";
            isValid = false;
        }

        if (!nameRegex.test(eparent_name)) {
            parentError.textContent = "Only letters and spaces allowed.";
            isValid = false;
        }

        if (!mobileRegex.test(emobile)) {
            mobileError.classList.remove("hidden");
            isValid = false;
        }

        if (!emailRegex.test(eemail)) {
            emailError.classList.remove("hidden");
            isValid = false;
        }

        if (!pincodeRegex.test(epincode)) {
            pincodeError.classList.remove("hidden");
            isValid = false;
        }

        if (!isValid) return; // STOP submission if any field is invalid

        // API Payload
        const payload = {
            grade: egrade,
            studentName: estudent_name,
            parentName: eparent_name,
            mobile: emobile,
            email: eemail,
            city: ecity,
            pincode: epincode,
            source: 'website',
            source_type: 'organic'
        };

        fetch("https://allenhouseadmin.fastranking.tech/api/save-enqury-form/SCLID000007", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(payload)
        })
            .then(response => {
                if (!response.ok) throw new Error("Error: " + response.statusText);
                return response.json();
            })
            .then(data => {
                if (data && data.success === false) throw new Error(data.message || "Submission failed");
                document.getElementById("esuccessPopup").classList.remove("hidden");
                closePopup()
                setTimeout(() => {
                    document.getElementById("esuccessPopup").classList.add("hidden");
                }, 3000);
                document.getElementById("enquiryForm").reset();
            })
            .catch(error => {
                alert(error.message || "There was an error submitting the form.");
                console.error("Error:", error);
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = "Submit";
            });
    });
</script>