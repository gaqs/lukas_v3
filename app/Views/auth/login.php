<?= $this->extend('web/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>

<section id="login-form" class="bg-primary bg-gradient">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
          <div class="card shadow-lg border-0 rounded-lg">
            <div class="card-header py-4">
                <h3 class="text-center font-weight-light mt-4">
                  Iniciar sesión
                </h3>
                <div class="text-center">
                  <small>Concursos Lukas para Emprender</small>
                </div>
            </div>
            <div class="card-body">
                <!-- mensajes de error o exito -->
                <?php showFlashMessage(); ?>

                <form action="<?= base_url('auth/access');?>" method="post">
                  <?= csrf_field() ?>
                  <div class="form-floating mb-3">
                      <input class="form-control" id="input_rut" type="text" name="rut" value="" placeholder="12356789-0" oninput="checkRut(this)" />
                      <label for="input_rut">RUT</label>
                  </div>
                  <div class="form-floating input-group mb-3">
                      <input class="form-control" id="input_password" name="password" type="password" placeholder="*************" />
                      <button class="btn btn-light rounded-end border px-3" id="toggle_button" type="button"><i id="toggle_icon" class="fa-solid fa-eye-slash"></i></button>
                      <label for="input_password" style="z-index:9;">Contraseña</label>
                  </div>
                  <div class="form-check mb-3">
                      <input class="form-check-input" id="input_remember" type="checkbox" value="" />
                      <label class="form-check-label" for="input_remember">Recordar contraseña</label>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                      <a class="small" href="<?= base_url('auth/password_reset'); ?>">No recuerdas tu contraseña?</a>
                      <button type="submit" class="btn btn-primary submit_something"> 
                        <i class="fas fa-sign-in-alt"></i> Ingresar
                      </button>
                  </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="<?= base_url('auth/register'); ?>">Necesitas una cuenta? Regístrate!</a></div>
            </div>
          </div>
          <div class="alert alert-warning mt-4" role="alert">
            <small>Si se encuentra con algún problema y/o error al momento de ingresar, no dude en contactarse al correo <b>lukasparaemprender@gmail.com</b>.</small>
          </div>
      </div>
    </div>
  </div>
</section>
<?=  $this->endSection() ?>
