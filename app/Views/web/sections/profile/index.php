<?= $this->extend('web/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>

<section id="profile" class="bg-primary bg-gradient">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-md-12 p-0 mb-4">
            <div class="card w-100" style="width: 18rem;">
               <div class="card-body text-center">

               <?php if( session()->get('role') == 'admin' ): ?>

                  <h2 class="card-title">Hola! <?= session()->get('name').' '.session()->get('lastname') ?></h2>
                     <p class="card-text">
                        Bienvenido al <b>sistema de administración</b>. Desde aquí podrás gestionar usuarios, postulaciones y administradores.
                     </p>
                     <a href="<?= base_url('admin'); ?>" class="btn btn-primary card-link px-5">Ir al Sistema de administración</a>

               <?php else: ?>

                  <?php if (!empty($user_surveys)): ?>
                     <h3 class="card-title pt-4">Mis Postulaciones</h3>
                     <div class="card-text px-2">
                        <div class="table-responsive">
                           <table class="table align-middle mt-3">
                              <thead>
                                 <tr>
                                    <th scope="col">N°</th>
                                    <th scope="col">ID </th>
                                    <th scope="col">Concurso</th>
                                    <th scope="col">Ingresado</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col">Accion</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $i = 0;
                                 foreach ($user_surveys as $user_survey) {
                                    $disabled = $user_survey->results_id == 3 || $user_survey->results_id == 2 ? 'disabled' : '';
                                 ?>
                                 <tr scope="row" class="">
                                    <td><?= ($i + 1) ?></td>
                                    <td><?= $user_survey->id ?></td>
                                    <td><?= $user_survey->name?></td>
                                    <td><?= $user_survey->created_at ?></td>
                                    <td><strong><?= $user_survey->status ?></strong></td>
                                    <td class="d-flex flex-row justify-content-center">
                                       <div class="btn-group me-2" role="group" aria-label="Acción">
                                          <a href="<?= base_url('form/edit/'.$user_survey->id.'?survey_id='.$user_survey->surveys_id) ?>" class="btn btn-primary <?= $disabled; ?>" data-bs-tooltip="true" data-bs-placement="top" title="Editar"><i class="fa-solid fa-pen-to-square"></i></a>
                                          <a href="<?= base_url('form/export?user_id=' . session()->get('id') . '&survey_id=' . $user_survey->surveys_id) ?>" target="_blank" class="btn btn-success" data-bs-tooltip="true" data-bs-placement="top" title="Ver"><i class="fa-solid fa-eye"></i></a>
                                       </div>
                                       
                                       <a class="btn btn-danger <?= $disabled; ?>" data-bs-toggle="modal" data-bs-target="#alert_modal" data-bs-type="form" data-bs-message="¿Está seguro de querer eliminar esta postulación? no podra volver a postular a la misma nuevamente." data-bs-link="<?= base_url('form/delete/'.$user_survey->id) ?>" style="cursor: pointer;"><i class="fa-solid fa-trash-can"></i></a>

                                    </td>
                                 </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                        </div>
                        <div class="col-12 text-end">
                           ¿Eliminó su postulación y desea probar nuevamente?<br>
                           <a href="<?= base_url(); ?>/#how" class="btn btn-primary mt-2">
                              Volver a postular
                           </a>
                        </div>
                     </div>

                  <?php else: ?>

                     <h2 class="card-title">LUKAS PARA EMPRENDER 2026</h2>
                     <p class="card-text">
                        Para entrar al concurso, lea detenidamente las bases, luego, haga click en el botón <i>postular aquí</i><br>para seleccionar la categoría a la cual quiera postular.
                     </p>
                     <p style="font-weight:500;">
                        <a href="<?= base_url('public/files/docs/FONDO_CONCURSABLE_LUKASPARAEMPRENDER_2025.pdf?v=0.2'); ?>" class="mb-3 ms-3 text-decoration-none" target="_blank">
                           <i class="fa-solid fa-download"></i> Descargar aquí las bases del Concurso
                        </a>
                     </p>
                     <a href="<?= base_url(); ?>/#how" class="btn btn-primary card-link px-5">Postular aquí</a>

                  <?php 
                     endif;
                  endif;
                  
                  ?>

               </div>
            </div>
         </div>
      </div>
      <div class="row justify-content-center" id="profile_editor">
         <div class="col-md-12 bg-light py-4 px-4 rounded">
            <div class="d-md-flex align-items-start">

               <div class="nav flex-column nav-pills col-md-3 pe-4" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                  <button class="nav-link mb-3" id="v-pills-user-tab" data-bs-toggle="pill" data-bs-target="#v-pills-user" type="button" role="tab" aria-controls="v-pills-user" aria-selected="true">Perfil</button>
                  <button class="nav-link mb-3" id="v-pills-bank-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bank" type="button" role="tab" aria-controls="v-pills-bank" aria-selected="false">Cuenta Bancaria</button>
                  <button class="nav-link mb-3" id="v-pills-password-tab" data-bs-toggle="pill" data-bs-target="#v-pills-password" type="button" role="tab" aria-controls="v-pills-password" aria-selected="false">Contraseña</button>
               </div>

               <div class="tab-content col-md-9" id="v-pills-tabContent">

                  <div class="tab-pane fade" id="v-pills-user" role="tabpanel" aria-labelledby="v-pills-user-tab">
                     <div class="col-md-12">
                        <div class="card">
                           <div class="card-body">
                              <h3 class="card-title">Perfil</h3>
                              <hr>
                              <div class="row">
                                 <div class="col-md-12">
                                    <!-- mensajes de error o exito -->
                                    <?php showFlashMessage('user'); ?>
                                 </div>
                              </div>
                              <form class="" action="<?= base_url('profile/update'); ?>" method="post">
                                 <?= csrf_field() ?>
                                 
                                 <?= view('web/sections/profile/user') ?>

                                 <button type="submit" value="user" name="submit_form" class="btn btn-primary mt-0 w-100 submit_something">
                                    <i class="fas fa-edit"></i> Actualizar
                                 </button>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /end user -->

                  <div class="tab-pane fade" id="v-pills-bank" role="tabpanel" aria-labelledby="v-pills-bank-tab">
                     <div class="col-md-12">
                        <div class="card">
                           <div class="card-body">
                              <h3 class="card-title">Cuenta Bancaria</h3>
                              <hr>
                              <div class="alert alert-warning" role="alert">
                                 Datos basicos de cuenta bancaria en caso de ser ganador de un concurso. El
                                 premio se depositará en la cuenta asociada a este usuario.
                              </div>
                              <div class="row">
                                 <div class="col-md-12">
                                    <!-- mensajes de error o exito -->
                                    <?php showFlashMessage('bank'); ?>
                                 </div>
                              </div>
                              <form class="" action="<?= base_url('profile/update_bank'); ?>" method="post">
                                 <?= csrf_field() ?>

                                 <?= view('web/sections/profile/bank') ?>
                                 
                                 <button type="submit" name="submit_form" value="bank" class="btn btn-primary mt-5 w-100 submit_something">
                                    <i class="fas fa-edit"></i> Actualizar
                                 </button>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /end bank -->

                  <!-- password -->
                  <div class="tab-pane fade" id="v-pills-password" role="tabpanel" aria-labelledby="v-pills-password-tab">
                     <div class="col-md-12">
                        <div class="card">
                           <div class="card-body">
                              <h3 class="card-title">Cambiar contraseña</h3>
                              <hr>
                              <div class="col-12">
                                 <div class="alert alert-warning" role="alert">
                                    <small><i class="fa-solid fa-circle-exclamation"></i> Luego de actualizar su
                                       contraseña, <b>se cerrará su sesion actual</b> y deberá ingresar nuevamente
                                       con su contraseña nueva.</small>
                                 </div>
                              </div>
                              <div class="row">
                                 <div class="col-md-12">
                                    <!-- mensajes de error o exito -->
                                    <?php showFlashMessage('password'); ?>
                                 </div>
                              </div>
                              <form id="change_password_form" action="<?= base_url('profile/update_password') ?>" method="POST">
                                 <div class="row justify-content-center">
                                    <?= csrf_field() ?>
                                    <div class="col-12 col-md-8">

                                       <label for="input_old_password" class="form-label">Contraseña actual <span class="text-danger">*</span></label>
                                       <div class="input-group mb-3">
                                          <span class="input-group-text input_icon"><i class="fas fa-unlock-alt"></i></span>
                                          <input type="password" class="form-control" name="old_password" id="input_old_password" autocomplete="false" placeholder="">
                                          <button type="button" class="btn btn-light rounded-end border px-3 toggle_button">
                                             <i id="toggle_icon" class="fa-solid fa-eye-slash"></i>
                                          </button>
                                       </div>

                                       <label for="input_old_password" class="form-label">Nueva contraseña <span class="text-danger">*</span></label>
                                       <div class="input-group mb-3">
                                          <span class="input-group-text input_icon"><i class="fas fa-unlock-alt"></i></span>
                                          <input type="password" class="form-control toggle_password" name="password" id="input_old_password" autocomplete="false" placeholder="">
                                          <button type="button" class="btn btn-light rounded-end border px-3 toggle_button">
                                             <i id="toggle_icon" class="fa-solid fa-eye-slash"></i>
                                          </button>
                                       </div>

                                       <label for="input_old_password" class="form-label">Repetir nueva contraseña<span class="text-danger">*</span></label>
                                       <div class="input-group mb-3">
                                          <span class="input-group-text input_icon"><i class="fas fa-unlock-alt"></i></span>
                                          <input type="password" class="form-control" name="repeat_password" id="input_old_password" autocomplete="false" placeholder="">
                                       </div>

                                       <button type="submit" id="update_password" name="submit_form" value="password" class="btn btn-primary mt-3 w-100 submit_something">
                                          <i class="fas fa-edit"></i> Actualizar
                                       </button>

                                    </div>
                                 </div>
                              </form>

                           </div>
                        </div>
                     </div>
                  </div><!-- /end password -->

               </div>
               
            </div>
         </div>
      </div>
   </div>
   </profile>

   <?= $this->endSection() ?>