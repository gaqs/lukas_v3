<div class="row mb-3">
  <div class="col-6 mb-3">
      <label for="input_name" class="form-label">Banco</label>
      <select class="form-select" aria-label="" name="bank_name" autocomplete="off">
        <?= bancos($bank->name ?? ''); ?>
      </select>
  </div>
  <div class="col-6 mb-3">
      <label for="input_type" class="form-label">Cuenta</label>
      <select class="form-select" aria-label="" name="bank_type" autocomplete="off">
        <?= cuentas($bank->type ?? ''); ?>
      </select>
  </div>
  <div class="col-12 mb-3">
      <label for="input_number" class="form-label">Número cuenta</label>
      <i class="fa-solid fa-address-card icon-input"></i>
      <input type="text" class="form-control allownumeric" maxlength="24" id="input_number" name="bank_number" value="<?= set_value('number', $bank->number ?? '') ?>">
  </div>
</div>