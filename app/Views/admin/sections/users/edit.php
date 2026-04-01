<?= $this->extend('admin/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ;?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/users') ?>">Usuarios</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar usuario</li>
        </ol>
    </nav>
</div>

<div class="container">
    <div class="row">
        <div class="card p-0 mb-3">
          <div class="card-header pt-3">
            <h5><i class="fas fa-pen-square"></i> Datos Básicos</h5>
          </div>
          <form action="<?= base_url('admin/users/update/'.$user->id) ?>" method="POST">
            <div class="card-body">
    
                <?php showFlashMessage('user'); ?>
                <?php showFlashMessage('bank'); ?>

                <!-- Datos basicos del usuario desde perfil -->
                <input type="hidden" name="id" value="<?= $user->id ?>">
                <?= view('web/sections/profile/user') ?>

                <!-- Datos basicos del banco desde perfil -->
                 <input type="hidden" name="bank_id" value="<?= $bank->id ?>">
                <?= view('web/sections/profile/bank') ?>

                <!-- Agregar cambio de contraseña -->

                <button class="btn btn-lg btn-success float-end mb-3" type="submit">
                  <i class="fa-solid fa-floppy-disk"></i> Guardar
                </button>
            
            </div>
          </form>
        </div>
      </div>
</div>





<?= $this->endSection() ?>