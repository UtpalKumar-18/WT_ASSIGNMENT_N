$(function () {
  const $form = $("#applicationForm");
  if (!$form.length) return;

  const patterns = {
    full_name: /^[\p{L} ]{3,50}$/u,
    usn: /^1BI\d{2}(CS|IS|EC|EE|ME|CV)\d{3}$/,
    mobile: /^[6-9]\d{9}$/
  };

  function showError($field, message) {
    $field.addClass("invalid").removeClass("valid");
    $field.closest(".field").find(".error").first().text(message);
  }
  function clearError($field) {
    $field.removeClass("invalid");
    $field.closest(".field").find(".error").first().text("");
  }
  function validateField($field) {
    const name = $field.attr("name");
    const value = $.trim($field.val() || "");
    let error = "";

    if ($field.prop("required") && !value) error = "This field is required.";
    else if (name === "full_name" && !patterns.full_name.test(value)) error = "Use 3–50 letters and spaces only.";
    else if (name === "usn" && !patterns.usn.test(value.toUpperCase())) error = "Use a valid USN, e.g. 1BI24CS233.";
    else if (name === "email" && (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || value.length > 254)) error = "Enter a valid email address.";
    else if (name === "mobile" && !patterns.mobile.test(value)) error = "Enter 10 digits, starting with 6–9.";
    else if (name === "dob" && value && (value > new Date().toISOString().slice(0,10) || value < "1900-01-01")) error = "Enter a valid date that is not in the future.";
    else if (name === "address" && (value.length < 10 || value.length > 200 || /<\s*script/i.test(value))) error = "Address must be 10–200 characters.";
    else if (name === "college" && (value.length < 3 || value.length > 100)) error = "College name must be 3–100 characters.";
    else if (["tenth","puc"].includes(name) && (!/^\d{1,3}(\.\d{1,2})?$/.test(value) || Number(value) < 0 || Number(value) > 100)) error = "Enter a value from 0 to 100 (up to 2 decimals).";
    else if (name === "cgpa" && (!/^\d{1,2}(\.\d{1,2})?$/.test(value) || Number(value) < 0 || Number(value) > 10)) error = "Enter a value from 0 to 10 (up to 2 decimals).";
    else if (name === "reason" && (value.length < 20 || value.length > 500 || /<\s*script/i.test(value))) error = "Enter 20–500 characters without script tags.";

    if (error) { showError($field, error); return false; }
    clearError($field);
    if (value) $field.addClass("valid");
    return true;
  }

  $("#usn").on("input", function () { this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, "").slice(0,10); });
  $("#mobile").on("input", function () { this.value = this.value.replace(/\D/g, "").slice(0,10); });
  $("#full_name").on("input", function () { this.value = this.value.replace(/[^\p{L} ]/gu, "").slice(0,50); });
  $("#reason").on("input", function () { $("#reasonCount").text(this.value.length + " / 500"); });
  $("#reason").trigger("input");

  $form.find("input:not([type=radio]):not([type=checkbox]), select, textarea").on("blur change", function () {
    if (this.name !== "skills") validateField($(this));
  });

  $form.on("submit", function (event) {
    let valid = true;
    $form.find("input[required], select[required], textarea[required]").each(function () {
      if (!validateField($(this))) valid = false;
    });

    const gender = $('input[name="gender"]:checked').val();
    const $genderError = $('input[name="gender"]').closest(".field").find(".error");
    if (!gender) { $genderError.text("Select a gender."); valid = false; } else $genderError.text("");

    const skillCount = $('input[name="skills[]"]:checked').length;
    const $skillsError = $('input[name="skills[]"]').closest(".field").find(".error");
    if (!skillCount) { $skillsError.text("Select at least one technical skill."); valid = false; } else $skillsError.text("");

    const $declaration = $("#declaration");
    const $declarationError = $declaration.closest(".declaration-card").find(".error");
    if (!$declaration.is(":checked")) { $declarationError.text("You must accept the declaration."); valid = false; } else $declarationError.text("");

    if (!valid) {
      event.preventDefault();
      const $first = $(".invalid").first();
      if ($first.length) $("html, body").animate({scrollTop: $first.offset().top - 110}, 250);
    }
  });
});
