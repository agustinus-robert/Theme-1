document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("homeRegistrationForm");

  if (!form) {
    return;
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    toastr.success("Pendaftaran berhasil dikirim.", "Pendaftaran Berhasil");

    form.reset();
  });
});
