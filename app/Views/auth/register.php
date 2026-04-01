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
          <div class="card-body">
              
            <?php showFlashMessage(); ?>
            
            <small>
              <b>Correo correctamente validado</b>. Complete el siguiente formulario para finalizar su registro. Todos los campos marcados con * son obligatorios.
            </small>
            <form class="mt-3" action="<?= base_url('auth/register/create');?>" method="post">
              <?= csrf_field() ?>
              <div class="row">
                <input type="hidden" name="user_email_id" value="<?= $user_email_id ?? set_value('user_email_id'); ?>">
                <div class="col-md-12 mb-3">
                  <div class="form-floating">
                      <input class="form-control" id="input_email" type="email" name="email" value="<?= $email ?? set_value('email');?>" placeholder="" disabled readonly />
                      <label for="input_email">Correo electrónico*</label>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                  <div class="form-floating mb-2 mb-md-0">
                    <input class="form-control" id="input_name" name="name" type="text" value="<?= set_value('name');?>" placeholder="Juan Andrés" />
                    <label for="input_name">Nombres</label>
                  </div>
                </div>
                <div class="col-md-12 mb-3">
                  <div class="form-floating">
                    <input class="form-control" id="input_lastname" type="text" name="lastname" value="<?= set_value('lastname');?>" placeholder="Perez Gonzales" />
                    <label for="input_lastname">Apellidos</label>
                  </div>
                </div>
                <div class="col-md-12 mb-3">
                  <div class="form-floating">
                    <input class="form-control" id="input_rut" type="text" name="rut" value="<?= set_value('rut');?>" placeholder="111111111-1" oninput="checkRut(this)" maxlength="11" autocomplete="off" onpaste="return false;"/>
                    <label for="input_rut">RUT</label>
                  </div>
                </div>
              </div>
            
              <div class="row mb-2">
                <div class="col-md-12">
                  <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control" id="input_password" type="password" name="password" placeholder="********" />
                    <label for="input_password">Contraseña</label>
                    <small class="form-text">La contraseña debe tener minimo 6 caracteres.</small>
                  </div>
                </div>
                <div class="col-md-12 mt-3">
                  <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control" id="repeat_password" type="password" name="repeat_password" placeholder="Confirm password" />
                    <label for="repeat_password">Confirmar contraseña</label>
                  </div>
                </div>
              </div>
              <div class="col-md-12 mt-4 mb-0">
                <div class="d-grid">
                  <button type="submit" class="btn btn-primary p-3 btn-block submit_something">
                    <i class="fas fa-user-plus me-1"></i> Crear Cuenta
                  </button>
                </div>
              </div>
            </form>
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

<?=  $this->endSection() ?>