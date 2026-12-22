const tabButtons = document.querySelectorAll(".tab-btn");
const panels = {
  login: document.getElementById("login-panel"),
  register: document.getElementById("register-panel"),
};

tabButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const target = btn.dataset.tab;
    tabButtons.forEach((b) => {
      b.classList.toggle("active", b === btn);
      b.setAttribute("aria-selected", String(b === btn));
    });
    Object.entries(panels).forEach(([key, panel]) => {
      panel.classList.toggle("active", key === target);
    });
  });
});

function setFieldError(input, errorEl, message) {
  errorEl.textContent = message;
  input.classList.toggle("input-error", Boolean(message));
}

const loginForm = document.getElementById("login-form");
loginForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const username = document.getElementById("login-username");
  const password = document.getElementById("login-password");
  const usernameErr = document.getElementById("login-username-error");
  const passwordErr = document.getElementById("login-password-error");
  const status = document.getElementById("login-status");

  let valid = true;

  if (!username.value.trim()) {
    setFieldError(username, usernameErr, "Username or email is required.");
    valid = false;
  } else {
    setFieldError(username, usernameErr, "");
  }

  if (!password.value.trim()) {
    setFieldError(password, passwordErr, "Password is required.");
    valid = false;
  } else {
    setFieldError(password, passwordErr, "");
  }

  if (!valid) {
    status.textContent = "Please fix the errors above.";
    status.className = "form-status error";
    return;
  }

  status.textContent = "Login form is valid! Redirecting...";
  status.className = "form-status success";
  window.location.href = "home.html";
});

const registerForm = document.getElementById("register-form");
registerForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const username = document.getElementById("register-username");
  const password = document.getElementById("register-password");
  const confirmPassword = document.getElementById("register-confirm-password");
  const usernameErr = document.getElementById("register-username-error");
  const passwordErr = document.getElementById("register-password-error");
  const confirmErr = document.getElementById("register-confirm-password-error");
  const status = document.getElementById("register-status");

  let valid = true;

  if (!username.value.trim()) {
    setFieldError(username, usernameErr, "Username or email is required.");
    valid = false;
  } else {
    setFieldError(username, usernameErr, "");
  }

  if (!password.value.trim()) {
    setFieldError(password, passwordErr, "Password is required.");
    valid = false;
  } else {
    setFieldError(password, passwordErr, "");
  }

  if (!confirmPassword.value.trim()) {
    setFieldError(confirmPassword, confirmErr, "Please confirm your password.");
    valid = false;
  } else if (password.value !== confirmPassword.value) {
    setFieldError(confirmPassword, confirmErr, "Passwords do not match.");
    valid = false;
  } else {
    setFieldError(confirmPassword, confirmErr, "");
  }

  if (!valid) {
    status.textContent = "Please fix the errors above.";
    status.className = "form-status error";
    return;
  }

  status.textContent = "Registration form is valid!";
  status.className = "form-status success";
});
