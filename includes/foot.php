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
            if (toggle.closest('#ee-form-24')) return;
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

<script src="https://eeconfigstaticfiles.blob.core.windows.net/staticfiles/superhouseeducation/ee-form-widget/form-24/widget.js"></script>
<script>
    (function () {
        function closeEnquiryPopup() {
            var popup = document.getElementById('popupForm');
            if (popup && !popup.classList.contains('hidden')) {
                popup.classList.add('hidden');
            }
        }

        function isThankYouVisible(node) {
            if (!node || node.nodeType !== 1) return false;
            var text = (node.textContent || '').replace(/\s+/g, ' ').trim();
            if (!/Thank You for Enquiring/i.test(text)) return false;
            var style = window.getComputedStyle(node);
            if (style.display === 'none' || style.visibility === 'hidden') return false;
            return true;
        }

        function checkForThankYou(root) {
            var scope = root && root.querySelectorAll ? root : document;
            var candidates = scope.querySelectorAll
                ? scope.querySelectorAll('.modal, .modal-content, .ee-form-widget, [class*="thank"], [class*="success"], body > div')
                : [];
            for (var i = 0; i < candidates.length; i++) {
                if (isThankYouVisible(candidates[i])) {
                    closeEnquiryPopup();
                    return true;
                }
            }
            if (root && isThankYouVisible(root)) {
                closeEnquiryPopup();
                return true;
            }
            return false;
        }

        var observer = new MutationObserver(function (mutations) {
            for (var i = 0; i < mutations.length; i++) {
                var mutation = mutations[i];
                if (mutation.addedNodes && mutation.addedNodes.length) {
                    for (var j = 0; j < mutation.addedNodes.length; j++) {
                        if (checkForThankYou(mutation.addedNodes[j])) return;
                    }
                }
                if (mutation.type === 'characterData' || mutation.type === 'childList') {
                    if (checkForThankYou(mutation.target)) return;
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            observer.observe(document.body, {
                childList: true,
                subtree: true,
                characterData: true
            });

            document.addEventListener('click', function (e) {
                var btn = e.target.closest('button, input[type="submit"], .btn-submit');
                if (!btn) return;
                if (!btn.closest('#ee-form-24') && !btn.closest('.ee-form-widget')) return;
                // After ExtraaEdge finishes submit UI, thank-you usually appears shortly
                var tries = 0;
                var timer = setInterval(function () {
                    tries += 1;
                    if (checkForThankYou(document.body) || tries >= 20) {
                        clearInterval(timer);
                    }
                }, 250);
            }, true);
        });
    })();
</script>