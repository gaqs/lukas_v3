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
    <title>Luka$ para Emprender</title>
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
    <link rel="stylesheet" type="text/css" href="<?= base_url('css/dashboard.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('css/style.css?v=0.09');?>">

    <!-- Scripts -->
    <script type="text/javascript" src="<?= base_url('js/jquery-4.0.0.min.js'); ?>"></script>

  </head>

  <body>
    <header>
      <?= $this->include('web/layout/navbar') ?>
    </header>
    <main role="main" class="main-container">
      <?= $this->renderSection('main') ?>
    </main>
    <footer>
      <?= $this->include('web/layout/footer') ?>
    </footer>
  </body>

  <script type="text/javascript" src="<?= base_url('dist/bootstrap-5.3.8/js/bootstrap.bundle.js'); ?>"></script>
  <script type="text/javascript" src="<?= base_url('js/script.js?v=0.09'); ?>"></script>
  <script type="module">
      //Trigger de los Toast
    const toastElList = document.querySelectorAll('.toast')
    const option = [];
    const toastList = [...toastElList].map(toastEl => new bootstrap.Toast(toastEl, option))

    //muestra popup con mensaje de exito o error desde 
    function showInfoToast(type, message){
      var toastEl = document.getElementById('alert_toast');
      const header = toastEl.querySelector('.toast-header');
      const body = toastEl.querySelector('.toast-body');

      toastEl.classList.remove('text-white', 'bg-success', 'bg-danger');
      header.classList.remove('text-white', 'bg-success', 'bg-danger');

      if (type === 'success') {
        toastEl.classList.add('text-bg-success');
      } else if (type === 'error') {
        toastEl.classList.add('text-bg-danger');
      }
      body.innerHTML = message;
      const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
      toast.show();
    }

      //mensajes de error y exito en popup
    var success = '<?= session()->get('yeah') ?>';
    var failure = '<?= session()->get('ohfuck') ?>';
    if (success != '') {
      showInfoToast('success',success);
    }
    if (failure != '') {
      showInfoToast('error',failure);
    }
  </script>
</html>