<?= $this->extend('admin/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ;?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>
</div>
<div class="container">
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-success overflow-hidden h-100">
                <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fas fa-fw fa-users"></i>
                    </div>
                    <div class="mr-5 py-1"><?= $qty_users ?> Usuarios</div>
                </div>
                <a href="<?= base_url('admin/users'); ?>" class="card-footer text-white clearfix small z-1">
                    <span class="float-left">View Details</span>
                    <span class="float-right">
                        <i class="fas fa-angle-right"></i>
                    </span>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-primary overflow-hidden h-100">
                <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fas fa-paste"></i>
                    </div>
                    <div class="mr-5 py-1"><?= $qty_post ?> Postulaciones enviadas</div>
                </div>
                <a href="<?= base_url('admin/surveys'); ?>" class="card-footer text-white clearfix small z-1">
                    <span class="float-left">View Details</span>
                    <span class="float-right">
                        <i class="fas fa-angle-right"></i>
                    </span>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-warning overflow-hidden h-100">
                <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div class="mr-5 py-1"><?= $qty_1 ?> Emprendimientos</div>
                </div>
                <a href="<?= base_url('admin/surveys/show/1'); ?>" class="card-footer text-white clearfix small z-1">
                    <span class="float-left">View Details</span>
                    <span class="float-right">
                        <i class="fas fa-angle-right"></i>
                    </span>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger overflow-hidden h-100">
                <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div class="mr-5 py-1"><?= $qty_2 ?> Empresas</div>
                </div>
                <a href="<?= base_url('admin/surveys/show/2'); ?>" class="card-footer text-white clearfix small z-1">
                    <span class="float-left">View Details</span>
                    <span class="float-right">
                        <i class="fas fa-angle-right"></i>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <div class="row my-3">
        <span class="mb-3">Ultimos usuarios registrados</span>
        <table id="users_table" class="table table-striped display responsive w-100 align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Creado</th>
                <th>Última actualización</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>

          <?php
            foreach ($users as $user) {

              echo '<tr>
                      <td>'.$user->id.'</td>
                      <td>'.$user->name.'</td>
                      <td>'.$user->lastname.'</td>
                      <td>'.$user->email.'</td>
                      <td>'.$user->created_at.'</td>
                      <td>'.$user->updated_at.'</td>
                      <td class="text-center">
                        <div class="btn-group" role="group" aria-label="Acción">
                          <a class="btn btn-primary" id="edit_survey" href="'.base_url('admin/users/edit/'.$user->id).'"><i class="fa-solid fa-pen-to-square"></i></a>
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
                <th>Correo</th>
                <th>Creado</th>
                <th>Última actualización</th>
                <th>Acción</th>
            </tr>
        </tfoot>
        </table>

    </div>


</div>

<?= $this->endSection() ?>