<div class="row">

<?php foreach ($archivos as $i => $archivo): ?>

    <?php $file = $file_list[2][$i] ?? null; ?>

    <div class="mb-3">

        <label class="form-label"><?= ($i + 1).'.- '.$archivo ?></label>

        <?php if ($file): ?>
            
            <div class="row">
                <div class="col-12 col-md-7">
                    <div class="input-group w-100 mb-3">
                        <input type="text" class="form-control bg-body-secondary" value="DOCUMENTO NECESARIO #<?= $i + 1 ?>" readonly>
                        <a href="<?= base_url('public/uploads/usuarios/' . $user_id. '/' . $survey_id . '/' . $file) ?>" target="_blank" class="btn btn-outline-success">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#alert_modal" data-bs-type="link" data-bs-message="¿Esta seguro de querer eliminar este archivo?" data-bs-link="<?= base_url('form/delete/file?user_id='.$user_id.'&survey_id='.$survey_id.'&file_name='.$file) ?>">
                            <i class="fa-solid fa-trash-can"></i>
                        </a>

                    </div>
                </div>
            </div>
            
        <?php endif; ?> 
        
        <div class="row">
            <div class="col-12 col-md-7">
                <div class="<?= $file ? 'd-none' : '' ?>">
                    <input type="file" class="form-control w-100" name="file[]" >
                    <small class="form-text d-block mb-2">
                    Tamaño máximo 20 mb. Formatos permitidos .jpeg, .jpg, .png, .pdf, .doc, .xls, .docx, .xslx, .odt, y .odf
                    </small>
                </div>
            </div>
        </div>
        
        
    </div>

<?php endforeach ?>

</div>
