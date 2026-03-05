document.addEventListener('DOMContentLoaded', function() {
  
  //TODOS los input_rut se deben formatear
  $('#input_rut').on('input paste change', function(){
    checkRut(this);
  })

  //toggle password visibility
  const toggle_button = document.querySelector('#toggle_button');
  if(toggle_button){
    const password = document.querySelector('#input_password');

    toggle_button.addEventListener('click', function (e) {
      // toggle the type attribute
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      // toggle the eye / eye slash icon
      toggle_button.firstChild.classList.toggle('fa-eye-slash');
      toggle_button.firstChild.classList.toggle('fa-eye');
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

}); 
 
 
 //cambia icono izq boton por icono carga y bloquea boton, NO AJAX
 $('body').on('click', '.submit_something', function (event) {
  event.preventDefault();
  $(this).addClass('disabled')
  $(this).html(`
    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
    <span class="" role="status">Cargando...</span>
  `).prop('disabled', true);

  setTimeout(() => {
    $(this).closest('form').submit();
  });
  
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


