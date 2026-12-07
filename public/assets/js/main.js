// زر القائمة بالموبايل
const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

if (menuButton && mainNav) {
  menuButton.addEventListener('click', function () {
    const isOpen = mainNav.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', isOpen);
  });
}

const toast = document.getElementById('toast');
let toastTimer;

function showToast(message, isError) {
  if (!toast) {
    return;
  }

  toast.textContent = message;
  toast.classList.toggle('toast--error', isError === true);
  toast.hidden = false;

  clearTimeout(toastTimer);
  toastTimer = setTimeout(function () {
    toast.hidden = true;
  }, 3000);
}

if (toast && toast.dataset.message) {
  showToast(toast.dataset.message, toast.classList.contains('toast--error'));
}

const soonButtons = document.querySelectorAll('.js-soon');

soonButtons.forEach(function (button) {
  button.addEventListener('click', function (event) {
    event.preventDefault();
    showToast(button.dataset.message);
  });
});

const confirmForms = document.querySelectorAll('.js-confirm');

confirmForms.forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });
});

document.querySelectorAll('.js-auto-submit').forEach(function (field) {
  field.addEventListener('change', function () {
    field.form.submit();
  });
});

const favButtons = document.querySelectorAll('.js-fav');

favButtons.forEach(function (button) {
  button.addEventListener('click', function () {
    button.classList.toggle('is-active');
  });
});
