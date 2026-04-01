<?php $uri = service('uri');?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary">
  <div class="container">
    <div>
      <small>
        <ul class="navbar-nav text-secondary">
          <li>
            <div class="d-md-inline d-block">
              <i class="fas fa-landmark me-1"></i>Municipalidad de Puerto Montt
            </div>
            <div class="d-md-inline d-block">
              <i class="fa fa-envelope ms-md-3 me-2"></i>lukasparaemprender@puertomontt.cl
            </div>
            <div class="d-md-inline d-block">
              <i class="fa fa-phone ms-md-3 me-1"></i> (+65) 2 261315
            </div>
          </li>
        </ul>
      </small>
    </div>
  </div>
</nav>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('/'); ?>"><strong>LUKAS</strong> PARA EMPRENDER</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar_content" aria-controls="navbar_content" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbar_content">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= ($uri->getSegment(1) == '' ? 'active' : null) ?>"  href="<?= base_url();?>">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-primary <?= ($uri->getSegment(1) == 'noticias' ? 'active' : null) ?>"  href="<?= base_url('#how'); ?>"><strong>¿Como postular?</strong></a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($uri->getSegment(1) == 'catalogo' ? 'active' : null) ?>"  href="<?= base_url('#nosotros'); ?>">Nosotros</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($uri->getSegment(1) == 'nosotros' ? 'active' : null) ?>"  href="<?= base_url('#ayuda'); ?>">Ayuda</a>
        </li>

        <?php if( session()->get('loggedIn') ):?>

          <li class="nav-item dropdown nav_register">
            <a class="nav-link dropdown-toggle fw-boldest text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= session()->get('name').' '.session()->get('lastname') ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="<?= base_url('profile'); ?>">Perfil</a></li>
              <?php if( session()->get('role') == 'admin'): ?>
                <li><a class="dropdown-item" href="<?= base_url('admin'); ?>">Administración</a></li>
              <?php endif; ?>
              <li>
                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#alert_modal" data-bs-type="alert" data-bs-message="¿Está seguro que desea cerrar su sesión actual?" data-bs-link="<?= base_url('auth/logout'); ?>" style="cursor: pointer;">
                  Cerrar sesión
                </a>
              </li>
            </ul>
          </li>

        <?php else: ?>

          <li class="nav-item nav_register">
            <a class="nav-link"  href="<?= base_url('auth/email_validation'); ?>">
              <i class="fas fa-user-plus ml-1"></i> Registrarse
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link active fw-boldest" href="<?= base_url('auth/login'); ?>">
              <i class="fas fa-sign-in-alt ml-1"></i> Iniciar sesión
            </a>
          </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
