  //Trigger de los Toast
const toastElList = document.querySelectorAll('.toast')
const option = [];
const toastList = [...toastElList].map(toastEl => new bootstrap.Toast(toastEl, option))