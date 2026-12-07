function openRequestModal(button) {
  const modal = document.getElementById(button.dataset.modal);
  const form = modal.querySelector('form');

  if (form && button.dataset.action) {
    form.action = button.dataset.action;

    const actionInput = form.querySelector('input[name="_action"]');
    if (actionInput) {
      actionInput.value = button.dataset.action;
    }
  }

  Object.keys(button.dataset).forEach(function (key) {
    if (!key.startsWith('text')) {
      return;
    }

    const className = '.js-' + key.replace(/[A-Z]/g, function (letter) {
      return '-' + letter.toLowerCase();
    });

    modal.querySelectorAll(className).forEach(function (element) {
      element.textContent = button.dataset[key];
    });
  });

  modal.classList.add('is-open');
}

document.querySelectorAll('.js-open-modal').forEach(function (button) {
  button.addEventListener('click', function () {
    openRequestModal(button);
  });
});

document.querySelectorAll('.js-close-modal').forEach(function (button) {
  button.addEventListener('click', function () {
    button.closest('.modal').classList.remove('is-open');
  });
});

document.querySelectorAll('.modal[data-open="true"]').forEach(function (modal) {
  modal.classList.add('is-open');
});
