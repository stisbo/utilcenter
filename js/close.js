function cerra_session() {
  var nombre_cliente = localStorage.getItem("user_cliente");
  if (nombre_cliente == null) {
    localStorage.removeItem("user_cliente");
  }
  localStorage.setItem("user_cliente", "");

  localStorage.removeItem('selected_store');

  var id_cliente = localStorage.getItem("user_id_cliente");
  if (id_cliente == null) {
    localStorage.removeItem("user_id_cliente");
  }
  localStorage.setItem("user_id_cliente", 0);

  var paterno = localStorage.getItem("user_paterno");
  if (paterno == null) {
    localStorage.removeItem("user_paterno");
  }
  localStorage.setItem("user_paterno", "");

  var materno = localStorage.getItem("user_materno");
  if (materno == null) {
    localStorage.removeItem("user_materno");
  }
  localStorage.setItem("user_materno", "");

  var cedula = localStorage.getItem("user_cedula");
  if (cedula == null) {
    localStorage.removeItem("user_cedula");
  }
  localStorage.setItem("user_cedula", 0);

  var celular = localStorage.getItem("user_celular");
  if (celular == null) {
    localStorage.removeItem("user_celular");
  }
  localStorage.setItem("user_celular", 0);

  var nits = localStorage.getItem("user_nits");
  if (nits == null) {
    localStorage.removeItem("user_nits");
  }
  localStorage.setItem("user_nits", 0);

  var email = localStorage.getItem("user_email");
  if (email == null) {
    localStorage.removeItem("user_email");
  }
  localStorage.setItem("user_email", "");

  var razon = localStorage.getItem("user_razon");
  if (razon == null) {
    localStorage.removeItem("user_razon");
  }
  localStorage.setItem("user_razon", "");

  var domicilio = localStorage.getItem("user_domicilio");
  if (domicilio == null) {
    localStorage.removeItem("user_domicilio");
  }
  localStorage.setItem("user_domicilio", "");

  var latitud = localStorage.getItem("user_latitud");
  if (latitud == null) {
    localStorage.removeItem("user_latitud");
  }
  localStorage.setItem("user_latitud", "");

  var longitud = localStorage.getItem("user_longitud");
  if (longitud == null) {
    localStorage.removeItem("user_longitud");
  }
  localStorage.setItem("user_longitud", "");

  var usuario = localStorage.getItem("user_usuario");
  if (usuario == null) {
    localStorage.removeItem("user_usuario");
  }
  localStorage.setItem("user_usuario", "");
  console.log("cerrado js main");

  cerrarSesion();
  // window.location.href = "./index.php";
}

function validarEmail(valor) {
  if (
    /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i.test(
      valor
    )
  ) {

    console.log("La dirección de email " + valor + " es correcta!.");
    var parametros = { email: valor };
    $.ajax({
      type: "POST",
      url: "./main/php/suscribirse.php",
      data: parametros,
      dataType: "json",
      beforeSend: function (objeto) {
        console.log("Mensaje: Solicitando suscripcion...");
        $("#boton_suscribirse").hide();
        $("#suscribiendo").show();
      },
      success: function (datos) {
        if (datos.confirma) {
          avisos_confirmacion(datos.mensaje, "success");
        } else {
          avisos_confirmacion(datos.mensaje, "info");
        }
        document.getElementById("formSuscriptor").reset();
        $("#boton_suscribirse").show();
        $("#suscribiendo").hide();
      },
    });
  } else {
    avisos_alerta("La dirección de email es incorrecta!");
  }
}

function avisos_confirmacion(texto, icono) {
  swal({
    title: "Listo!",
    text: texto,
    icon: icono,
    dangerMode: true,
  });
}

function avisos_alerta(texto) {
  swal({
    title: "Aviso!",
    text: texto,
    icon: "warning",
    dangerMode: true,
  });
}
