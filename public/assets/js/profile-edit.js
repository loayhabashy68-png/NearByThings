const editForm = document.getElementById('edit-form');
const nameInput = document.getElementById('edit-name');
const emailInput = document.getElementById('edit-email');
const phoneInput = document.getElementById('edit-phone');
const areaInput = document.getElementById('edit-area');

editForm.addEventListener('submit', function (event) {
  let isValid = true;

  if (nameInput.value.trim() === '') {
    showError(nameInput, 'أدخل اسمك الكامل');
    isValid = false;
  }

  if (!emailInput.value.includes('@')) {
    showError(emailInput, 'أدخل بريداً إلكترونياً صحيحاً');
    isValid = false;
  }

  if (!phoneInput.value.startsWith('09') || phoneInput.value.length !== 10) {
    showError(phoneInput, 'رقم الهاتف يجب أن يبدأ بـ 09 ويتكون من 10 أرقام');
    isValid = false;
  }

  if (areaInput.value.trim() === '') {
    showError(areaInput, 'أدخل منطقتك');
    isValid = false;
  }


  if (!isValid) {
    event.preventDefault();
  }
});
