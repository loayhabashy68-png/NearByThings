const loginForm = document.getElementById('login-form');
const emailInput = document.getElementById('login-email');
const passwordInput = document.getElementById('login-password');

loginForm.addEventListener('submit', function (event) {
  let isValid = true;

  if (!emailInput.value.includes('@')) {
    showError(emailInput, 'أدخل بريداً إلكترونياً صحيحاً');
    isValid = false;
  }

  if (passwordInput.value.length < 8) {
    showError(passwordInput, 'كلمة المرور 8 أحرف على الأقل');
    isValid = false;
  }

  if (!isValid) {
    event.preventDefault();
  }
});
