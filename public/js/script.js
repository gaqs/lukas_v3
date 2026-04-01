const imInAdmin = false;
document.addEventListener('DOMContentLoaded', function() {

  const imInAdmin = window.location.href.includes('admin');
  const inLogin = window.location.href.includes('auth');
  const hasForm = document.querySelector('form') !== null;

  //TODOS los input_rut se deben formatear
  $('#input_rut').on('input paste change', function(){
    checkRut(this);
  })

  //toggle password visibility UPDATED
  const toggleButtons = document.querySelectorAll('.toggle_button');
  if(toggleButtons.length){
    toggleButtons.forEach(button => {
      const password = button.previousElementSibling;
      const icon = button.querySelector('i');

      button.addEventListener('click', function(){
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;

        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
      });
    });
  }


  var active_tab = localStorage.getItem('active_tab');
   //en el caso de ser la primera vez al entrar a profile, por defecto es user tab acivado
   if (active_tab === null) {
      localStorage.setItem('active_tab', 'v-pills-user-tab');
   }else{
      tab = document.querySelector('#' + active_tab);
      if(tab){
        tabTrigger = new bootstrap.Tab(tab);
        tabTrigger.show();
      }
   }

   const triggerTabList = document.querySelectorAll('button[data-bs-toggle="pill"]');
   triggerTabList.forEach( triggerEl => {
      const tabTrigger = new bootstrap.Tab(triggerEl);

      triggerEl.addEventListener('click', event => {
         event.preventDefault();
         tabTrigger.show();

         //guarda en localstorage el ultimo tab activo, para mantenerlo despues de reload
         localStorage.setItem('active_tab', triggerEl.getAttribute('id'));
         $('.error_list').html('');
      });
   });


   //Trigger de los popover de ayuda en cuestionario
  var pops = document.querySelectorAll('[data-bs-toggle="popover"]');
  if(pops != null){
    var popoverTriggerList = [].slice.call(pops)
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
      return new bootstrap.Popover(popoverTriggerEl)
    })
  }

  $('textarea').each(function(){
    updateTextareaLimit( $(this) );
  });

  //funciona que guarda toda la info del fomrulario, sea textarea, input, checkbox, etc, pero si se sale, se elimina
  const pageKey = "form_" + window.location.pathname;

  document.querySelectorAll("input, textarea, select").forEach(el => {

    if(imInAdmin) return; //si estoy en administrador, no guardar nada en session
    if(!el.name) return;
    if(el.type === "password") return;
    if( el.type === "file") return;

    const key = pageKey + "_" + el.name;
    // restaurar valor
    const saved = sessionStorage.getItem(key);

    if (saved !== null) {
      if (el.type === "checkbox") {
        el.checked = saved === "true";
      }else if (el.type === "radio") {
        if (el.value === saved) {
          el.checked = true;
        }
      }else{
        el.value = saved;
      }
    }

    // guardar valor
    el.addEventListener("input", function () {
      if (this.type === "checkbox") {
        sessionStorage.setItem(key, this.checked);
      }
      else if (this.type === "radio") {
        if (this.checked) {
          sessionStorage.setItem(key, this.value);
        }
      }else {
        sessionStorage.setItem(key, this.value);
      }
    });

  });

  //guarda la ubicacion donde estaba el usuario
  const scroll = sessionStorage.getItem("scrollY");
  if (scroll && hasForm && !inLogin) {
      //window.scrollTo(0, scroll);
  }

  //funcion que elimina las variables si se sale de la ruta actual
  const currentPage = "form_" + window.location.pathname;

  if( window.location.pathname == "/lukas_v3/" ){
    sessionStorage.clear();
  }
  Object.keys(sessionStorage).forEach(key => {
    if( key.startsWith("form_") && !key.startsWith(currentPage)){ //si la key empieza con form_ y no es la pagina actual, se elimina
      sessionStorage.removeItem(key);
    }
  });

  //block mayus activated
  const mayusElement = document.getElementById('activate_mayus');
  if( mayusElement ){
    document.addEventListener("keyup", function(e){
      if( e.getModifierState('CapsLock')){
        mayusElement.classList.remove('d-none');
      }else{
        mayusElement.classList.add('d-none');
      }
    });
  }

  //boton guardar siempre visible en el formulario de postulación
const saveFormBtn = $('#save_form');
const sendForm = document.getElementById('send_form');

if (saveFormBtn.length && sendForm) {

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        saveFormBtn.removeClass('always_show');
      } else {
        saveFormBtn.addClass('always_show');
      }
    });
  });

  observer.observe(sendForm);
}

  
  

}); //end documento ready

//solo guarda la ubicacion de Y si es que la pagina tiene un form
window.addEventListener("beforeunload", () => {
    sessionStorage.setItem("scrollY", window.scrollY);
});


$('textarea').on("input propertychange paste", function(){
  updateTextareaLimit( $(this) );
});
 
 
 //cambia icono izq boton por icono carga y bloquea boton, NO AJAX
document.addEventListener('click', function (event) {

  const button = event.target.closest('button[type="submit"].submit_something');
  if (!button) return;

  const form = button.closest('form');
  if (!form) return;

  // Evitar doble envío
  if (button.dataset.submitted === "true") {
    event.preventDefault();
    return;
  }
  event.preventDefault();
  // Marcar como enviado
  button.dataset.submitted = "true";
  button.classList.add('disabled');
  button.dataset.originalHtml = button.innerHTML;
  button.innerHTML = `
    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
    Cargando...
  `;
  // Enviar formulario correctamente incluyendo el botón presionado
  setTimeout(() => { form.requestSubmit(button); }, 0);
});



//cambia automaticamente el rut, prohibiendo todos los caracteres excepto numeros y k, y formatea con puntos y guion
function checkRut(rut) {
  var valor = rut.value.replace('.','');
  valor = valor.replaceAll('-','');
  cuerpo = valor.slice(0,-1);
  dv = valor.slice(-1).toUpperCase();
  rut.value = cuerpo + '-'+ dv
  if(cuerpo.length < 7) { return false; }
  suma = 0;
  multiplo = 2;
  for(i=1;i<=cuerpo.length;i++) {
      index = multiplo * valor.charAt(cuerpo.length - i);
      suma = suma + index;
      if(multiplo < 7) { multiplo = multiplo + 1; } else { multiplo = 2; }
  }
  dvEsperado = 11 - (suma % 11);
  dv = (dv == 'K') ? 10 : dv;
  dv = (dv == 0) ? 11 : dv;
  if(dvEsperado != dv) {  return false; }
  rut.setCustomValidity('');
}

//limita la cantidad de caracteres en los textarea
function updateTextareaLimit(textarea){
  var limit = textarea.data("limit");
  var text = textarea.val();

  if( text.length > limit ){
    text = text.substring(0,limit);
    text.val(text);
  }
  
  var remainingChars = limit - text.length;

  textarea.prev('label').children('span').text(remainingChars);
}


//modal with data transfer
const Modal = document.getElementById('alert_modal');
if (Modal) {
  Modal.addEventListener('show.bs.modal', event => {
    // Button that triggered the modal
    const button = event.relatedTarget
    if( !button ) return;

    const message = button.getAttribute('data-bs-message');
    const link = button.getAttribute('data-bs-link');
    const type = button.getAttribute('data-bs-type');

    const modalBody = Modal.querySelector('.modal-body');
    const modalLink = Modal.querySelector('.modal-link');
    const modalForm = Modal.querySelector('.modal-form');
    const modalHeader = Modal.querySelector('.modal-header');
    const modalFooter = Modal.querySelector('.modal-footer');

    modalLink?.classList.add('d-none');
    modalForm?.classList.add('d-none');
    modalFooter?.classList.remove('d-none');
    modalHeader?.classList.remove('text-bg-danger', 'text-bg-success');

    if( modalBody ){
      modalBody.textContent = message;
    }
    if( type == "form" ){
      modalForm.classList.remove('d-none');
      modalForm.setAttribute('action', link);
    }else{
      modalLink.classList.remove('d-none');
      modalLink.setAttribute('href', link);
    }
  })
}


//muestra popup con mensaje de exito o error desde 
function showInfoModal(type, message){
    let modalElement = document.getElementById('alert_modal');
    const modalHeader = modalElement.querySelector('.modal-header');
    const modalBody = modalElement.querySelector('.modal-body');
    const modalFooter = modalElement.querySelector('.modal-footer');

    modalHeader.classList.remove('text-bg-success', 'text-bg-danger');

    if (type === 'success') {
      modalHeader.classList.add('text-bg-success');
      modalElement.classList.add('text-center');
    } else if (type === 'error') {
      modalHeader.classList.add('text-bg-danger');
      modalElement.classList.add('text-center');
    }

    modalBody.innerHTML = message;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    modal.show();
}


