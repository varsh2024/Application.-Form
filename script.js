$(document).ready(function () {
  $("#registrationForm").on("submit", function (event) {
    const phone = $("#phone").val().trim();
    const message = $("#formMessage");

    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      message.text("Please enter a valid 10-digit mobile number.");
      $("#phone").focus();
      return;
    }

    if (!$("#declaration").is(":checked")) {
      event.preventDefault();
      message.text("Please accept the declaration before submitting.");
      return;
    }

    message.text("Submitting your application...");
  });

  $("#phone").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    $("#formMessage").text("");
  });
});
