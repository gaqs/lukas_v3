<div class="row">

<?php foreach ($datos as $i => $dato): ?>

    <div class="mb-3 col-md-6">

        <label class="form-label mb-1">

            <?= ($i + 1) ?>.- <?= esc($dato->pregunta) ?>

            <?php if (!empty($dato->ejemplo)): ?>
                <i class="fa-solid fa-circle-question help_icon" data-bs-custom-class="custom_popover" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-content="<b>Ejemplo:</b> <?= esc($dato->ejemplo) ?>">
                </i>
            <?php endif ?>

        </label>

        <input type="text" class="form-control" name="data[0][<?= $i ?>]" id="input_datos_<?= $i ?>" value="<?= set_value("data[0][$i]", $answers[0][$i] ?? '') ?>">

    </div>

<?php endforeach ?>

</div>
