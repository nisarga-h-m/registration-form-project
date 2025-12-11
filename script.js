$(document).ready(function() {
    $("#regForm").submit(function() {
        const phone = $("#phone").val().trim();
        if (phone.length != 10 || isNaN(phone)) {
            alert("Phone number must be 10 digits!");
            return false; // prevent submit
        }
        // let the form submit to submit.php
        return true;
    });
});
