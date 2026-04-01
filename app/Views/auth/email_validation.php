<?= $this->extend('web/layout/app') ?>
<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>
<?= $this->section('main') ?>
<section id="register-form" class="bg-primary bg-gradient">
   <div class="container-fluid container-md">
      <div class="row justify-content-center">
         <div class="col-12 col-lg-8 col-xl-7 col-xxl-6">
            <div class="card shadow-lg border-0 rounded-lg">
               <div class="card-header py-4">
                  <h3 class="text-center font-weight-light mt-4">Registro</h3>
                  <div class="text-center">
                     <small>Concursos Lukas para Emprender</small>
                  </div>
               </div>
               <div class="card-body pb-5">
                  <div class="row mb-2">
                     <?php if (!isset($pv_user)): ?>
                     <!-- Prevalidation email form -->
                     <div id="prevalidation-form" class="col-md-12">
                        <!-- Mensaje explicando que hay que vlaidar el correo antes de registrarse -->
                        <small id="prevalidation-info">
                        Para registrarse, primero debe <b>validar su correo electrónico</b>. Ingrese su correo en el campo a continuación y le enviaremos un código de verificación. Luego, ingrese el código recibido para continuar con el proceso de registro.
                        </small>
                        <form class="" action="<?= base_url('auth/send_verification_code'); ?>" method="post">
                           <?= csrf_field() ?>
                           <div class="d-flex flex-row justify-content-between mt-3">
                              <div class="form-floating me-4 flex-grow-1">
                                 <input class="form-control" id="input_email" type="email" name="email" value="<?= set_value('email'); ?>" placeholder="" />
                                 <label for="input_email">Correo electrónico*</label>
                              </div>
                              <button type="submit" class="btn btn-primary py-3 submit_something">
                              Validar correo
                              </button>
                           </div>
                        </form>
                     </div>
                     <?php else: ?>
                     <div id="postvalidation-form" class="col-md-12">
                        <small id="postvalidation-info">
                        Su código de verificación ha sido enviado a <span class="fw-bold"><?= $pv_user->email ?></span> (<a class="" href="<?=  base_url('auth/destroy'); ?>?>">¿No es tu correo?</a>). Por favor revise su bandeja de entrada y/o correo no deseado, y copie el código de verificación en el siguiente campo para continuar con su registro.
                        </small>
                        <form class="" action="<?= base_url('auth/email_validation'); ?>" method="post">
                           <?= csrf_field() ?>
                           <div class="d-flex flex-row justify-content-between mt-3">
                              <div class="form-floating me-2 flex-grow-1">
                                <input type="hidden" name="email" value="<?= $pv_user->email ?>">
                                 <input class="form-control" id="input_code" type="code" name="code" value="<?= set_value('code'); ?>" placeholder="" />
                                 <label for="input_code">Codigo de verificación</label>
                              </div>
                              <button type="submit" class="btn btn-primary py-3 me-2">
                                Confirmar código
                              </button>
                        </form>
                        <form action="<?= base_url('/auth/send_verification_code'); ?>" method="POST">
                          <input type="hidden" name="email" value="<?= $pv_user->email ?>">
                          <button type="submit" id="resend_email" class="btn btn-secondary py-3" style="min-width: 120px;" data-time="<?= $resend_aviable_at ?>">
                            Reenviar correo
                          </button>
                        </form>
                      </div>
                    </div>
                     
                    <?php endif; ?>
                  </div>
                  <?php if (session()->getFlashdata('error')): ?>
                  <small class="col-12 ms-2 mb-3 text-danger">
                  <?= esc(session()->getFlashdata('error')) ?>
                  </small>
                  <?php endif ?>
               </div>
               <div class="card-footer text-center py-3">
                  <div class="small"><a href="<?= base_url('auth/login'); ?>">Ya posees una cuenta? Inicia sesión!</a></div>
               </div>
            </div>
            <div class="alert alert-warning mt-4" role="alert">
               <small>Si se encuentra con algún problema y/o error al momento de registrarse, no dude en contactarse al correo <b>lukasparaemprender@gmail.com</b>.</small>
            </div>
         </div>
      </div>
   </div>
</section>
<script>
   //funcion de cronometro 00:00 hacia atrás usando $pv_user->expires_at para el boton de reenviar correo
   $(document).ready(function() {
     const resendButton = document.getElementById('resend_email');
     if (!resendButton) return;
   
     const expireTime = resendButton.dataset.time;
     if (!expireTime) return;
   
     const targetTime = new Date(expireTime.replace(' ', 'T')).getTime();
   
     function pad(num) {
       return String(num).padStart(2, '0');
     }
   
     function updateTimer() {
       const now = Date.now();
       let diff = Math.floor((targetTime - now) / 1000); // diferencia en segundos
   
       if (diff <= 0 || isNaN(diff)) {
         resendButton.disabled = false;
         resendButton.textContent = 'Reenviar correo';
         clearInterval(timerInterval);
         return;
       }
       resendButton.disabled = true;
       const minutes = Math.floor(diff / 60);
       const seconds = diff % 60;
   
       resendButton.textContent = `${pad(minutes)}:${pad(seconds)}`;
     }
   
     updateTimer(); // llamada inicial
     const timerInterval = setInterval(updateTimer, 1000);
   
   });
</script>
<?= $this->endSection() ?>