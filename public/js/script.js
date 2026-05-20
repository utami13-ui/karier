document.addEventListener("DOMContentLoaded", function () {
    const surveiForm = document.getElementById("surveiForm");
    if (surveiForm) {
        const totalQuestions = 32;
        let answeredCount = 0;
        const progressFill = document.getElementById("progressFill");
        const progressText = document.getElementById("progressText");
        const submitBtn = document.getElementById("submitBtn");

        function updateProgress() {
            const percent = (answeredCount / totalQuestions) * 100;
            if (progressFill) progressFill.style.width = percent + "%";
            if (progressText)
                progressText.innerText =
                    answeredCount +
                    " dari " +
                    totalQuestions +
                    " pertanyaan terjawab";
            if (submitBtn) {
                submitBtn.disabled = !(answeredCount === totalQuestions);
                submitBtn.style.opacity =
                    answeredCount === totalQuestions ? "1" : "0.5";
                submitBtn.style.cursor =
                    answeredCount === totalQuestions
                        ? "pointer"
                        : "not-allowed";
            }
        }

        document.querySelectorAll(".option-btn").forEach((btn) => {
            btn.addEventListener("click", function (e) {
                const radio = this.querySelector("input");
                const card = this.closest(".question-card");
                const val = this.getAttribute("data-value");
                if (card) {
                    card.querySelectorAll(".option-btn").forEach((opt) =>
                        opt.classList.remove(
                            "selected-tidak",
                            "selected-ragu",
                            "selected-ya",
                        ),
                    );
                }
                if (val == "1") this.classList.add("selected-tidak");
                else if (val == "2") this.classList.add("selected-ragu");
                else if (val == "3") this.classList.add("selected-ya");
                if (radio) radio.checked = true;
                answeredCount = document.querySelectorAll(
                    'input[type="radio"]:checked',
                ).length;
                updateProgress();
            });
        });

        answeredCount = document.querySelectorAll(
            'input[type="radio"]:checked',
        ).length;
        updateProgress();
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: "smooth" });
            }
        });
    });
});
