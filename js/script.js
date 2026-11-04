/* =========================================
   1. SELECT HTML ELEMENTS
========================================= */

const menuToggle = document.getElementById("menuToggle");

const navLinks = document.getElementById("navLinks");

const navigationItems = document.querySelectorAll(
    ".nav-links a"
);

const scrollTopBtn = document.getElementById("scrollTopBtn");

const currentYear = document.getElementById("currentYear");


/* =========================================
   2. AUTOMATIC COPYRIGHT YEAR
========================================= */

if (currentYear) {
    currentYear.textContent = new Date().getFullYear();
}


/* =========================================
   3. HAMBURGER MENU
========================================= */

if (menuToggle && navLinks) {

    menuToggle.addEventListener("click", function () {

        const isOpen = navLinks.classList.toggle("active");

        menuToggle.setAttribute(
            "aria-expanded",
            String(isOpen)
        );

        menuToggle.setAttribute(
            "aria-label",
            isOpen
                ? "Close navigation menu"
                : "Open navigation menu"
        );

    });

}


/* =========================================
   4. CLOSE MENU AFTER CLICKING A LINK
========================================= */

navigationItems.forEach(function (link) {

    link.addEventListener("click", function () {

        if (navLinks && menuToggle) {

            navLinks.classList.remove("active");

            menuToggle.setAttribute(
                "aria-expanded",
                "false"
            );

            menuToggle.setAttribute(
                "aria-label",
                "Open navigation menu"
            );

        }

    });

});


/* =========================================
   5. CLOSE MENU WITH ESCAPE KEY
========================================= */

document.addEventListener("keydown", function (event) {

    if (event.key === "Escape" && navLinks && menuToggle) {

        navLinks.classList.remove("active");

        menuToggle.setAttribute(
            "aria-expanded",
            "false"
        );

        menuToggle.setAttribute(
            "aria-label",
            "Open navigation menu"
        );

        menuToggle.focus();

    }

});


/* =========================================
   6. ACTIVE NAVIGATION LINK
========================================= */

const sections = document.querySelectorAll(
    "main section[id]"
);

if ("IntersectionObserver" in window) {

    const sectionObserver = new IntersectionObserver(

        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    const sectionId = entry.target.id;

                    navigationItems.forEach(function (link) {

                        const isActive =
                            link.getAttribute("href") ===
                            "#" + sectionId;

                        if (isActive) {

                            link.classList.add("active");

                            link.setAttribute(
                                "aria-current",
                                "location"
                            );

                        } else {

                            link.classList.remove("active");

                            link.removeAttribute("aria-current");

                        }

                    });

                }

            });

        },

        {
            rootMargin: "-25% 0px -60% 0px"
        }

    );

    sections.forEach(function (section) {

        sectionObserver.observe(section);

    });

}


/* =========================================
   7. SCROLL TO TOP BUTTON
========================================= */

window.addEventListener("scroll", function () {

    if (!scrollTopBtn) return;

    if (window.scrollY > 300) {

        scrollTopBtn.classList.add("show");

    } else {

        scrollTopBtn.classList.remove("show");

    }

}, { passive: true });


/* =========================================
   8. SCROLL TO TOP ACTION
========================================= */

if (scrollTopBtn) {

    scrollTopBtn.addEventListener("click", function () {

        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });

    });

}



/* =========================================
   9. CONTACT FORM BACKEND CONNECTION
========================================= */

const contactForm = document.querySelector(
    ".contact-container form"
);

if (contactForm) {

    contactForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const formStatus = document.getElementById("formStatus");

        // Check browser-side validation
        if (!contactForm.checkValidity()) {

            contactForm.reportValidity();

            return;

        }

        // Show loading message
        formStatus.textContent = "Processing your message...";

        formStatus.style.color = "#60a5fa";

        const submitButton = contactForm.querySelector(
            'button[type="submit"]'
        );

        submitButton.disabled = true;

        try {

            // Send form information to PHP
            const response = await fetch(contactForm.action, {

                method: "POST",

                body: new FormData(contactForm),

                headers: {
                    "Accept": "application/json"
                }

            });

            // Read PHP response
            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "Something went wrong."
                );

            }

            // Display successful validation
            formStatus.textContent = result.message;

            formStatus.style.color = "#60a5fa";

            // Clear the form
            contactForm.reset();

        } catch (error) {

            formStatus.textContent =
                error.message || "Unable to process your message.";

            formStatus.style.color = "#f87171";

        } finally {

            submitButton.disabled = false;

        }

    });

}
