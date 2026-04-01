<div class="row mb-3">
  <div class="col-md-4 mb-3">
      <label for="input_name" class="form-label">Nombre<span class="text-danger">*</span></label>
      <span class="fas fa-user icon-input"></span>
      <input type="text" class="form-control" id="input_name" name="name" value="<?= set_value('name', $user->name); ?>">
  </div>
  <div class="col-md-4 mb-3">
      <label for="input_lastname" class="form-label">Apellidos<span class="text-danger">*</span></label>
      <span class="fas fa-user-friends icon-input"></span>
      <input type="text" class="form-control" id="input_lastname" name="lastname" value="<?= set_value('lastname', $user->lastname); ?>">
  </div>
  <div class="col-md-4 mb-3">
      <label for="input_rut" class="form-label">RUT<span class="text-danger">*</span></label>
      <i class="fa-solid fa-address-card icon-input"></i>
      <input type="text" class="form-control" id="input_rut" name="rut" value="<?= $user->rut; ?>" <?= session()->get('rol') == 'admin' ? 'readonly disabled' : '' ?>>
  </div>
  <div class="col-md-4 mb-3">
      <label for="sex_select" class="form-label">Sexo</label>
      <select class="form-select" id="sex_select" name="sex" aria-label="Default select example">
        <option value="" <?= $user->sex == '' ? 'selected=true' : null ?> selected>No informar</option>
        <option value="F" <?= $user->sex == 'F' ? 'selected=true' : null ?>>
            Femenino</option>
        <option value="M" <?= $user->sex == 'M' ? 'selected=true' : null ?>>
            Masculino</option>
        <option value="O" <?= $user->sex == 'O' ? 'selected=true' : null ?>>Otro
        </option>
      </select>
  </div>
  <div class="col-md-4 mb-3">
      <label for="birthday_input" class="form-label">Fecha de nacimiento</label>
      <input type="date" class="form-control" id="birthday_input" name="birthday" value="<?= set_value('birthday', $user->birthday); ?>">
  </div>
  <div class="col-md-4 mb-3">
      <label for="input_phone" class="form-label">Teléfono celular<span class="text-danger">*</span></label>
      <div class="input-group">
        <span class="input-group-text">+56 9</span>
        <input type="text" class="form-control" id="input_phone" name="phone" aria-describedby="" value="<?= set_value('phone', $user->phone); ?>" maxlength="8">
      </div>
  </div>
  <div class="col-md-4 mb-3">
      <label for="sector_select" class="form-label">Sector</label>
      <select class="form-select" id="sector_select" name="sector" aria-label="Default select example">
        <option value="urbano" <?= $user->sector == 'urbano' ? 'selected=true' : null ?>>Urbano</option>
        <option value="rural" <?= $user->sector == 'rural' ? 'selected=true' : null ?>>Rural</option>
      </select>
  </div>
  <div class="col-md-8 mb-3">
      <label for="input_address" class="form-label">Dirección<span class="text-danger">*</span></label>
      <i class="fa-solid fa-location-dot icon-input"></i>
      <input type="text" class="form-control" id="input_address" name="address" aria-describedby="" value="<?= set_value('address', old('address') ?? $user->address); ?>">
  </div>
  <div class="col-md-6 mb-3">
      <label for="input_email" class="form-label">Correo electrónico<span class="text-danger">*</span></label>
      <span class="fas fa-envelope icon-input"></span>
      <input type="email" class="form-control" id="input_email" name="email" aria-describedby="" value="<?= $user->email; ?>" readonly disabled>
  </div>
  <div class="col-md-6 mb-3">
      <label for="input_optional_email" class="form-label">Correo opcional</label>
      <span class="fas fa-envelope icon-input"></span>
      <input type="email" class="form-control" id="input_optional_email" name="optional_email" aria-describedby="" value="<?= $user->optional_email; ?>">
  </div>
  <div class="col-md-4 mb-3">
      <label for="native_group_select" class="form-label">Pueblo originario</label>
      <select class="form-select" id="native_group_select" name="id_native" aria-label="Default select example">
        <option value="0">No</option>
        <?= native_group(set_value('id_native', $user->id_native)); ?>
      </select>
  </div>
  <div class="col-md-8">
      <label for="input_agrupation" class="form-label">Agrupación</label>
      <input type="text" class="form-control" id="input_agrupation" name="agrupation" aria-describedby="" value="<?= set_value('agrupation', $user->agrupation); ?>">
      <small class="form-text">*De no pertenecer a alguna, dejar el campo vacio.</small>
  </div>
</div>