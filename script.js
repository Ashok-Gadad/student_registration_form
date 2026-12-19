// Wait until the HTML document is completely loaded
$(document).ready(function () {

    // Phone number: allow only digits
    $("#phone").on("input", function () {

        this.value = this.value.replace(/\D/g, "").slice(0, 10);

    });


    // PIN code: allow only digits
    $("#pincode").on("input", function () {

        this.value = this.value.replace(/\D/g, "").slice(0, 6);

    });


    // Form submission validation
    $("#registrationForm").on("submit", function (event) {

        let fullName = $("#fullName").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let dob = $("#dob").val();
        let gender = $("#gender").val();

        let college = $("#college").val().trim();
        let course = $("#course").val();
        let branch = $("#branch").val().trim();
        let semester = $("#semester").val();

        let address = $("#address").val().trim();
        let city = $("#city").val().trim();
        let state = $("#state").val().trim();
        let pincode = $("#pincode").val().trim();

        let declaration = $("#declaration").is(":checked");


        // Check empty fields
        if (
            fullName === "" ||
            email === "" ||
            phone === "" ||
            dob === "" ||
            gender === "" ||
            college === "" ||
            course === "" ||
            branch === "" ||
            semester === "" ||
            address === "" ||
            city === "" ||
            state === "" ||
            pincode === ""
        ) {

            event.preventDefault();

            alert("Please fill in all required fields.");

            return;
        }


        // Check email format
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {

            event.preventDefault();

            alert("Please enter a valid email address.");

            return;
        }


        // Check phone number
        if (!/^[0-9]{10}$/.test(phone)) {

            event.preventDefault();

            alert("Please enter a valid 10-digit phone number.");

            return;
        }


        // Check PIN code
        if (!/^[0-9]{6}$/.test(pincode)) {

            event.preventDefault();

            alert("Please enter a valid 6-digit PIN code.");

            return;
        }


        // Check declaration
        if (!declaration) {

            event.preventDefault();

            alert("Please accept the declaration before submitting.");

            return;
        }


        // If all conditions are satisfied
        alert("Form validated successfully! Submitting your registration.");

    });


    // Reset form message
    $("#registrationForm").on("reset", function () {

        setTimeout(function () {

            alert("Form has been reset.");

        }, 10);

    });

});