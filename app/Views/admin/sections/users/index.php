<?= $this->extend('admin/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ;?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Usuarios</li>
        </ol>
    </nav>
</div>
<div class="container">
    <div class="row my-3">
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

                            <a class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#alert_modal" data-bs-type="form" data-bs-message="¿Está seguro de querer eliminar este usuario?" data-bs-link="'.base_url('admin/users/delete/'.$user->id).'" style="cursor: pointer;">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                            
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