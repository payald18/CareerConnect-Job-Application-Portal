$(function () {
  const $form = $("#applicationForm");

  function showError($field, message) {
    $field.closest(".field").find(".error").first().text(message);
    $field.addClass("invalid");
  }
  function clearError($field) {
    $field.closest(".field").find(".error").first().text("");
    $field.removeClass("invalid");
  }

  $form.find("input, select, textarea").on("input change", function () {
    clearError($(this));
  });

  $("#resume").on("change", function () {
    const file = this.files[0];
    const $box = $(this).closest(".upload-box");
    if (file) {
      $box.find("strong").text(file.name);
      $box.addClass("has-file");
    } else {
      $box.find("strong").text("Choose your resume");
      $box.removeClass("has-file");
    }
  });

  $form.on("submit", function (event) {
    let valid = true;
    $form.find(".error").text("");
    $form.find(".invalid").removeClass("invalid");

    $form.find("[required]").each(function () {
      const $field = $(this);
      if (this.type === "checkbox") {
        if (!this.checked) {
          $(".declaration-error").text("Please accept the declaration.");
          valid = false;
        }
      } else if (this.type === "file") {
        if (!this.files.length) {
          showError($field, "Please upload your resume.");
          valid = false;
        } else if (this.files[0].size > 2 * 1024 * 1024) {
          showError($field, "Resume must be 2 MB or smaller.");
          valid = false;
        } else if (!/\.pdf$/i.test(this.files[0].name)) {
          showError($field, "Please select a PDF file.");
          valid = false;
        }
      } else if (!$field.val().trim()) {
        showError($field, "This field is required.");
        valid = false;
      }
    });

    const email = $("#email").val().trim();
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showError($("#email"), "Enter a valid email address.");
      valid = false;
    }

    const phone = $("#phone").val().trim();
    if (phone && !/^[0-9]{10}$/.test(phone)) {
      showError($("#phone"), "Enter a 10-digit mobile number.");
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
      const $first = $form.find(".invalid").first();
      if ($first.length) $("html, body").animate({ scrollTop: $first.offset().top - 110 }, 350);
    } else {
      $("#submitBtn").prop("disabled", true).html("Submitting...");
    }
  });
});
