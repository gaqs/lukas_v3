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
          <i class="fa-solid fa-check"></i> Confirmar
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

<script>
    $(document).ready(function(){

        $('#users_table').DataTable({
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json",
                "responsive": true
            },
            "bStateSave": true,
            "fnStateSave": function (oSettings, oData) {
                localStorage.setItem('DataTables', JSON.stringify(oData));
            },
            "fnStateLoad": function (oSettings) {
                return JSON.parse(localStoragegetItem('DataTables'));
            }
        });

    });
</script>