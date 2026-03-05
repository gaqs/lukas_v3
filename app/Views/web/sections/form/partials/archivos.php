<div class="row">

<?php foreach ($archivos as $i => $archivo): ?>

    <?php $existing = $file_list[2][$i] ?? null; ?>

    <div class="mb-3">

        <label class="form-label">

            <?= ($i + 1).'.- '.$archivo ?>

        </label>

        <?php if ($existing): ?>

            <div class="input-group w-50 mb-3">

                <input type="text" class="form-control" value="DOCUMENTO NECESARIO #<?= $i + 1 ?>" readonly>

                <a href="<?= base_url('public/files/usuarios/' . session()->get('rut') . '/' . $survey_id . '/' . $existing) ?>" target="_blank" class="btn btn-outline-success">
                    <i class="fa-solid fa-eye"></i>
                </a>

                <button type="button" class="btn btn-outline-danger <?= $disabled ?>" value="<?= esc($existing) ?>" id="delete_file" >
                    <i class="fa-solid fa-trash-can"></i>
                </button>

            </div>

        <?php endif ?>


        <input type="file" class="form-control w-50 <?= $existing ? 'd-none' : '' ?>" name="file[]" >

        <div class="feedback"></div>

        <small class="form-text d-block mb-2">
            Tamaño máximo 20 mb.
        </small>

    </div>

<?php endforeach ?>

</div>
