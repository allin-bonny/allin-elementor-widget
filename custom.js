document.addEventListener("DOMContentLoaded", function () {
    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach((item) => {
        const question = item.querySelector(".faq-question");
        const answer = item.querySelector(".faq-answer");
        const icon = item.querySelector(".faq-icon");

        question.addEventListener("click", function () {
            // Close all other FAQs
            document.querySelectorAll(".faq-answer").forEach((el) => {
                if (el !== answer) {
                    el.classList.remove("active");
                    el.style.maxHeight = null;
                }
            });

            document.querySelectorAll(".faq-question").forEach((el) => {
                if (el !== question) {
                    el.classList.remove("active");
                    el.querySelector(".faq-icon").className = "faq-icon " + icon.classList[0];
                }
            });

            // Toggle current FAQ
            const isActive = answer.classList.contains("active");
            answer.classList.toggle("active", !isActive);
            question.classList.toggle("active", !isActive);

            if (!isActive) {
                answer.style.maxHeight = answer.scrollHeight + "px";
                icon.className = "faq-icon fas fa-minus";
            } else {
                answer.style.maxHeight = null;
                icon.className = "faq-icon fas fa-plus";
            }
        });
    });
});
