
document.addEventListener("DOMContentLoaded", function () {

    // Get adoption form
    const adoptionForm = document.getElementById("adoptionForm");

    // Get phone input
    const phoneInput = document.getElementById("phone");

    // Get reason textarea
    const reasonInput = document.getElementById("reason");


    // Phone number validation
    if (phoneInput) {

        phoneInput.addEventListener("input", function () {

            // Allow only numbers, spaces, +, and -
            this.value = this.value.replace(/[^0-9+\-\s]/g, "");

        });

    }


    // Adoption reason character counter
    if (reasonInput) {

        const counter = document.getElementById("reasonCounter");

        reasonInput.addEventListener("input", function () {

            if (counter) {

                counter.textContent =
                    this.value.length + " characters";

            }

        });

    }


    // Adoption form validation
    if (adoptionForm) {

        adoptionForm.addEventListener("submit", function (event) {

            const petId = document.getElementById("pet_id");
            const applicantName = document.getElementById("applicant_name");
            const applicantEmail = document.getElementById("applicant_email");
            const phone = document.getElementById("phone");
            const address = document.getElementById("address");
            const reason = document.getElementById("reason");


            // Check required fields
            if (
                !petId || !petId.value ||
                !applicantName || !applicantName.value.trim() ||
                !applicantEmail || !applicantEmail.value.trim() ||
                !phone || !phone.value.trim() ||
                !address || !address.value.trim() ||
                !reason || !reason.value.trim()
            ) {

                event.preventDefault();

                alert("Please complete all required fields.");

                return;

            }


            // Validate email
            const emailPattern =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(applicantEmail.value.trim())) {

                event.preventDefault();

                alert("Please enter a valid email address.");

                applicantEmail.focus();

                return;

            }


            // Validate phone number
            const phonePattern = /^[0-9+\-\s]{7,20}$/;

            if (!phonePattern.test(phone.value.trim())) {

                event.preventDefault();

                alert("Please enter a valid phone number.");

                phone.focus();

                return;

            }


            // Confirm submission
            const confirmSubmit = confirm(
                "Are you sure you want to submit this adoption request?"
            );

            if (!confirmSubmit) {

                event.preventDefault();

            }

        });

    }


    // Confirm adoption request cancellation/navigation if needed
    const cancelButtons =
        document.querySelectorAll("[data-confirm-cancel]");

    cancelButtons.forEach(function (button) {

        button.addEventListener("click", function (event) {

            const confirmed = confirm(
                "Are you sure you want to leave this page?"
            );

            if (!confirmed) {

                event.preventDefault();

            }

        });

    });

});
