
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

            <textarea class="form-control textarea_cuestionario" rows="5" data-limit="3000" name="data[1][<?= $i ?>]" id="textarea_cuestionario_<?= $i ?>" ><?= set_value("data[1][$i]", $answers[1][$i] ?? '') ?></textarea>

        </div>

    <?php endif ?>



    <?php if (!empty($item->archivos)): ?>

        <?php foreach ($item->archivos as $archivo): ?>

            <?php $existing = $file_list[1][$fileIndex] ?? null; ?>

            <div class="mb-4">

                <label class="form-label label_questions">
                    <?= ($fileIndex + 1).'.- '. $archivo ?>
                </label>

                <?php if ($existing): ?>

                    <div class="input-group w-50 mb-3">

                        <input type="text" class="form-control" value="DOCUMENTO COMPLEMENTARIO #<?= $fileIndex + 1 ?>" readonly>

                        <a href="<?= base_url('public/files/usuarios/' . session()->get('rut') . '/' . $survey_id . '/' . $existing) ?>" target="_blank" class="btn  btn-outline-success">
                            <i class="fa-solid fa-eye"></i>
                        </a>

                        <button type="button" class="btn btn-outline-danger" value="<?= esc($existing) ?>" id="delete_file">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>

                    </div>

                <?php endif ?>

                <input type="file" class="form-control w-50 <?= $existing ? 'd-none' : '' ?>" name="comp[]">

                <div class="feedback"></div>

                <small class="form-text d-block mb-2">
                    Tamaño máximo 20 mb.
                </small>

            </div>

            <?php $fileIndex++; ?>

        <?php endforeach ?>

    <?php endif ?>

<?php endforeach ?>

</div>
