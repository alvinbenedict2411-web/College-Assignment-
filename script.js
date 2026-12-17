$(document).ready(function () {

    const $form = $("#regForm");
    const $alert = $("#formAlert");
    const $alertText = $("#formAlertText");
    const $progressCount = $("#progressCount");
    const $progressFill = $("#progressFill");
    const $notes = $("#notes");
    const $notesCount = $("#notesCount");
    const $stepItems = $(".step-item");

    const requiredTextFields = [
        "first_name",
        "last_name",
        "usn",
        "dob",
        "email",
        "mobile",
        "address",
        "city",
        "state",
        "postal_code",
        "country",
        "course",
        "semester",
        "qualification"
    ];

    function updateProgress() {
        let completed = 0;

        requiredTextFields.forEach(function (fieldName) {
            const $el = $form.find(`[name="${fieldName}"]`);
            if ($el.length && $el.val().trim() !== "") {
                completed++;
            }
        });

        if ($form.find('input[name="gender"]:checked').length > 0) {
            completed++;
        }

        const total = requiredTextFields.length + 1;
        const pct = Math.round((completed / total) * 100);
        $progressCount.text(`${completed} of ${total}`);
        $progressFill.css("width", `${pct}%`);
    }

    function setActiveStep(sectionId) {
        if (!sectionId) return;
        $stepItems.removeClass("is-active");
        $stepItems.filter(`[data-step="${sectionId}"]`).addClass("is-active");
    }

    function setFieldError(fieldName, isError, message) {
        const $field = $(`[data-field="${fieldName}"]`);
        if (isError) {
            $field.addClass("has-error");
            if (message) {
                $field.find(".error-text").text(message);
            }
        } else {
            $field.removeClass("has-error");
        }
    }

    // Highlight active step in left rail when focusing inputs or clicking step links
    $form.on("focusin", "input, select, textarea", function () {
        const sectionId = $(this).closest(".form-section").attr("id");
        setActiveStep(sectionId);
    });

    $stepItems.on("click", function () {
        setActiveStep($(this).data("step"));
    });

    // Auto-uppercase USN
    $("#usn").on("input", function () {
        this.value = this.value.toUpperCase();
    });

    // Keep mobile number strictly digits (max 10)
    $("#mobile").on("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });

    // Live character counter for notes
    $notes.on("input", function () {
        $notesCount.text(`${this.value.length} / 400`);
    });

    // Clear error on input/change and update progress
    $form.on("input change", "input, select, textarea", function () {
        const name = $(this).attr("name");
        if (name) {
            setFieldError(name, false);
        }
        $alert.removeClass("is-visible");
        updateProgress();
    });

    // Reset form state cleanly
    $form.on("reset", function () {
        setTimeout(function () {
            $("[data-field]").removeClass("has-error");
            $alert.removeClass("is-visible");
            $notesCount.text("0 / 400");
            setActiveStep("section-personal");
            updateProgress();
        }, 0);
    });

    $form.on("submit", function (event) {
        let firstInvalid = null;
        let errorCount = 0;

        const firstName = $("#firstName").val().trim();
        const lastName = $("#lastName").val().trim();
        const usn = $("#usn").val().trim();
        const dob = $("#dob").val().trim();
        const gender = $form.find('input[name="gender"]:checked').val() || "";
        const email = $("#email").val().trim();
        const mobile = $("#mobile").val().trim();
        const address = $("#address").val().trim();
        const city = $("#city").val().trim();
        const state = $("#state").val().trim();
        const postalCode = $("#postalCode").val().trim();
        const country = $("#country").val().trim();
        const course = $("#course").val().trim();
        const semester = $("#semester").val().trim();
        const qualification = $("#qualification").val().trim();
        const declaration = $("#declaration").is(":checked");

        const checks = [
            { field: "first_name", valid: firstName !== "", msg: "Enter your first name." },
            { field: "last_name", valid: lastName !== "", msg: "Enter your last name." },
            { field: "usn", valid: usn !== "", msg: "Enter your USN." },
            { field: "dob", valid: dob !== "", msg: "Select your date of birth." },
            { field: "gender", valid: gender !== "", msg: "Select a gender option." },
            {
                field: "email",
                valid: /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email),
                msg: email === "" ? "Enter your email address." : "Enter a valid email address."
            },
            {
                field: "mobile",
                valid: /^[0-9]{10}$/.test(mobile),
                msg: mobile === "" ? "Enter your mobile number." : "Enter a valid 10-digit mobile number."
            },
            { field: "address", valid: address !== "", msg: "Enter your street address." },
            { field: "city", valid: city !== "", msg: "Enter your city." },
            { field: "state", valid: state !== "", msg: "Enter your state or province." },
            { field: "postal_code", valid: postalCode !== "", msg: "Enter your PIN / postal code." },
            { field: "country", valid: country !== "", msg: "Select your country." },
            { field: "course", valid: course !== "", msg: "Select your course." },
            { field: "semester", valid: semester !== "", msg: "Select your semester." },
            { field: "qualification", valid: qualification !== "", msg: "Select your highest qualification." },
            { field: "declaration", valid: declaration, msg: "Please confirm the declaration before submitting." }
        ];

        checks.forEach(function (item) {
            if (!item.valid) {
                setFieldError(item.field, true, item.msg);
                errorCount++;
                if (!firstInvalid) {
                    firstInvalid = item.field;
                }
            } else {
                setFieldError(item.field, false);
            }
        });

        if (errorCount > 0) {
            event.preventDefault();
            $alertText.text(
                errorCount === 1
                    ? "1 required field needs attention before submitting."
                    : `${errorCount} required fields need attention before submitting.`
            );
            $alert.addClass("is-visible");

            if (firstInvalid) {
                const $target = $form.find(`[name="${firstInvalid}"]`).first();
                if ($target.length) {
                    $target.trigger("focus");
                }
            }
        }
    });

    updateProgress();
});
