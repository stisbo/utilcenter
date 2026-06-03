<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content modal-wrap-login100">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Recuperar cuenta</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-lg-12 text-center">
          <div class="row">
            <div class="col-sm-12">
              <div class="wrap-input100 validate-input">
                <input class="input100" type="text" name="email_conf" id="email_conf">
                <span class="focus-input100" data-placeholder="Email"></span>
              </div>
            </div>
            <br>
            <div class="col-sm-12">
              <div class="validate-input">
                <button type="button" class="btn btn-main" onclick="comprobar()">Enviar</button>
              </div>
            </div>
          </div>
          <div class="row" id="respuesta_servicio">

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>