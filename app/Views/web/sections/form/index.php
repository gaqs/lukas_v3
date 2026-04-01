<?= $this->extend('web/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>

<?php
$json = json_decode($questions);
$formulario = (array) $json->formulario;
?>

<section id="form" class="bg-light bg-gradient">
  <div class="container mb-5">

    <div class="row text-center mb-3 text-white bg-primary bg-gradient pt-2 pb-1 rounded">
      <div class="col-md-12">
        <h3>
          <?= $json->nombre; ?>
        </h3>
      </div>
    </div>

    <?php if ($survey_id == '1'): ?>
      <div class="row">
        <div class="col-md-12 alert alert-warning">
          <p class="mb-0">
            <i class="fa-solid fa-exclamation-triangle"></i>
            <b>Importante:</b> De acuerdo con la <b>Ley N° 21.713, es obligatorio que las personas seleccionadas formalicen su emprendimiento</b> para poder recibir los fondos de este programa. Esto implica estar legalmente habilitado para operar como empresa o persona natural con giro ante el SII.
            <br><br>
            <b>La no formalización impedirá la entrega de los recursos adjudicados.</b>
          </p>
        </div>
      </div>
    <?php endif; ?>

    <!-- form/edit/* -> form/update/* | form/new -> form/create -->
    <form action="<?= isset($user_survey_id) ? base_url('form/update/'.$user_survey_id) : base_url('form/create')   ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
      
      <?= csrf_field() ?>
 
      <input type="hidden" name="survey_id" value="<?= set_value('survey_id', $survey_id); ?>">

      <div class="row">
        <div class="card p-0 mb-3">
          <div class="card-header pt-3">
            <h5><i class="fas fa-pen-square"></i> Datos Básicos</h5>
          </div>
          <div class="card-body">
            <?php showFlashMessage('user'); ?>
            <?php showFlashMessage('bank'); ?>
            <!-- Datos basicos del usuario desde perfil -->
            <?= view('web/sections/profile/user') ?>
            <!-- Datos basicos del banco desde perfil -->
            <?= view('web/sections/profile/bank') ?>
            <small>
              <p class="text-end text-danger"><b>*</b>Obligatorio</p>
            </small>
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
              'survey_id' => $survey_id,
              'user_id' => $user_id,
            ]);
          }
          ?>

        </div>

      <?php endforeach ?>

      <div class="row">
        <div class="col-6 mt-4 ps-0">
          <button type="submit" id="save_form" name="form_button" class="btn btn-success btn-lg w-100 submit_something always_show" value="save">
            <i class="fa-solid fa-floppy-disk"></i> Guardar
          </button>
        </div>
        <div class="col-6 mt-4 pe-0">
          <button type="submit" id="send_form" name="form_button" class="btn btn-primary btn-lg w-100 submit_something" value="send">
            <i class="fa-solid fa-paper-plane"></i> Enviar
          </button>
        </div>
      </div>


    </form>

  </div>
</section>


<?= $this->endSection() ?>