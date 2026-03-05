<div class="row">

<?php foreach ($datos as $i => $dato): ?>

  <div class="mb-3 col-md-6">
    <label class="form-label mb-1">
        <?= ($i+1).'.- '.$dato->pregunta ?>
    </label>
    <input type="text" class="form-control" name="data[0][<?= $i ?>]" value="<?= set_value("data[0][$i]", $answers[0][$i] ?? '') ?>">
  </div>

<?php endforeach ?>

</div>
