<div class="modal fade" id="modal_anular" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirmaci&oacute;n</h5>
        <button type="button" class="close" aria-label="Close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-lg-12 text-center">
          <input type="hidden" id="id_venta_anular">
          <input type="hidden" id="pagina_actual">
          <h2 class="text-center text-muted">Anular venta</h2>
          <p class="lead text-muted text-center" style="display: block;margin:10px">&iquest;Esta seguro&#63;</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-warning" id="eliminadorimagenes" onclick="anular_venta($('#id_venta_anular').val(),$('#pagina_actual').val());">Anular</button>
      </div>
    </div>
  </div>
</div>