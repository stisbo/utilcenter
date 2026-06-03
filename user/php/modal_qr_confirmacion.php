<div class="modal fade" id="modalConfirmacionQr" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirmaci&oacute;n de pago</h5>
        <button type="button" class="close" id="cerrar_modal_confirmacion_sup" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-lg-12 text-center">
          <input type="hidden" id="id_venta">
          <input type="hidden" id="estado_venta">
          <input type="hidden" id="opera_venta">
          <div class="row">
            <div class="col-sm-6">
              <output style="font-size:150%; font-weight: bold; color: #000000;">Escanea el c&oacute;digo QR con la aplicación de tu banco para realizar el pago</output>
              <img id="bcpImageQr" src="" class="img-responsive imagen" style="width: 100%; display:block; margin:auto;" alt="">
            </div>
            <div class="col-sm-6">
              <img src="../img/leergif.gif" class="img-responsive imagen" style="width: 50%; display:block; margin:auto;" alt="">
              <output id="mensaje_monto" style="font-size:150%; font-weight: bold; color: #000000;">Esperando el pago de: 0</output>
              <img src="../img/popup.gif" id="imagen_de_aviso" class="img-responsive imagen" style="width: 50%; display:block; margin:auto;" alt="">
              <output style="font-size:150%; font-weight: bold; color: #000000;">No cierre esta ventana si realizo el pago, espere la confirmaci&oacute;n. </output>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" id="cerrar_modal_confirmacion_inf">Cerrar</button>
        <!-- <button type="button" class="btn site-btn">Save changes</button> data-dismiss="modal-->
      </div>
    </div>
  </div>
</div>