<?= $this->extend('admin/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ;?>">Home</a></li>
            <?php if( isset($survey_id) ): ?>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/surveys') ?>">Postulaciones</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $survey_id ?></li>
            <?php else: ?>
            <li class="breadcrumb-item active">Postulaciones</li>
            <?php endif; ?>
        </ol>
    </nav>
</div>

<div class="container">
    <div class="row my-3">
        <table id="users_table" class="table table-striped display responsive w-100 align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>RUT</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Última actualización</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>

          <?php
            foreach ($surveys as $survey) {
                $disabled = ($survey->results_id == 3) ? 'disabled' : '';
                echo '<tr>
                        <td>'.$survey->id.'</td>
                        <td>'.$survey->name.'</td>
                        <td>'.$survey->lastname.'</td>
                        <td>'.$survey->rut.'</td>
                        <td>'.$survey->category_name.'</td>
                        <td><i>'.$survey->result_status.'</i></td>
                        <td>'.$survey->updated_at.'</td>
                        <td class="text-center">
                            <div class="btn-group" role="group" aria-label="Acción">
                                <a class="btn btn-primary" id="edit_survey" href="'.base_url('admin/surveys/edit/'. $survey->id).'"><i class="fa-solid fa-pen-to-square"></i></a>

                                <a href="'.base_url('form/export?user_id=' . $survey->user_id. '&survey_id=' . $survey->surveys_id).'" target="_blank" class="btn btn-success '.$disabled.'" data-bs-tooltip="true" data-bs-placement="top" title="Exportar">
                                    <i class="fa-solid fa-file-export"></i>
                                </a>

                                <a href="'.base_url('admin/surveys/download?user_id='.$survey->user_id.'&survey_id='.$survey->surveys_id).'" class="btn btn-danger '.$disabled.'" title="Descargar postulación">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </div>

                        </td>
                        </tr>';
            }
           ?>
        </tbody>
        <tfoot>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>RUT</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Última actualización</th>
                <th>Acción</th>
            </tr>
        </tfoot>
        </table>

    </div>
</div>

<?= $this->endSection() ?>