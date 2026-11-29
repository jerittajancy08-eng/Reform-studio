document.addEventListener("DOMContentLoaded", function () {

    /* =================================
       1. SCROLL REVEAL ANIMATIONS
    ================================= */

    function initScrollAnimations() {

        const elements = document.querySelectorAll(".reveal");

        if (!("IntersectionObserver" in window)) {
            elements.forEach(element => element.classList.add("visible"));
            return;
        }

        const observer = new IntersectionObserver((entries, observer) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.15
        });

        elements.forEach(element => observer.observe(element));
    }


    /* =================================
       2. FAQ ACCORDION
    ================================= */

    function initFAQ() {

        const faqItems = document.querySelectorAll(".reform-faq-item");

        faqItems.forEach(item => {

            const button = item.querySelector(".reform-faq-question");
            const answer = item.querySelector(".reform-faq-answer");

            if (!button || !answer) return;

            button.addEventListener("click", function () {

                const isCurrentlyOpen =
                    button.getAttribute("aria-expanded") === "true";

                // Close all FAQ items.
                faqItems.forEach(otherItem => {

                    const otherButton =
                        otherItem.querySelector(".reform-faq-question");

                    const otherAnswer =
                        otherItem.querySelector(".reform-faq-answer");

                    if (!otherButton || !otherAnswer) return;

                    otherButton.setAttribute("aria-expanded", "false");
                    otherAnswer.hidden = true;
                    otherItem.classList.remove("active");

                });

                // Open the selected item if it was previously closed.
                if (!isCurrentlyOpen) {

                    button.setAttribute("aria-expanded", "true");
                    answer.hidden = false;
                    item.classList.add("active");

                }

            });

        });

    }


    /* =================================
       3. ACCESSIBLE MODAL
    ================================= */

    function initModal() {

        const modal = document.getElementById("reformModal");

        if (!modal) return;

        const openButton = document.querySelector("[data-modal-open]");
        const closeButton = modal.querySelector("[data-modal-close]");
        const form = document.getElementById("reformEnquiryForm");
        const status = document.getElementById("reformFormStatus");

        let previousFocus = null;


        // Open modal.
        function openModal() {

            previousFocus = document.activeElement;

            modal.showModal();

            if (closeButton) {
                closeButton.focus();
            }

        }


        // Close modal.
        function closeModal() {

            if (modal.open) {
                modal.close();
            }

        }


        // Restore focus after the modal closes.
        function restoreFocus() {

            if (previousFocus && previousFocus.isConnected) {
                previousFocus.focus();
            }

            previousFocus = null;

        }


        if (openButton) {
            openButton.addEventListener("click", openModal);
        }


        if (closeButton) {
            closeButton.addEventListener("click", closeModal);
        }


        // Close when clicking the backdrop.
        modal.addEventListener("click", function (event) {

            if (event.target === modal) {
                closeModal();
            }

        });


        // Restore focus after closing, including with Escape.
        modal.addEventListener("close", restoreFocus);


        // Keep keyboard focus inside the modal.
        modal.addEventListener("keydown", function (event) {

            if (event.key !== "Tab") return;

            const focusableElements = modal.querySelectorAll(
                'button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])'
            );

            const visibleElements = Array.from(focusableElements).filter(
                element => element.getClientRects().length > 0
            );

            if (visibleElements.length === 0) return;

            const firstElement = visibleElements[0];
            const lastElement = visibleElements[visibleElements.length - 1];

            if (
                event.shiftKey &&
                document.activeElement === firstElement
            ) {

                event.preventDefault();
                lastElement.focus();

            }

            else if (
                !event.shiftKey &&
                document.activeElement === lastElement
            ) {

                event.preventDefault();
                firstElement.focus();

            }

        });


        // Front-end demo form: no email is sent.
        if (form) {

            form.addEventListener("submit", function (event) {

                event.preventDefault();

                if (!form.reportValidity()) return;

                if (status) {
                    status.textContent =
                        "Thank you! Your enquiry has been recorded for this demo.";
                }

                form.reset();

            });

        }

    }


    /* =================================
       INITIALIZE ALL INTERACTIONS
    ================================= */

    initScrollAnimations();
    initFAQ();
    initModal();

});