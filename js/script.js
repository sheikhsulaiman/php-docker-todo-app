// Todo App JavaScript functionality

document.addEventListener("DOMContentLoaded", function () {
  // Auto-hide alerts after 5 seconds
  const alerts = document.querySelectorAll(".alert:not(.alert-permanent)");
  alerts.forEach(function (alert) {
    setTimeout(function () {
      const bsAlert = new bootstrap.Alert(alert);
      bsAlert.close();
    }, 5000);
  });

  // Form validation enhancement
  const forms = document.querySelectorAll("form");
  forms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML =
          '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';

        // Re-enable button after 3 seconds in case of issues
        setTimeout(function () {
          submitBtn.disabled = false;
          submitBtn.innerHTML =
            submitBtn.getAttribute("data-original-text") || "Submit";
        }, 3000);
      }
    });
  });

  // Store original button text for restoration
  const submitBtns = document.querySelectorAll('button[type="submit"]');
  submitBtns.forEach(function (btn) {
    btn.setAttribute("data-original-text", btn.innerHTML);
  });

  // Confirm delete actions
  const deleteForms = document.querySelectorAll('form[onsubmit*="confirm"]');
  deleteForms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      if (
        !confirm(
          "Are you sure you want to delete this todo? This action cannot be undone."
        )
      ) {
        e.preventDefault();
        return false;
      }
    });
  });

  // Auto-focus first input field
  const firstInput = document.querySelector(
    'input[type="text"], input[type="email"], textarea'
  );
  if (firstInput) {
    firstInput.focus();
  }

  // Character counter for textarea
  const textareas = document.querySelectorAll("textarea");
  textareas.forEach(function (textarea) {
    const maxLength = textarea.getAttribute("maxlength");
    if (maxLength) {
      const counter = document.createElement("small");
      counter.className = "text-muted form-text";
      counter.textContent = `0 / ${maxLength} characters`;

      textarea.parentNode.appendChild(counter);

      textarea.addEventListener("input", function () {
        const currentLength = textarea.value.length;
        counter.textContent = `${currentLength} / ${maxLength} characters`;

        if (currentLength > maxLength * 0.9) {
          counter.className = "text-warning form-text";
        } else {
          counter.className = "text-muted form-text";
        }
      });
    }
  });

  // Enhanced form validation
  function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  const emailInputs = document.querySelectorAll('input[type="email"]');
  emailInputs.forEach(function (input) {
    input.addEventListener("blur", function () {
      if (input.value && !validateEmail(input.value)) {
        input.classList.add("is-invalid");

        // Add or update error message
        let errorMsg = input.parentNode.querySelector(".invalid-feedback");
        if (!errorMsg) {
          errorMsg = document.createElement("div");
          errorMsg.className = "invalid-feedback";
          input.parentNode.appendChild(errorMsg);
        }
        errorMsg.textContent = "Please enter a valid email address.";
      } else {
        input.classList.remove("is-invalid");
        const errorMsg = input.parentNode.querySelector(".invalid-feedback");
        if (errorMsg) {
          errorMsg.remove();
        }
      }
    });
  });

  // Password strength indicator
  const passwordInputs = document.querySelectorAll('input[type="password"]');
  passwordInputs.forEach(function (input) {
    if (input.name === "password") {
      // Only for main password field, not confirm
      const strengthMeter = document.createElement("div");
      strengthMeter.className = "password-strength mt-1";
      strengthMeter.innerHTML = `
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
                <small class="text-muted">Password strength: <span class="strength-text">Enter password</span></small>
            `;
      input.parentNode.appendChild(strengthMeter);

      const progressBar = strengthMeter.querySelector(".progress-bar");
      const strengthText = strengthMeter.querySelector(".strength-text");

      input.addEventListener("input", function () {
        const password = input.value;
        let score = 0;
        let feedback = "";

        if (password.length >= 6) score += 1;
        if (password.length >= 10) score += 1;
        if (/[a-z]/.test(password)) score += 1;
        if (/[A-Z]/.test(password)) score += 1;
        if (/[0-9]/.test(password)) score += 1;
        if (/[^A-Za-z0-9]/.test(password)) score += 1;

        const percentage = (score / 6) * 100;
        progressBar.style.width = percentage + "%";

        if (score <= 2) {
          progressBar.className = "progress-bar bg-danger";
          feedback = "Weak";
        } else if (score <= 4) {
          progressBar.className = "progress-bar bg-warning";
          feedback = "Moderate";
        } else {
          progressBar.className = "progress-bar bg-success";
          feedback = "Strong";
        }

        strengthText.textContent =
          password.length === 0 ? "Enter password" : feedback;
      });
    }
  });

  // Smooth scrolling for anchor links
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach(function (link) {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const targetId = link.getAttribute("href").substring(1);
      const targetElement = document.getElementById(targetId);
      if (targetElement) {
        targetElement.scrollIntoView({ behavior: "smooth" });
      }
    });
  });

  // Add tooltips to buttons
  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
});

// Utility functions
function showNotification(message, type = "info") {
  const alertDiv = document.createElement("div");
  alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
  alertDiv.innerHTML = `
        <i class="fas fa-${
          type === "success"
            ? "check-circle"
            : type === "error"
            ? "exclamation-circle"
            : "info-circle"
        } me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

  const container = document.querySelector(".container");
  container.insertBefore(alertDiv, container.firstChild);

  // Auto-hide after 5 seconds
  setTimeout(function () {
    const bsAlert = new bootstrap.Alert(alertDiv);
    bsAlert.close();
  }, 5000);
}
