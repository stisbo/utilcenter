function login_cliente() {
  var email = $('#email').val();
  var pass = $('#pass').val();
  console.log(email, pass);
  var parametros = { 'email': email, 'pass': pass };
  $.ajax({
    type: "POST",
    url: "login.php",
    data: parametros,
    dataType: 'json',
    beforeSend: function (objeto) {
      $("#respuesta_server").html("Mensaje: Cargando de vuelta...");
    },
    success: function (datos) {
      // console.log('login::',datos);
      if (datos.status) {
        const mensaje = datos.msg ?? 'BIENVENIDO (A)';
        $("#respuesta_server").css("color", "green");
        $("#respuesta_server").css("text-transform", "uppercase");
        $("#respuesta_server").html(mensaje + " <br>" + datos.nombres);

        var storage;
        try {
          if (localStorage.getItem) {

            // ,'nombres'=> $nombres,'idcliente'=> $idcliente,'paterno'=> $paterno,'materno'=> $materno,'cedula'=> $cedula,'celular'=> $celular,'nits'=> $nits,'email'=> $email,'razon'=> $razon,'domicilio'=> $domicilio,'latitud'=> $latitud,'longitud'=> $longitud

            var nombre_cliente = localStorage.getItem('user_cliente');
            if (nombre_cliente == null) {
              localStorage.removeItem('user_cliente');
            }
            localStorage.setItem('user_cliente', datos.nombres);

            var id_cliente = localStorage.getItem('user_id_cliente');
            if (id_cliente == null) {
              localStorage.removeItem('user_id_cliente');
            }
            localStorage.setItem('user_id_cliente', datos.idcliente);
            // nuevos datos
            var paterno = localStorage.getItem('user_paterno');
            if (paterno == null) {
              localStorage.removeItem('user_paterno');
            }
            localStorage.setItem('user_paterno', datos.paterno);

            var materno = localStorage.getItem('user_materno');
            if (materno == null) {
              localStorage.removeItem('user_materno');
            }
            localStorage.setItem('user_materno', datos.materno);

            var cedula = localStorage.getItem('user_cedula');
            if (cedula == null) {
              localStorage.removeItem('user_cedula');
            }
            localStorage.setItem('user_cedula', datos.cedula);

            var celular = localStorage.getItem('user_celular');
            if (celular == null) {
              localStorage.removeItem('user_celular');
            }
            localStorage.setItem('user_celular', datos.celular);

            var nits = localStorage.getItem('user_nits');
            if (nits == null) {
              localStorage.removeItem('user_nits');
            }
            localStorage.setItem('user_nits', datos.nits);

            var email = localStorage.getItem('user_email');
            if (email == null) {
              localStorage.removeItem('user_email');
            }
            localStorage.setItem('user_email', datos.email);

            var razon = localStorage.getItem('user_razon');
            if (razon == null) {
              localStorage.removeItem('user_razon');
            }
            localStorage.setItem('user_razon', datos.razon);

            var domicilio = localStorage.getItem('user_domicilio');
            if (domicilio == null) {
              localStorage.removeItem('user_domicilio');
            }
            localStorage.setItem('user_domicilio', datos.domicilio);

            var latitud = localStorage.getItem('user_latitud');
            if (latitud == null) {
              localStorage.removeItem('user_latitud');
            }
            localStorage.setItem('user_latitud', datos.latitud);

            var longitud = localStorage.getItem('user_longitud');
            if (longitud == null) {
              localStorage.removeItem('user_longitud');
            }
            localStorage.setItem('user_longitud', datos.longitud);

            var pago = localStorage.getItem('user_pago');
            if (pago == null) {
              localStorage.removeItem('user_pago');
            }
            localStorage.setItem('user_pago', datos.pago);

            // sobre los montos

            var normal = localStorage.getItem('user_normal');
            if (normal == null) {
              localStorage.removeItem('user_normal');
            }
            localStorage.setItem('user_normal', datos.normal);

            var medio = localStorage.getItem('user_medio');
            if (medio == null) {
              localStorage.removeItem('user_medio');
            }
            localStorage.setItem('user_medio', datos.medio);

            var alto = localStorage.getItem('user_alto');
            if (alto == null) {
              localStorage.removeItem('user_alto');
            }
            localStorage.setItem('user_alto', datos.alto);

            var descuento = localStorage.getItem('user_descuento');
            if (descuento == null) {
              localStorage.removeItem('user_descuento');
            }
            localStorage.setItem('user_descuento', datos.descuento);

            var idPrecio = localStorage.getItem('user_idprecio');
            if (idPrecio == null) {
              localStorage.removeItem('user_idprecio');
            }
            localStorage.setItem('user_idprecio', datos.idPrecio);

            var descripcionPrecio = localStorage.getItem('user_descripcionprecio');
            if (descripcionPrecio == null) {
              localStorage.removeItem('user_descripcionprecio');
            }
            localStorage.setItem('user_descripcionprecio', datos.descripcionPrecio);

          }
        } catch (e) {
          storage = {};
        }
        console.log("redireccionar");
        setTimeout(redireccionar, 2000);
      } else {
        const mensaje = datos.msg ?? 'La contraseña no es válida';
        $("#respuesta_server").css("color", "red");
        $("#respuesta_server").css("text-transform", "uppercase");
        $("#respuesta_server").html(mensaje);
      }
    }
  });
}

function registrar_cliente() {
  $("#respuesta_server").css("color", "green");
  $("#respuesta_server").css("text-transform", "uppercase");
  var email = $('#email').val();
  var pass = $('#pass').val();
  console.log(email, pass);
  console.log(email.length, pass.length);
  if (pass.length < 6) {
    alertify.error('Contraseña debe tener al menos 6 caracteres');
    console.log("Contraseña debe tener al menos 6 caracteres");
    return;
  }
  var nombre = $('#nombre').val();
  var parametros = { 'email': email, 'pass': pass, 'nombre': nombre };
  $.ajax({
    type: "POST",
    url: "guardar_cliente.php",
    data: parametros,
    dataType: 'json',
    beforeSend: function (objeto) {
      $("#respuesta_server").html("Mensaje: Registrando...");
    },
    success: function (datos) {
      if (datos.status) {
        $("#respuesta_server").html("USUARIO REGISTRADO: <br>" + datos.cliente);
        var storage;
        try {
          if (localStorage.getItem) {
            var nombre_cliente = localStorage.getItem('user_cliente');
            if (nombre_cliente == null) {
              localStorage.removeItem('user_cliente');
            }
            localStorage.setItem('user_cliente', datos.cliente);
            var id_cliente = localStorage.getItem('user_id_cliente');
            if (id_cliente == null) {
              localStorage.removeItem('user_id_cliente');
            }
            localStorage.setItem('user_id_cliente', datos.idcliente);
          }
        } catch (e) {
          storage = {};
        }
        console.log("redireccionar local prueba");
        // setTimeout(redireccionar, 1500);
        setTimeout(redireccionar, 2000);
      } else {
        // estilo color rojo
        $("#respuesta_server").css("color", "red");

        $("#respuesta_server").html("ERROR: " + datos.msg ?? "REGISTRO NO EXITOSO");
      }
    }
  });
}

function redireccionar() {
  window.location.href = "../../index.php";
}

function comprobar() {
  var email = $('#email_conf').val();

  var parametros = { 'email': email };

  $.ajax({
    type: "POST",
    url: "buscar_cliente.php",
    data: parametros,
    dataType: 'json',
    beforeSend: function (objeto) {
      $("#respuesta_servicio").html("Mensaje: Cargando de vuelta...");
    },
    success: function (datos) {
      if (datos.confirma == 1) {
        $("#respuesta_servicio").html("CORREO ENVIADO");
        setTimeout(cerrar_modal, 2000);
      } else if (datos.confirma == 10) {
        $("#respuesta_servicio").html("NO SE ENVIO EL CORREO PARA RECUPERAR");
      } else {
        $("#respuesta_servicio").html("USUARIO NO REGISTRADO");
      }
    }
  });
}

function cerrar_modal() {
  $('#exampleModal').modal('hide');
  $('#exampleModal').modal('toggle');
  $('#email_conf').val('');
  $("#respuesta_servicio").html('');
}

function restaurar_cliente() {
  console.log('confirmando cuenta');
  var email = $('#email').val();
  var idcliente = $('#idcliente').val();
  var pass = $('#pass').val();
  var pass_conf = $('#pass_conf').val();
  var parametros = { 'email': email, 'idcliente': idcliente, 'pass': pass, 'pass_conf': pass_conf };
  console.log(parametros);
  if (pass === pass_conf && pass.length > 0) {
    console.log('Por enviar datos');
    $.ajax({
      type: "POST",
      url: "restablecer.php",
      data: parametros,
      dataType: 'json',
      beforeSend: function (objeto) {
        console.log("Mensaje: Cargando de vuelta...");
      },
      success: function (datos) {
        if (datos.confirma) {
          swal({
            title: "Listo",
            text: "Contrase\u00F1a actualizada",
            icon: "success",
            button: "CERRAR",
          });
          setTimeout(ir_login, 3000);
        } else {
          swal({
            title: "Aviso",
            text: "Contrase\u00F1a no actualizada",
            icon: "warning",
            button: "CERRAR",
          });
        }
      }
    });
  } else {
    swal({
      title: "Aviso",
      text: "Contrase\u00F1a no valida",
      icon: "warning",
      button: "CERRAR",
    });
  }
}

function ir_login() {
  window.location.href = "./index.php";
}

$(function () {
  $('.validate-form').on('submit', function (e) {
    e.preventDefault();
    registrar_cliente();
  });
});
