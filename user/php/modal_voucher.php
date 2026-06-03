<div class="modal fade" id="modalvoucher" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Captura del resivo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-lg-12 text-center">
          <input type="hidden" id="id_venta_voucher">
          <input type="hidden" id="pagina_venta_voucher">
          <input type="hidden" id="estado_venta_voucher">
          <div class="row">
              <div class="col-sm-12">
                <input class="btn btn-success" id="inputFileToLoad" accept="image/*" type="file" onchange="encodeImageFileAsURL();">
                <textarea id="inputFileToLoad64" style="display: none;"> </textarea>
              </div>
          </div>
          <div class="row">
              <div class="col-sm-12" id="img_voucher_indicado">
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-warning" onclick="voucher_venta($('#id_venta_voucher').val(),$('#pagina_venta_voucher').val());">Guardar</button>
      </div>
    </div>
  </div>
</div>