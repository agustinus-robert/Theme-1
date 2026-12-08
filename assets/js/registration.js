document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("registrationForm");

  if (!form) {
    return;
  }

  const steps = document.querySelectorAll(".registration-step");
  const indicators = document.querySelectorAll(".step-indicator");
  const progress = document.getElementById("registrationProgress");
  const stepText = document.getElementById("stepText");
  const percentageText = document.getElementById("stepPercentage");
  const prevButton = document.getElementById("prevButton");
  const nextButton = document.getElementById("nextButton");
  const submitButton = document.getElementById("submitButton");

  let currentStep = 1;
  const totalSteps = 3;

  function updateStep() {
    steps.forEach(function (step) {
      step.classList.toggle(
        "d-none",
        Number(step.dataset.step) !== currentStep,
      );
    });

    indicators.forEach(function (indicator) {
      const step = Number(indicator.dataset.stepIndicator);

      indicator.classList.toggle("active", step === currentStep);
      indicator.classList.toggle("completed", step < currentStep);
    });

    const percentage = Math.round((currentStep / totalSteps) * 100);

    progress.style.width = percentage + "%";
    progress.setAttribute("aria-valuenow", percentage);

    stepText.textContent = "Langkah " + currentStep + " dari " + totalSteps;
    percentageText.textContent = percentage + "%";

    prevButton.disabled = currentStep === 1;
    nextButton.classList.toggle("d-none", currentStep === totalSteps);
    submitButton.classList.toggle("d-none", currentStep !== totalSteps);
  }

  function updateSummary() {
    document.getElementById("summaryName").textContent =
      form.elements.name.value || "-";
    document.getElementById("summaryEmail").textContent =
      form.elements.email.value || "-";
    document.getElementById("summaryCompany").textContent =
      form.elements.company.value || "-";
    document.getElementById("summaryParticipants").textContent =
      form.elements.total_participants.value || "-";
    document.getElementById("summaryMethod").textContent =
      form.elements.training_method.value || "-";
    document.getElementById("summaryDate").textContent =
      form.elements.training_date.value || "-";
  }

  function validateCurrentStep() {
    const currentFields = steps[currentStep - 1].querySelectorAll(
      "input, select, textarea",
    );

    for (const field of currentFields) {
      if (!field.checkValidity()) {
        field.reportValidity();
        return false;
      }
    }

    return true;
  }

  nextButton.addEventListener("click", function () {
    if (!validateCurrentStep()) {
      return;
    }

    if (currentStep < totalSteps) {
      currentStep++;

      if (currentStep === 3) {
        updateSummary();
      }

      updateStep();
    }
  });

  prevButton.addEventListener("click", function () {
    if (currentStep > 1) {
      currentStep--;
      updateStep();
    }
  });

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!validateCurrentStep()) {
      return;
    }

    const agreement = document.getElementById("agreement");

    if (!agreement.checked) {
      agreement.reportValidity();
      return;
    }

    const formData = Object.fromEntries(new FormData(form).entries());

    console.log(formData);

    if (typeof toastr !== "undefined") {
      toastr.success(
        "Pendaftaran pelatihan berhasil dikirim.",
        "Pendaftaran Berhasil",
      );
    }

    form.reset();
    currentStep = 1;
    updateStep();
  });

  updateStep();
});
