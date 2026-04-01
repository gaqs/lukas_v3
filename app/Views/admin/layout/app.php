<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta http-equiv="Expires" content="Thursday, 25-Nov-20 00:00:00 GMT">
    <meta http-equiv="Last-Modified" content="Saturday, 5-Sep-20 14:33:00 GMT">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash(); ?>" >

    <!-- Primary Meta Tags -->
    <title>Administrador Luka$ para Emprender</title>
    <meta name="title" content="...">
    <meta name="description" content="...">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://default.com/">
    <meta property="og:title" content="...">
    <meta property="og:description" content="...">
    <meta property="og:image" content="<?= base_url('img/default.jpg');?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://default.com/">
    <meta property="twitter:title" content="...">
    <meta property="twitter:description" content="...">
    <meta property="twitter:image" content="<?= base_url('img/default.jpg');?>">

    <!-- Icon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('img/icons/puerto_logo.png');?>">

    <!-- Preload Font -->
    <link rel="preload" href="<?= base_url('fonts/poppins-light-webfont.woff2') ?>" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?= base_url('fonts/poppins-semibold-webfont.woff2') ?>" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?= base_url('fonts/passionone-bold-webfont.woff2') ?>" as="font" type="font/woff2" crossorigin="anonymous">
    
		<!-- Css -->
    <link rel="stylesheet" type="text/css" href="<?= base_url('dist/bootstrap-5.3.8/css/bootstrap.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('dist/fontawesome-free-7.1.0/css/all.css?v=0.1');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('dist/animate.css-4.1.1/animate.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('dist/hover-2.3.1/css/hover.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('dist/datatables-2.3.7/datatables.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('css/style.css?v=0.13');?>">

    <!-- Scripts -->
    <script type="text/javascript" src="<?= base_url('js/jquery-4.0.0.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('dist/datatables-2.3.7/datatables.js'); ?>" ></script>

  </head>
    <body id="admin">

        <div class="topbar d-flex justify-content-between">
            <i class="fa-solid fa-bars toggle-btn" id="toggleSidebar"></i>

            <div class="d-flex align-items-center fa-hand-pointer dropdown-toggle finger-cursor" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="circle d-flex align-items-center justify-content-center me-2">
                    <?= substr(session()->get('name'),0,1)  ?>
                </div>
                <div class="user_profile_name">
                    <?=  session()->get('name').' '.session()->get('lastname') ?>
                </div>
            </div>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="<?= base_url('profile') ?>">Perfil</a>
                </li>
                <li><a class="dropdown-item" href="<?= base_url('admin') ?>">Administración</a></li>
                <li>
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#alert_modal" data-bs-type="alert" data-bs-message="¿Está seguro que desea cerrar su sesión actual?" data-bs-link="<?= base_url('auth/logout'); ?>" style="cursor: pointer;">
                    Cerrar sesión
                    </a>
                </li>
            </ul>
        </div>

        <div class="container_admin container-fluid">
            <?=  $this->include('admin/layout/sidebar'); ?>
            <main class="content">
                <?= $this->renderSection('main') ?>
            </main>
        </div>

        <?=  $this->include('admin/layout/footer'); ?>

    </body>
    <script>
        const toggle = document.getElementById("toggleSidebar");
        const sidebar = document.getElementById("sidebar");

        toggle.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
        });
    </script>

    <script type="text/javascript" src="<?= base_url('dist/bootstrap-5.3.8/js/bootstrap.bundle.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('js/script.js?v=0.23'); ?>"></script>
    <script type="module" src="<?= base_url('js/modules.js?v=0.19'); ?>"></script>
    <script type="module">
    //mensajes de error y exito en popup
    var success = '<?= session()->get('yeah') ?>';
    var failure = '<?= session()->get('ohfuck') ?>';
    if (success != '') {
        showInfoModal('success',success);
    }
    if (failure != '') {
        showInfoModal('error',failure);
    }
  </script>
</html>