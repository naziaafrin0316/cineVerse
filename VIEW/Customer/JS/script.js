
document.addEventListener("DOMContentLoaded", function () {

    // MESSAGE ELEMENT
    let message = document.getElementById("message");


    // 1. CUSTOMER REGISTRATION

    let registrationForm = document.getElementById("fullname")?.form;

    if (registrationForm) {

        registrationForm.addEventListener("submit", function (event) {

            let name = document.getElementById("fullname").value.trim();
            let phone = document.getElementById("phone").value.trim();
            let password = document.getElementById("password").value;

            if (!/^[A-Za-z ]+$/.test(name)) {
                message.innerHTML = "Please enter a valid name.";
                event.preventDefault();
                return;
            }

            if (!/^[0-9]{11}$/.test(phone)) {
                message.innerHTML = "Phone number must be exactly 11 digits.";
                event.preventDefault();
                return;
            }

            if (password.length < 6) {
                message.innerHTML = "Password must be at least 6 characters.";
                event.preventDefault();
                return;
            }

        });
    }


    // 2. TIME SLOT VALIDATION

    let timeInput = document.querySelector('input[name="time"]');

    if (timeInput) {

        let timeForm = timeInput.form;

        timeForm.addEventListener("submit", function (event) {

            let selectedTime = document.querySelector(
                'input[name="time"]:checked'
            );

            if (!selectedTime) {
                message.innerHTML = "Please select a show time.";
                event.preventDefault();
            }

        });
    }


    // 3. VENUE VALIDATION

    let venueInput = document.querySelector('input[name="venue"]');

    if (venueInput) {

        let venueForm = venueInput.form;

        venueForm.addEventListener("submit", function (event) {

            let selectedVenue = document.querySelector(
                'input[name="venue"]:checked'
            );

            if (!selectedVenue) {
                message.innerHTML = "Please select a cinema venue.";
                event.preventDefault();
            }

        });
    }


    // 4. SEAT VALIDATION

    let seatInput = document.querySelector('input[name="seat"]');

    if (seatInput) {

        let seatForm = seatInput.form;

        seatForm.addEventListener("submit", function (event) {

            let selectedSeats = document.querySelectorAll(
                'input[name="seat"]:checked'
            );

            if (selectedSeats.length === 0) {
                message.innerHTML = "Please select at least one seat.";
                event.preventDefault();
            }

        });
    }


    // 5. PAYMENT VALIDATION

    let paymentInput = document.querySelector(
        'input[name="customer_name"]'
    );

    if (paymentInput) {

        let paymentForm = paymentInput.form;

        paymentForm.addEventListener("submit", function (event) {

            let name = document.querySelector(
                'input[name="customer_name"]'
            ).value.trim();

            let email = document.querySelector(
                'input[name="email"]'
            ).value.trim();

            let phone = document.querySelector(
                'input[name="phone"]'
            ).value.trim();

            let method = document.querySelector(
                'input[name="payment_method"]:checked'
            );


            if (name === "") {
                message.innerHTML = "Please enter your name.";
                event.preventDefault();
                return;
            }

            if (email === "") {
                message.innerHTML = "Please enter your email.";
                event.preventDefault();
                return;
            }

            if (!/^[0-9]{11}$/.test(phone)) {
                message.innerHTML = "Enter a valid 11-digit phone number.";
                event.preventDefault();
                return;
            }

            if (!method) {
                message.innerHTML = "Please select a payment method.";
                event.preventDefault();
                return;
            }


            // BKASH VALIDATION

            if (method.value === "bKash") {

                let number = document.querySelector(
                    'input[name="bkash_number"]'
                ).value.trim();

                let reference = document.querySelector(
                    'input[name="bkash_reference"]'
                ).value.trim();

                if (!/^[0-9]{11}$/.test(number)) {
                    message.innerHTML = "Enter a valid bKash number.";
                    event.preventDefault();
                    return;
                }

                if (reference === "") {
                    message.innerHTML = "Enter bKash transaction reference.";
                    event.preventDefault();
                    return;
                }
            }


            // NAGAD VALIDATION

            if (method.value === "Nagad") {

                let number = document.querySelector(
                    'input[name="nagad_number"]'
                ).value.trim();

                let reference = document.querySelector(
                    'input[name="nagad_reference"]'
                ).value.trim();

                if (!/^[0-9]{11}$/.test(number)) {
                    message.innerHTML = "Enter a valid Nagad number.";
                    event.preventDefault();
                    return;
                }

                if (reference === "") {
                    message.innerHTML = "Enter Nagad transaction reference.";
                    event.preventDefault();
                    return;
                }
            }


            // CARD VALIDATION

            if (method.value === "Card") {

                let cardName = document.querySelector(
                    'input[name="cardholder_name"]'
                ).value.trim();

                let cardNumber = document.querySelector(
                    'input[name="card_number"]'
                ).value.trim();

                let expiry = document.querySelector(
                    'input[name="expiry_date"]'
                ).value;

                if (cardName === "") {
                    message.innerHTML = "Enter cardholder name.";
                    event.preventDefault();
                    return;
                }

                if (!/^[0-9]{16}$/.test(cardNumber)) {
                    message.innerHTML = "Card number must contain 16 digits.";
                    event.preventDefault();
                    return;
                }

                if (expiry === "") {
                    message.innerHTML = "Please select expiry date.";
                    event.preventDefault();
                    return;
                }
            }

            message.innerHTML = "Payment information submitted successfully!";

        });
    }

});
