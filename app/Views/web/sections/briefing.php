<?= $this->extend('web/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>

<section id="briefing" class="bg-light bg-gradient">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <h1 class="display-3 passion-one-font fw-bold">¡Atención!</h1>
        <br>
        <ol class="ps-0">
          <li class="fs-5">
            <b>Descargue las bases de postulación haciendo <a href="<?= base_url('public/files/docs/FONDO_CONCURSABLE_LUKASPARAEMPRENDER_2025.pdf?v=0.2'); ?>" class="mb-3 text-decoration-none" target="_blank">clic aquí</a> y léalas con atención.</b>
          </li>
          <li>
            Complete el formulario y asegúrese de adjuntar todos los documentos requeridos, según lo indicado en las bases y de acuerdo con la categoría a la que postula.
          </li>
          <li>
            Puede guardar su avance en cualquier momento haciendo clic en el botón <b>“Guardar”</b>. Luego podrá volver a editar su postulación desde su perfil.
          </li>
          <li>
            Una vez que haya completado todos los campos obligatorios, presione el botón <b>“Enviar”</b> al final del formulario para finalizar su postulación.
          </li>
        </ol>

        <?php
          $form_link = ($user_survey_id == '') ? base_url('form/new') : base_url('form/edit/'.$user_survey_id)
        ?>

        <a href="<?= $form_link.'?survey_id=' . $id ?>" type="button" class="btn btn-lg btn-primary w-100 mt-3" id="postulate_button" name="button">Ir al formulario <i class="fa-solid fa-angles-right fs-6"></i></a>


      </div>
      <div class="col-md-4">
        <img src="<?= base_url('public/img/lukitas_border_2025.png'); ?>" class="w-100" alt="">
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>