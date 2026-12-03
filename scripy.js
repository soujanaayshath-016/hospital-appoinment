
$(document).ready(function() {

    // Set minimum appointment date to today
    let today = new Date().toISOString().split("T")[0];
    $("#date").attr("min", today);

    // Form validation
    $("#appointmentForm").on("submit", function(event) {

        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10 digit phone number.");
            event.preventDefault();
            return;
        }

        alert("Your appointment form is being submitted!");
    });

});
