document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.querySelector(".navbar");
    const backToTop = document.getElementById("backToTop");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const projectItems = document.querySelectorAll(".project-item");
    const contactForm = document.getElementById("contactForm");
    const formAlert = document.getElementById("formAlert");
    const profileCarouselElement = document.getElementById("profileCarousel");

    const handleScroll = () => {
        const isScrolled = window.scrollY > 24;
        navbar?.classList.toggle("scrolled", isScrolled);
        backToTop?.classList.toggle("show", window.scrollY > 500);
    };

    window.addEventListener("scroll", handleScroll, { passive: true });
    handleScroll();

    if (profileCarouselElement && window.bootstrap) {
        const profileCarousel = bootstrap.Carousel.getOrCreateInstance(profileCarouselElement, {
            interval: 5000,
            pause: "hover",
            touch: true,
            wrap: true,
        });
        const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

        const updateProfileCarouselMotion = () => {
            if (reducedMotion.matches || document.hidden) {
                profileCarousel.pause();
            } else {
                profileCarousel.cycle();
            }
        };

        profileCarouselElement.addEventListener("focusin", () => profileCarousel.pause());
        profileCarouselElement.addEventListener("focusout", updateProfileCarouselMotion);
        document.addEventListener("visibilitychange", updateProfileCarouselMotion);
        reducedMotion.addEventListener?.("change", updateProfileCarouselMotion);
        updateProfileCarouselMotion();
    }

    backToTop?.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    filterButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const filter = button.dataset.filter;

            filterButtons.forEach((item) => item.classList.remove("active"));
            button.classList.add("active");

            projectItems.forEach((item) => {
                const categories = item.dataset.category?.split(" ") ?? [];
                const shouldShow = filter === "all" || categories.includes(filter);
                item.classList.toggle("is-hidden", !shouldShow);
            });
        });
    });

    document.querySelectorAll("#navbarMenu .nav-link, #navbarMenu .nav-cta").forEach((link) => {
        link.addEventListener("click", () => {
            const menu = document.getElementById("navbarMenu");
            if (menu?.classList.contains("show") && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }
        });
    });

    contactForm?.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (!contactForm.checkValidity()) {
            contactForm.classList.add("was-validated");
            return;
        }

        const submitButton = contactForm.querySelector('button[type="submit"]');
        const buttonText = submitButton.querySelector(".button-text");
        const spinner = submitButton.querySelector(".spinner-border");

        submitButton.disabled = true;
        buttonText.textContent = "Sending...";
        spinner.classList.remove("d-none");
        formAlert.className = "alert d-none";

        try {
            const response = await fetch(contactForm.action, {
                method: "POST",
                body: new FormData(contactForm),
                headers: { Accept: "application/json" },
            });
            const result = await response.json();

            formAlert.textContent = result.message;
            formAlert.className = `alert ${result.success ? "alert-success" : "alert-danger"}`;

            if (result.success) {
                contactForm.reset();
                contactForm.classList.remove("was-validated");
            }
        } catch {
            formAlert.textContent = "The message could not be sent. Please try again.";
            formAlert.className = "alert alert-danger";
        } finally {
            submitButton.disabled = false;
            buttonText.textContent = "Send message";
            spinner.classList.add("d-none");
        }
    });

    const projectImageModalElement = document.getElementById("projectImageModal");
    const projectImageFull = document.getElementById("projectImageFull");
    const projectImageCaption = document.getElementById("projectImageCaption");
    const projectImageDownload = document.getElementById("projectImageDownload");

    document.querySelectorAll("[data-project-image]").forEach((button) => {
        button.addEventListener("click", () => {
            const imageSource = button.dataset.projectImage;

            if (!projectImageModalElement || !projectImageFull || !window.bootstrap) {
                window.open(imageSource, "_blank", "noopener");
                return;
            }

            projectImageFull.src = imageSource;
            projectImageFull.alt = button.dataset.projectImageAlt || "Project screenshot";
            projectImageCaption.textContent = button.dataset.projectImageCaption || "Project screenshot";
            projectImageDownload.href = imageSource;
            projectImageDownload.download = imageSource.split("/").pop();

            bootstrap.Modal.getOrCreateInstance(projectImageModalElement).show();
        });
    });
});
