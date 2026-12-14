$(function () {
  const $form = $("#registration-form");
  const $address = $("#address");
  const $addressCount = $("#address-count");
  const $status = $("#form-status");

  $address.on("input", function () {
    $addressCount.text(this.value.length);
  });

  $form.on("reset", function () {
    $status.text("");
    window.setTimeout(function () {
      $addressCount.text("0");
    }, 0);
  });

  $form.on("submit", function () {
    $status.text("Submitting your registration...");
  });
});
