<?= $this->extend('web/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>

  <div class="back"></div> <!-- background slider y menu header -->

  <div id="carousel_header" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carousel_header" data-bs-slide-to="0" aria-label="Slide 1" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carousel_header" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="container">
          <div class="d-flex flex-row justify-content-center h-100">

            <div class="lukas-container align-self-center me-3" style="max-width:300px;">
              <img src="<?= base_url('public/img/lukitas_border_2025.png'); ?>" alt="Luquitas" class="w-100">
            </div>
            <div class="text-container align-self-center fw-bolder text-white">
              <div class="mb-2" style="max-width:250px;">
                <img src="<?= base_url('public/img/icons/logo_muni_2.png'); ?>?>" alt="Logo Municipalidad de Puerto Montt" class="mb-2 w-100">
              </div>
              <h5 class="mb-3">
                FONDO CONCURSABLE 2026
              </h5>
              <h1 class="border-white display-3 text-primary mb-4" style="line-height:0.8;">
                <span>LUKAS PARA EMPRENDER</span><br>
              </h1>
              <h5>
                <hr>
                Subdirección de Desarrollo Económico Local<br>
                Dirección de Desarrollo Comunitario
              </h5>
            </div>
            
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="container d-grid">
          <div class="row justify-content-center">
            <div class="col-7 text-center align-self-center">
              <h4 class="text-white"></h4>
              <h5 class="text-white">Lukas para Emprender</h5>
              <h1 class="border-white display-4 fw-boldest passion-one-font text-primary" style="line-height:0.8;">
                BASES DEL CONCURSO
              </h1>
              <hr class="text-white">
              <h5 class="text-white">
                Haga <a href="<?= base_url('public/files/docs/FONDO_CONCURSABLE_LUKASPARAEMPRENDER_2025.pdf?v=0.2'); ?>" target="_blank">CLICK AQUÍ</a> para descargar
              </h5>
              <h6 class="text-white mt-3">Del XX de Porahi al XX de Talvez</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carousel_header" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carousel_header" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div> <!-- end carousel _header -->

  <section id="how" class="bg-light">
    <div class="container pt-5">
      <div class="d-flex flex-column justify-content-center text-center mb-4">
        <h1 class="display-4 passion-one-font mb-0">¿Cómo postular?</h1>
        <small class="text-secondary align-self-center" style="max-width:600px;">Sigue estos tres pasos para participar en el concurso Lukas para Emprender. El proceso comienza el día 15 de noviembre y termina el 15 de diciembre de 2025.</small>
      </div>

      <div class="row">
        <!-- paso 1 -->
        <div class="col-md-12">
          <div class="card ps-0 mb-3">
            <div class="row g-0">
              <div class="col-md-2 bg-danger text-white d-flex justify-content-center rounded-start">
                <h1 class="align-self-center mb-0">Paso 1</h1>
              </div>
              <div class="col-md-10">
                <div class="card-body">
                  <h5 class="card-title">Registrarse es obligatorio</h5>
                  <p class="card-text">Puede crearse una cuenta haciendo <a class="text-decoration-none" href="<?= base_url('auth/register'); ?>">click aquí</a> o iniciar sesion haciendo <a class="text-decoration-none" href="<?= base_url('users'); ?>">click aquí</a> de ya poseer una.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- paso 2 -->
        <div class="col-md-12">
          <div class="card ps-0 mb-3 col-md-12">
            <div class="row g-0">
              <div class="col-md-2 bg-danger text-white d-flex justify-content-center rounded-start">
                <h1 class="align-self-center mb-0">Paso 2</h1>
              </div>
              <div class="col-md-10">
                <div class="card-body">
                  <h5 class="card-title">Leer bases del concurso</h5>
                  <p class="card-text">Lea detenidamente las bases del concurso, las puede descargar desde el siguiente link:</p>
                  <a href="<?= base_url('public/files/docs/FONDO_CONCURSABLE_LUKASPARAEMPRENDER_2025.pdf?v=0.2'); ?>" class="text-decoration-none" target="_blank"> <i class="fa-solid fa-download"></i> Bases del Concurso Lukas para Emprender 2025
                </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- paso 3 -->
        <div class="col-md-12">
          <div class="card ps-0 mb-3">
            <div class="row g-0">
              <div class="col-md-2 bg-danger text-white d-flex justify-content-center rounded-start">
                <h1 class="align-self-center mb-0">Paso 3</h1>
              </div>
              <div class="col-md-10">
                <div class="card-body">
                  <h5 class="card-title">Elegir categoria </h5>
                  <p class="card-text">Luego de crearse una cuenta y leer las bases del concurso, elija una de las 2 categorias a continuación.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
   
  <!-- categorias -->
  <section id="categories" class="bg-light">  
    <div class="container pb-5">   
      <div class="d-flex flex-column justify-content-center text-center mb-4">
        <h1 class="display-4 passion-one-font mb-0">Categorías</h1>
        <small class="text-secondary align-self-center" style="max-width:600px;">
          El concurso Lukas para Emprender cuenta con dos categorías principales según el estado de formalización de tu negocio.
        </small>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3 pe-3 d-flex align-items-stretch">
          <div class="card overflow-hidden card_concurso">
            
            <div class="card-img-wrapper">
              <i class="fa-solid fa-users card-img-wrapper-icon"></i>
              <img src="<?=  base_url('public/img/emprendimiento.png');  ?>" alt="" class="card-img-top"> 
            </div>
            <div class="card-body" style="z-index:1;">
              <h4 class="card-title">Emprendimiento</h4>
              <p class="card-text">Personas naturales, mayores de 18 años de edad, sin iniciación de actividades en 1ª categoría, que poseen un negocio o emprendimiento informal en la comuna de Puerto Montt, con un modelo de negocios definido y que avanza hacia su consolidación, comprometiendo su formalización de iniciando actividades en 1a categoría ante el Servicio de Impuestos Internos (SII).</p>
              <a href="<?= base_url('briefing?survey_id=1'); ?>" class="btn btn-lg btn-primary mb-auto float-end">Postular <i class="fa-solid fa-angles-right fs-6"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 mb-3 ps-3 d-flex align-items-stretch">
          <div class="card overflow-hidden card_concurso">
            <div class="card-img-wrapper">
              <i class="fa-solid fa-building card-img-wrapper-icon"></i>
              <img src="<?=  base_url('public/img/empresa.png');  ?>" alt="" class="card-img-top">
            </div>
            <div class="card-body" style="z-index:1;">
              <h4 class="card-title">Empresa</h4>
              <p class="card-text">Personas naturales o jurídicas con iniciación de actividades en 1ª categoría, con ventas anuales entre 200 a 3.000 UF y con todos los permisos de operación al día al momento del cierre de postulación. Las empresas deben encontrarse formalizadas al momento de postular con una antigüedad mínima de 3 meses y patente municipal vigente al primer semestre del año 2025.</p>
              <a href="<?= base_url('briefing?survey_id=2'); ?>" class="btn btn-lg btn-primary mb-auto float-end">Postular <i class="fa-solid fa-angles-right fs-6"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- video tutorial -->
  <section id="tutorial" class="bg-light bg-opacity-75">
    <div class="container pt-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="d-flex flex-column justify-content-center mb-4">
          <h1 class="display-4 passion-one-font mb-0">Tutorial</h1>
          <p class="text-secondary align-self-center" style="max-width:600px;">Revisa nuestro video tutorial que explica paso a paso el proceso de postulación para el concurso Lukas para Emprender 2026</p>
          <ul>
            <li>Como adjuntar archivos correctamente</li>
            <li>Tips para redactar tus respuestas del formulario</li>
            <li>Como editar tu formulario y enviarlo correctamente</li>
          </ul>

        </div>
        </div>
        <div class="col-md-6">
          <a class="popup-youtube_1 hvr-grow w-100 mb-5" href="https://www.youtube.com/watch?v=yl2YhBGnpcM">
            <i class="fas fa-play-circle icon-play-video"></i>
            <img src="<?= base_url('public/img/back_video_2.png')?>" class="tutorial-video w-100 thumbnail rounded-4" alt="">
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="nosotros" class="bg-white">
    <div class="container my-5">
      <div class="row">
        <div class="col-md-6 d-flex align-items-center pe-5 text-end">
          <div class="row justify-content-center">
            <div class="col-12">
              <h1 class="display-4 passion-one-font lh-1">Lukas para Emprender</h1>
            </div>
            <div class="col-12">
              A contar del año 2009, la Municipalidad de Puerto Montt a través de la Subdirección de
              Desarrollo Económico Local, ha puesto a disposición de la microempresa de la ciudad, un punto
              de atención directo, para apoyo a gestión, capacitación y acceso a nuevas tecnologías de la
              información para dar inicio o fortalecer una actividad económica.
              <br><br>
              Continuando con el apoyo del Municipio a los microempresarios y emprendedores de la comuna,
              este año corresponde a la <b>15ta versión</b> del concurso “Lukas para Emprender” en convenio con la
              Universidad de Los Lagos.
              <br><br>
              <div class="d-flex flex-row justify-content-between text-center">
                <div id="win-people" class="me-5">
                  <h1> +1.380</h1>
                  <small>Emprendimientos y Empresas ganadoras</small>
                </div>
                <div id="win-prices">
                  <h1>+ $1.070 M</h1>
                  <small>En premios otorgados</small>
                </div>
              </div>
            </div>
            <div class="col-12 mt-3 mb-3">
              <a href="#how" class="btn btn-lg btn-primary" type="button" name="button"> <i class="fa-solid fa-right-to-bracket" disabled></i> Quiero Postular!</a>
            </div>
          </div>

        </div>
        <div class="col-md-4">
          <img class="w-100" src="<?= base_url('public/img/people_working.png'); ?>" alt="">
        </div>
      </div>
    </div>
  </section>

  <section id="sponsor" class="bg-white">
    <div class="container">
      <div class="row justify-content-md-center">
        <div class="col-md-5 col-10 align-self-center">
          <a href="https://www.puertomontt.cl/" target="_blank">
            <img src="<?= base_url('public/img/icons/logo_muni_2.png'); ?>" class="w-100 ">
          </a>
        </div>
        <div class="col-md-4 col-7 offset-md-1 align-self-center">
          <a href="https://www.ulagos.cl/" target="_blank">
            <img src="<?= base_url('public/img/icons/loslagos_border.png'); ?>" class="w-100 ">
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="ayuda" class="bg-primary text-white">
    <div class="container my-5 pb-5">
      <div class="row">
        <div class="col-md-12">
          <h5><i class="fa-solid fa-angles-right"></i> Preguntas frecuentes</h5>
        </div>
        <div class="col-md-6">
          <h1 class="display-4 passion-one-font fw-bold lh-1 mb-3">Necesitas<br>ayuda?</h1>
          <p>Puede acercarse a nuestras oficinas ubicadas en:<br><b>Avda. Pdte. Ibáñez 600, 2do piso - Edificio Consistorial II</b>.<br><br>Comunicarse via correo electrónico a:<br> <b>lukasparaemprender@puertomontt.cl</b><br><b>lukasparaemprender@gmail.com</b><br><br>o directamente haciendo click en en botón a continuación.</p>
          <a class="btn btn-light text-primary mb-3" href="<?= base_url('home/help'); ?>"><i class="fa-solid fa-circle-question"></i> Contactar soporte</a>
        </div>
        <div class="col-md-6">
          <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item bg-transparent border border-secondary rounded">
              <h2 class="accordion-header" id="flush-headingOne">
                <button class="accordion-button collapsed bg-primary text-white border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                  1. ¿Que es?
                </button>
              </h2>
              <div id="flush-collapseOne" class="accordion-collapse collapse show" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body text-white">
                Es un financiamiento <b>no reembolsable</b>, que se adjudica al postulante (Persona Natural o Persona Jurídica) por medio de un proceso concursable, destinado a fortalecer emprendimientos, negocios, microempresas permitiendo aumentar su productividad y/o mejorar la calidad de los productos como también servicios. No se trata de un crédito ya que el dinero entregado a los ganadores(as) <b>no debe ser devuelto</b>, pero sí debe ser rendido  el 100%  de acuerdo con el procedimiento establecido para dichos fines. 
                </div>
              </div>
            </div>
            <div class="accordion-item bg-transparent border border-secondary rounded">
              <h2 class="accordion-header" id="flush-headingTwo">
                <button class="accordion-button collapsed bg-primary text-white border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                  2. ¿Cuál es su objetivo?
                </button>
              </h2>
              <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body text-white">
                  Fortalecer y promover la consolidación de microempresas con proyectos de negocio que agreguen valor a
                  la oferta local y tengan un grado de diferenciación importante con los productos y servicios existentes,
                  que se encuentran imposibilitadas de dar por sí mismas el salto de competitividad que les permita
                  capturar una oportunidad de mercado a través de la innovación de productos, servicios y/o procesos,
                  desarrollo de nuevos mercados y consolidación en los actuales.
                </div>
              </div>
            </div>
            <div class="accordion-item bg-transparent border border-secondary rounded">
              <h2 class="accordion-header" id="flush-headingThree">
                <button class="accordion-button collapsed bg-primary text-white border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                  3. ¿Quiénes pueden participar?
                </button>
              </h2>
              <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body text-white">
                  <b>Categoría Emprendimiento</b><br>
                  <ol>
                    <li>Hombres y mujeres sin iniciación de actividades de 1a categoría.</li>
                    <li>Mayores de 18 años cumplidos a la fecha de cierre de la postulación al concurso.</li>
                    <li>Que residan en la comuna de Puerto Montt.</li>
                    <li>Emprendimiento desarrollado en la comuna de Puerto Montt.</li>
                    <li>Comprometido a su formalizacion iniciando actividades en 1era categoria.</li>
                  </ol>
                  <br>
                  <b>Categoría Empresa (Patente Municipal)</b><br>
                  Personas naturales o jurídicas que cumplan los siguientes requisitos<br>
                  <ol>
                    <li>Personas naturales con iniciación de actividades en 1era categoria.</li>
                    <li>Con ventas anuales entre 200 y 3000 UF.</li>
                    <li>Con todos los permisos de operacion al dia, al cierre de la postulación.</li>
                    <li>Empresas formalizadas al momento de postular con una antiguedad minima de 3 meses</li>
                    <li>Con patente municipal vigente al primer semestre del año 2025.</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


<?=  $this->endSection() ?>