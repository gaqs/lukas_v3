<?= $this->extend('admin/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ;?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/surveys') ?>">Postulaciones</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar Postualción</li>
        </ol>
    </nav>
</div>

<?php
$json = json_decode($questions);
$formulario = (array) $json->formulario;
?>

<section id="form" class="pt-0">
  <div class="container mb-5">

    <div class="row">
      <div class="col-md-12">
        <h3>
          <?= '[#'.$user_survey->id.'] '.$json->nombre; ?>
        </h3>
        <div class="pb-2">(*) Una vez terminado el periodo de postulación, TODOS los formularios completados pasaran automaticamente a enviados</div>
      </div>
    </div>
    
    <form action="<?= isset($user_survey) ? base_url('admin/surveys/update/'.$user_survey->id) : base_url('admin/surveys/create')   ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
      
      <?= csrf_field() ?>
 
      <input type="hidden" name="survey_id" value="<?= set_value('survey_id', $user_survey->surveys_id); ?>">
      <div class="row">
        <div class="card p-0 mb-3">
          <div class="card-header">
            <h5><i class="fa-solid fa-screwdriver-wrench"></i> Administración</h5>
          </div>
          <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-6 mb-3">
                  <label for="user_owner" class="form-label">Usuario</label>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" value="<?= '[#'.$user->id.'] '.$user->name.' '.$user->lastname.' ('.$user->rut.')' ?>" disabled readonly>
                    <a href="<?= base_url('admin/users/edit/'.$user->id) ?>" class="btn btn-primary" type="button" id="button-addon2"><i class="fa-solid fa-user-pen"></i> Editar usuario</a>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                  <label for="results_id_select" class="form-label">Estado postulación</label>
                  <select class="form-select" id="results_id_select" name="results_id" autocomplete="off">
                    <option value="1" <?= $user_survey->results_id == 1 ? 'selected=true' : null ?>>Guardado</option>
                    <option value="2" <?= $user_survey->results_id == 2 ? 'selected=true' : null ?>>Enviado</option>
                    <option value="3" <?= $user_survey->results_id == 3 ? 'selected=true' : null ?>>Eliminado</option>
                  </select>
                </div>
                <div class="col-md-3 mb-3">
                  <label for="results_id_select" class="form-label">Confirmación enviada?</label><br>

                  <input type="radio" class="btn-check" name="options-outlined" id="success-outlined" autocomplete="off" disabled <?= ($user_survey->confirmation_email == 1) ? 'checked' : '' ?>>
                  <label class="btn btn-outline-success" for="success-outlined">SI</label>

                  <input type="radio" class="btn-check" name="options-outlined" id="danger-outlined" autocomplete="off" disabled <?= ($user_survey->confirmation_email == 0) ? 'checked' : '' ?>>
                  <label class="btn btn-outline-danger" for="danger-outlined">NO</label>
                  
                </div>
              </div>
          </div>
        </div>
      </div>

      <?php foreach ($formulario as $index => $seccion): ?>

        <div class="row">

          <?php
          if (!empty($seccion->titulo)) {
            echo view('web/sections/form/section', [
              'index' => $index,
              'seccion' => $seccion,
              'answers' => $answers ?? '',
              'file_list' => $files ?? '',
              'survey_id' => $user_survey->surveys_id,
              'user_id' => $user_survey->user_id
            ]);
          }
          ?>

        </div>

      <?php endforeach ?>

      <div class="d-flex justify-content-end">
        <button type="submit" id="save_form" name="form_button" class="btn btn-success btn-lg submit_something" value="save">
          <i class="fa-solid fa-floppy-disk"></i> Guardar
        </button>
      </div>
    </form>

  </div>
</section>

<?= $this->endSection() ?>