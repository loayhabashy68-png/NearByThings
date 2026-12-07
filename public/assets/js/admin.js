// القائمة الجانبية بالموبايل
const sidebar = document.getElementById('admin-sidebar');
const sidebarToggle = document.querySelector('.admin-topbar .menu-toggle');

sidebarToggle.addEventListener('click', function () {
  const isOpen = sidebar.classList.toggle('is-open');
  sidebarToggle.setAttribute('aria-expanded', isOpen);
});

function openModal(button) {
  const modal = document.getElementById(button.dataset.modal);
  const form = modal.querySelector('form');

  if (button.dataset.action) {
    form.action = button.dataset.action;

    const actionInput = form.querySelector('input[name="_action"]');
    if (actionInput) {
      actionInput.value = button.dataset.action;
    }
  }

  const methodInput = form.querySelector('input[name="_method"]');
  if (methodInput) {
    methodInput.value = button.dataset.method || 'POST';
  }

  // عنوان النافذة
  const title = modal.querySelector('.js-modal-title');
  if (title && button.dataset.title) {
    title.textContent = button.dataset.title;
  }

  // تعبئة الحقول
  Object.keys(button.dataset).forEach(function (key) {
    if (!key.startsWith('field')) {
      return;
    }

    const name = key.replace('field', '').replace(/^./, function (letter) {
      return letter.toLowerCase();
    }).replace(/[A-Z]/g, function (letter) {
      return '_' + letter.toLowerCase();
    });
    const value = button.dataset[key];

    form.querySelectorAll('[name="' + name + '"]').forEach(function (field) {
      if (field.type === 'radio') {
        field.checked = field.value === value;
      } else {
        field.value = value;
      }
    });
  });

  Object.keys(button.dataset).forEach(function (key) {
    if (!key.startsWith('text')) {
      return;
    }

    const target = modal.querySelector('.js-' + key.replace(/[A-Z]/g, function (letter) {
      return '-' + letter.toLowerCase();
    }));
    if (target) {
      target.textContent = button.dataset[key];
    }
  });

  modal.classList.add('is-open');
}

document.querySelectorAll('.js-open-modal').forEach(function (button) {
  button.addEventListener('click', function () {
    openModal(button);
  });
});

document.querySelectorAll('.js-close-modal').forEach(function (button) {
  button.addEventListener('click', function () {
    button.closest('.modal').classList.remove('is-open');
  });
});

const modalWithErrors = document.querySelector('.modal[data-open="true"]');
if (modalWithErrors) {
  modalWithErrors.classList.add('is-open');
}
