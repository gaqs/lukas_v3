
<div class="row">

<?php

$fileIndex = 0;

foreach ($cuestionario as $i => $item):

?>

    <?php if (!empty($item->pregunta)): ?>

        <div class="mb-4">
            <label class="form-label label_questions">

                <?= ($i + 1).'.- '.$item->pregunta ?>
 
                <?php if (!empty($item->ejemplo)): ?>
                    <i class="fa-solid fa-circle-question help_icon" data-bs-custom-class="custom_popover" data-bs-trigger="hover focus" data-bs-toggle="popover" data-bs-html="true" data-bs-content="<?= esc($item->ejemplo) ?>">
                    </i>
                <?php endif ?>
                <span class="letter_count">3000</span>

            </label>

            <textarea class="form-control textarea_cuestionario" rows="5" data-limit="3000" maxlength="3000" name="data[1][<?= $i ?>]" id="textarea_cuestionario_<?= $i ?>" ><?= old( "data[1][$i]", $answers[1][$i] ?? '' )  ?></textarea>
        </div>

    <?php endif ?>

    <?php if (!empty($item->archivos)): ?>

        <?php foreach ($item->archivos as $archivo): ?>

            <?php $file = $file_list[1][$fileIndex] ?? null; ?>

            <div class="mb-4">

                <label class="form-label label_questions">
                    <?= ($fileIndex + 1).'.- '. $archivo ?>
                </label>

                <?php if ($file): ?>

                    <div class="row">
                        <div class="col-12 col-md-7">
                            <div class="input-group w-100 mb-3">
                                <input type="text" class="form-control bg-body-secondary" value="DOCUMENTO COMPLEMENTARIO #<?= $fileIndex + 1 ?>" readonly>
                                <a href="<?= base_url('public/uploads/usuarios/'.$user_id.'/'.$survey_id.'/'.$file) ?>" target="_blank" class="btn  btn-outline-success">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?= base_url('form/delete/file?user_id='.$user_id.'&survey_id='.$survey_id.'&file_name='.$file) ?>" class="btn btn-outline-danger" id="delete_file">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

                <div class="row">
                        <div class="col-12 col-md-7">
                            <div class="<?= $file ? 'd-none' : '' ?>">
                                <input type="file" class="form-control w-100 <?= $file ? 'd-none' : '' ?>" name="comp[]">
                                <div class="feedback"></div>
                                <small class="form-text d-block mb-2">
                                    Tamaño máximo 20 mb. Formatos permitidos .jpeg, .jpg, .png, .pdf, .doc, .xls, .docx, .xslx, .odt, y .odf
                                </small>
                            </div>
                        </div>
                    </div>

            </div>

            <?php $fileIndex++; ?>

        <?php endforeach ?>

    <?php endif ?>

<?php endforeach ?>

</div>
