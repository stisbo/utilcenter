var mapaPerfil;
var marcadorPerfil;

$(document).ready(function () {
  var storage;
  try {
    if (localStorage.getItem) {
      var nombre_cliente = localStorage.getItem("user_cliente");
      if (nombre_cliente == null) {
        nombre_cliente = "";
      }

      var id_cliente = localStorage.getItem("user_id_cliente");
      if (id_cliente == null) {
        id_cliente = 0;
      }
    }
  } catch (e) {
    storage = {};
  }
  $("#user_cliente").val(nombre_cliente);
  if (nombre_cliente == "" && id_cliente == 0) {
    $("#inicio_sesion").show();
    $("#fin_sesion").hide();
  } else {
    $("#inicio_sesion").hide();
    $("#fin_sesion").show();
    datos_cliente(id_cliente);
  }

  cargarCarritoStorage();

  $("#informacion_cliente").submit(function (e) {
    e.preventDefault();
    var formData = $("#informacion_cliente").serialize();
    console.log(formData);
    $.ajax({
      type: "POST",
      url: "./php/guardar_cliente_edit.php",
      data: formData,
      dataType: "json",
      beforeSend: function (objeto) {
        console.log("Mensaje: Cargando de vuelta...");
      },
      success: function (datos) {
        if (datos.confirma) {
          var storage;
          try {
            if (localStorage.getItem) {
              var nombre_cliente = localStorage.getItem("user_cliente");
              if (nombre_cliente == null) {
                localStorage.removeItem("user_cliente");
              }
              localStorage.setItem("user_cliente", datos.nombres);

              var id_cliente = localStorage.getItem("user_id_cliente");
              if (id_cliente == null) {
                localStorage.removeItem("user_id_cliente");
              }
              localStorage.setItem("user_id_cliente", datos.idcliente);
              // nuevos datos
              var paterno = localStorage.getItem("user_paterno");
              if (paterno == null) {
                localStorage.removeItem("user_paterno");
              }
              localStorage.setItem("user_paterno", datos.paterno);

              var materno = localStorage.getItem("user_materno");
              if (materno == null) {
                localStorage.removeItem("user_materno");
              }
              localStorage.setItem("user_materno", datos.materno);

              var cedula = localStorage.getItem("user_cedula");
              if (cedula == null) {
                localStorage.removeItem("user_cedula");
              }
              localStorage.setItem("user_cedula", datos.cedula);

              var celular = localStorage.getItem("user_celular");
              if (celular == null) {
                localStorage.removeItem("user_celular");
              }
              localStorage.setItem("user_celular", datos.celular);

              var nits = localStorage.getItem("user_nits");
              if (nits == null) {
                localStorage.removeItem("user_nits");
              }
              localStorage.setItem("user_nits", datos.nits);

              var email = localStorage.getItem("user_email");
              if (email == null) {
                localStorage.removeItem("user_email");
              }
              localStorage.setItem("user_email", datos.email);

              var razon = localStorage.getItem("user_razon");
              if (razon == null) {
                localStorage.removeItem("user_razon");
              }
              localStorage.setItem("user_razon", datos.razon);

              var domicilio = localStorage.getItem("user_domicilio");
              if (domicilio == null) {
                localStorage.removeItem("user_domicilio");
              }
              localStorage.setItem("user_domicilio", datos.domicilio);

              var latitud = localStorage.getItem("user_latitud");
              if (latitud == null) {
                localStorage.removeItem("user_latitud");
              }
              localStorage.setItem("user_latitud", datos.latitud);

              var longitud = localStorage.getItem("user_longitud");
              if (longitud == null) {
                localStorage.removeItem("user_longitud");
              }
              localStorage.setItem("user_longitud", datos.longitud);

              var usuario = localStorage.getItem("user_usuario");
              if (usuario == null) {
                localStorage.removeItem("user_usuario");
              }
              localStorage.setItem("user_usuario", datos.usuario);
            }
          } catch (e) {
            storage = {};
          }
          console.log("detalle guardado");
          // $('#avisos_dato_cliente').show();
          // $("#avisos_dato_cliente").html('<div class="alert alert-success" style="font-size: xx-large;">Datos actualizados!</div>');
          // $("#avisos_dato_cliente").delay(3000).fadeOut(500);
          swal("Listo!", "Cambios guardados!", "success");
        } else {
          // $('#avisos_dato_cliente').show();
          // $("#avisos_dato_cliente").html('<div class="alert alert-danger" style="font-size: xx-large;">Intente nuevamente! <br> '+datos.avisos+'</div>');ç
          // $("#avisos_dato_cliente").delay(3000).fadeOut(500);
          swal(
            "Aviso!",
            "No se guardo los cambios, intente nuevamente!",
            "warning"
          );
        }
      },
    });
  });

  $("#btn_ubicacion").click(function () {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function (position) {
        var lat = position.coords.latitude;
        var long = position.coords.longitude;

        $("#inputLatitud").val(lat);
        $("#inputLongitud").val(long);

        if (mapaPerfil) {
            mapaPerfil.setView([lat, long], 16);
        }
        
        if (marcadorPerfil) {
            marcadorPerfil.setLatLng([lat, long]);
        }
           
      }, function(error) {
           swal("Error", "No se pudo obtener su ubicación. Asegúrese de permitir el acceso a su ubicación.", "error"); 
      }, {
        enableHighAccuracy: true,
        timeout: 5000,
        maximumAge: 0
      });
    } else {
        swal("Error", "La geolocalización no es soportada por este navegador.", "error");
    }
  });

});

function datos_cliente(idcliente) {
  console.log(idcliente);
  var parametros = { idcliente: idcliente };
  $.ajax({
    type: "POST",
    url: "./php/cliente.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#avisos_dato_cliente").html("Mensaje: Cargando de vuelta...");
    },
    success: function (datos) {
      if (datos.status) {
        $("#avisos_dato_cliente").html("");
        var data = datos.data;
        console.log(data);

        $("#id_user_cliente").val(data.idCliente);
        $("#nombres").val(data.nombre);
        $("#materno").val(data.apellidoMaterno);
        $("#razon").val(data.razonSocial);
        $("#usuario").val(data.usuario);
        $("#phone").val(data.celular);
        $("#paterno").val(data.apellidoPaterno);
        $("#cedula").val(data.CI);
        $("#complemento").val(data.complemento);
        $("#nit").val(data.NIT);
        $("#pass").val(data.password);
        $("#email").val(data.email);
        $("#direccion").val(data.domicilio);
        var latitud = data.latitud;
        var longitud = data.longitud;
        $("#inputLatitud").val(latitud);
        $("#inputLongitud").val(longitud);
        if (latitud === null || latitud === "") {
          latitud = "-16.504330";
        }
        if (longitud === null || longitud === "") {
          longitud = "-68.140528";
        }
        cargarMapa(latitud, longitud);
      } else {
        $("#avisos_dato_cliente").html("NOT OK");
      }
    },
  });
}

  function cargarCarritoStorage() {
    if (typeof Storage !== "undefined") {
      console.log("cargarCarritoStorage");

      if (
        localStorage.getItem("user_email") !== "" &&
        localStorage.getItem("user_email") !== null
      ) {
        nombrecarrito = "carrito" + localStorage.getItem("user_email");
        console.log(nombrecarrito);
        console.log(localStorage.getItem("user_email"));
      }

      // console.log("locallll"+localStorage.getItem(nombrecarrito));
      if (
        localStorage.getItem(nombrecarrito) !== null &&
        localStorage.getItem(nombrecarrito) !== ""
      ) {
        map = new Map(JSON.parse(localStorage.getItem(nombrecarrito)));

        var carritototal = document.getElementById("carritototal");
        carritototal.innerHTML = map.size;
        carrito = map;
        console.log(map);
      } else {
        // map = new Map(JSON.parse(localStorage.getItem(nombrecarrito)));

        // var carritototal = document.getElementById('carritototal');
        //     carritototal.innerHTML = map.size;
        //     carrito = map;
        console.log("vacio storage");
      }
    } else {
      console.log("Erroe storage");
    }
  }

function cargarMapa(latitud, longitud) {
  if (mapaPerfil) {
    mapaPerfil.remove();
  }
  mapaPerfil = L.map("map").setView([latitud, longitud], 16);
  L.tileLayer("http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    // attribution: 'Map data &copy; <a href="http://openstreetmap.org">OpenStreetMap</a> contributors, <a href="http://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery © <a href="http://cloudmade.com">CloudMade</a>',
    maxZoom: 18,
  }).addTo(mapaPerfil);
  L.control.scale().addTo(mapaPerfil);
  // L.marker([-16.4935, -68.1480],{draggable: true}).addTo(map).bindPopup("<B>Nombre</B>:OSO<BR><B>Dirección:</B>Calle Chapare<BR><B>Servicios:</B>DESARROLO DE SOFTWARE<BR><B>Teléfono:</B>70470524");;
  marcadorPerfil = L.marker([latitud, longitud], { draggable: true })
    .addTo(mapaPerfil)
    .on("move", function (event) {
      // console.log("ENTRNADO AQUI ?",this.getLatLng().lat)
      latitud = this.getLatLng().lat;
      longitud = this.getLatLng().lng;
      $("#inputLatitud").val(this.getLatLng().lat);
      $("#inputLongitud").val(this.getLatLng().lng);
      // $('#inputLongitud').val(this.getLatLng().lng)
      // console.log("INPUT Latitud VALOR : ",$('#inputLatitud').val());
    });
}

function validarEmail(valor) {
  // console.log('vemos el valor', valor)
  if (
    /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i.test(
      valor
    )
  ) {
    console.log("La dirección de email " + valor + " es correcta!.");
    var parametros = { email: valor };
    $.ajax({
      type: "POST",
      url: "../main/php/suscribirse.php",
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

$("#recuperar_cuenta").click(function () {});

function cambiar_contrasena(data) {
  console.log("vemos el data", data);
  // let hash = md5("carlos");
  window.open(
    "http://localhost/ecommerceaswan/user/login/recuperar_cuenta.php",
    "_blank"
  );
}

$("#modal_contrasena").on("show.bs.modal", function (event) {
  var idUsuario = $("#id_user_cliente").val();
  console.log("vemos el id2", idUsuario);
});

$("#form_contrasena").submit(function (event) {
  event.preventDefault();

  var contrasena_actual = $("#contrasena_actual").val();
  var contrasena_nueva = $("#contrasena_nueva").val();
  var contrasena_confirmar = $("#contrasena_confirmar").val();
  var idUsuario = $("#id_user_cliente").val();
  // console.log("vemos el id2", idUsuario);

  // console.log('contrasena_acutal', contrasena_actual, contrasena_nueva, contrasena_confirmar);

  if (contrasena_nueva === contrasena_confirmar) {
    var parametros = {
      idUsuario: idUsuario,
      contrasena_actual: contrasena_actual,
      contrasena_nueva: contrasena_nueva,
      contrasena_confirmar: contrasena_confirmar,
    };

    $.ajax({
      url: "cambiar_contrasena.php", // Ruta a tu script de servidor para procesar los datos del formulario
      type: "POST",
      data: parametros,
      success: function (response) {
        // $("#userModal").modal("hide"); // Cerrar la modal
        // alert(response); // Mostrar un mensaje de éxito
        console.log("respuesta", response);
        switch (response) {
          case "0":
            avisos_alerta("Contraseña incorrecta.");
            break;
          case "1":
            avisos_confirmacion("Contraseña actualizada satisfactoriamente.");
            $("#modal_contrasena").modal("hide");
            break;

          default:
            avisos_alerta("Ha ocurrido un error al actualizar la contraseña.");
            $("#modal_contrasena").modal("hide");
            break;
        }
        const formulario = document.getElementById("form_contrasena");
        formulario.reset();
      },
      error: function () {
        alert("Ha ocurrido un error al actualizar la contraseña."); // Mostrar un mensaje de error
        $("#modal_contrasena").modal("hide");
      },
    });
  } else {
    avisos_alerta("No coincide su contraseña nueva.");
  }
});
