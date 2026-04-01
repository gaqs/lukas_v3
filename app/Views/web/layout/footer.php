<!-- Modal de mensajes de alerta -->
<div class="modal fade alert_modal" id="alert_modal" tabindex="-1" aria-labelledby="alert_modal_label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="alert_modal_label">
          <i class="fa-solid fa-triangle-exclamation"></i> Atención
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close" name="button"></button>
      </div>

      <div class="modal-body px-3">
        <!---->
      </div>

      <div class="modal-footer d-none border-0">
        <a href="#" type="button" class="btn btn-primary modal-link btn_confirm" name="button">
          Confirmar
        </a>

        <form action="#" class="modal-form d-none" method="POST">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary" name="button">
            Confirmar
          </button>
        </form>
        <button type="button" class="btn btn-secondary btn_confirm" name="button" data-bs-dismiss="modal">
            Cancelar
        </button>
      </div>
      
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="page-footer font-small mdb-color pt-4 mt-0 text-white" style="background-color:#202020;">
  <div class="container text-start">
    <div class="row text-start mt-3 pb-3">
      <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
        <h6 class="text-uppercase mb-4 font-weight-bold">DIDECO</h6>
        <p>
        <address>
          <strong>Subdirección de Desarrollo Económico Local<br>Dirección de Desarrollo Comunitario</strong>
          <br>
          <a href="https://www.puertomontt.cl/unidades-municipales/dideco/" target="_blank">Más información</a>
        </address>
        </p>
      </div>
      <div class="col-md-5 col-lg-4 col-xl-4 mx-auto mt-4">
        <h6 class="text-uppercase mb-4 font-weight-bold">CONTACTO</h6>
        <p><i class="fa fa-home mr-3"></i> Av. Presidente Ibañez #600.<br>Edificio Consistorial II<br></p>
        <p><i class="fa fa-envelope mr-3"></i> lukasparaemprender@puertomontt.cl<br><i class="fa fa-envelope mr-3"></i> lukasparaemprender@gmail.com</p>
        <p><i class="fa fa-phone mr-3"></i> (+65) 2 261315<br><i class="fa fa-phone mr-3"></i> (+65) 2 261306</p>
        <p></p>
      </div>
      <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
        <h6 class="text-uppercase mb-4 font-weight-bold">Links Útiles</h6>
        <p><a class="text-decoration-none" href="https://www.puertomontt.cl/" target="_blank">Municipalidad Puerto Montt</a></p>
        <p><a class="text-decoration-none" href="http://www.ulagos.cl/" target="_blank">Universidad de los Lagos</a></p>
        <p><a class="text-decoration-none" href="http://www.ulagos.cl/category/campus-pto-montt/" target="_blank">ULL Campus Puerto Montt</a></p>
        <p><a class="text-decoration-none" href="<?= base_url('admin/login'); ?>" target="_blank" class="">Acceso Administrador</a></p>
      </div>
    </div>
    <hr>
    <div class="row d-flex align-items-center pb-2">
      <div class="col-md-12 col-lg-12">
        <small class="text-center text-md-left"><b> Gustavo Quilodrán Sanhueza</b> | SUBDEL | Municipalidad de Puerto Montt | contact: gaqs.02@gmail.com</small>
      </div>
    </div>
  </div>
</footer>
