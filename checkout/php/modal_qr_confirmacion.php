<div class="modal fade" id="modalConfirmacionQr" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirmaci&oacute;n de pago</h5>
        <button type="button" class="close" id="cerrar_modal_confirmacion_sup" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-lg-12 col-md-12 col-sm-12 text-center">
          <div class="row">
            <div class="col-sm-6">
              <output id="mensaje_pago" style="font-size:150%; font-weight: bold; color: #000000;">Escanea el c&oacute;digo QR con la aplicaci&oacute;n de tu banco para realizar el pago</output>
              <div id="tipo_pago_indicado">
                <img id="bcpImageQrCheckOut" src="" class="img-responsive imagen" style="width: 100%; display:block; margin:auto;" alt="">
              </div>
            </div>
            <div class="col-sm-6">
              <img src="./img/leergif.gif" class="img-responsive imagen" style="width: 50%; display:block; margin:auto;" alt="">
              <output id="mensaje_monto" style="font-size:150%; font-weight: bold; color: #000000;">Esperando el pago de: 0</output>
              <img src="./img/popup.gif" id="imagen_de_aviso" class="img-responsive imagen" style="width: 50%; display:block; margin:auto;" alt="">
              <output id="mensaje_confirmacion" style="font-size:150%; font-weight: bold; color: #000000;">No cierre esta ventana si realizo el pago, espere la confirmaci&oacute;n (Estamos verificando la transacci&oacute;n, esta operaci&oacute;n puede tardar algunos minutos). </output>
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