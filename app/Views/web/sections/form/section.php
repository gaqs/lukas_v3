<div class="card p-0 mb-3">
  <div class="card-header pt-3">
    <h5>
      <i class="fas fa-pen-square"></i>
        <?= $seccion->titulo ?>
    </h5>
  </div>
  <div class="card-body">
    <?php 
    if (!empty($seccion->datos)){ //nombre del proyecto
      echo view('web/sections/form/partials/datos', [
        'datos' => $seccion->datos,
        'answers' => $answers
      ]);
    }

    if (!empty($seccion->cuestionario)){ //cuestionario
      echo view('web/sections/form/partials/cuestionario', [
        'cuestionario' => $seccion->cuestionario,
        'answers' => $answers,
        'file_list' => $file_list,
        'survey_id' => $survey_id,
        'user_id' => $user_id,
      ]);
    }

    if (!empty($seccion->archivos)){ //archivos
      echo view('web/sections/form/partials/archivos', [
        'archivos' => $seccion->archivos,
        'file_list' => $file_list,
        'survey_id' => $survey_id,
        'user_id' => $user_id,
      ]);
    }
    ?>

  </div>
</div>
