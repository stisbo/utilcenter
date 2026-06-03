var ciclos = 15;
var tiempo = 5000;
var veces = 0;
var sw_buscar = true;
$(document).ready(function () {
  listar_ventas(1);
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
  cargarCarritoStorage();
  $("#user_cliente").val(nombre_cliente);
  if (nombre_cliente == "" && id_cliente == 0) {
    $("#inicio_sesion").show();
    $("#fin_sesion").hide();
  } else {
    $("#inicio_sesion").hide();
    $("#fin_sesion").show();
  }

  $("#modalConfirmacionQr").on("show.bs.modal", function (event) {
    console.log("event", event);
    var button = $(event.relatedTarget); // Bot�n que activ� el modal
    var idventa = button.data("id"); // Extraer la informaci�n de atributos de datos
    var estado = button.data("estado"); // Extraer la informaci�n de atributos de datos
    var operacion = button.data("operacion");
    var uuid = button.data("uuid");
    var monto = button.data("monto");
    var modal = $(this);
    if (monto) {
      console.log("monto", monto, "uuid", uuid);
      var parametros_search = { monto: monto, uuid: uuid };

      $.ajax({
        data: parametros_search,
        url: "./php/ver_venta.php",
        type: "POST",
        dataType: "json",
        beforeSend: function () {
          $("#bcpImageQr").attr("src", "../img/loading.gif");
        },
        success: function (response) {
          console.log("respuesta", response);
          if (response.status > 0) {

              $("#bcpImageQr").attr("src", "../img/magnifying_glass_svg.svg");

          }else{

            $.ajax({
              type: "POST",
              url: "../qr_banco/main.php",
              data: parametros_search,
              dataType: "json",
              beforeSend: function (objeto) {
                console.log("Generando codigo QR...");
              },
              success: function (datos) {
                console.log("respueta", datos);
                var myImage = "data:image/png;base64," + datos.data.qrImage;
                var idQr = datos.data.id;
                console.log("id", idQr, "idVenta ", idventa);
                $.ajax({
                  method: "POST",
                  url: "../user/php/guardarIdQr.php",
                  data: { idVenta: idventa, idQr: idQr },
                  success: function (datos) {
                    console.log("respuesta", datos);
                  }
                });
                $("#bcpImageQr").attr("src", myImage);
              },
            });

          }
        },
        error: function (error) {
          console.log(error);
        },
      });


    } else {
      console.log("no tienes monto");
    }
    modal.find(".modal-body #id_venta").val(idventa);
    modal.find(".modal-body #estado_venta").val(estado);
    modal.find(".modal-body #opera_venta").val(operacion);
    modal.find(".modal-body #opera_monto").val(monto);
    $("#imagen_de_aviso").attr("src", "../img/popup.gif");
    console.log("busqueda iniciando");
    $("#mensaje_monto").val("Esperando el pago de: " + monto + " Bs.");
    // $('#')
    var parametros = { id: idventa, estado: "EN PROCESO", orden: operacion };
    $.ajax({
      type: "POST",
      url: "./php/cambiar_estado_init.php",
      data: parametros,
      dataType: "json",
      beforeSend: function (objeto) {
        console.log("Intento de pagar: Cargando de vuelta...");
      },
      success: function (datos) {
        if (datos.confirma) {
          console.log(datos);
          buscar_estado(idventa);
        } else {
          $("#imagen_de_aviso").attr("src", "../img/nopago.jpg");
        }
      },
    });
    $(".alert").hide();
  });

  document
    .getElementById("cerrar_modal_confirmacion_sup")
    .addEventListener("click", cerrar_modal_confirmacion, false);

  document
    .getElementById("cerrar_modal_confirmacion_inf")
    .addEventListener("click", cerrar_modal_confirmacion, false);

  function cerrar_modal_confirmacion() {
    swal({
      title: "Esta seguro?",
      text: "Se procede a suspender el pago",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        swal("Operación anulada", {
          icon: "success",
        });
        $("#ok_pagar").show();
        $("#ok_pagando").hide();
        var estado = $("#estado_venta").val();
        var idventa = parseInt($("#id_venta").val());
        var opera = $("#opera_venta").val();
        estado = "PENDIENTE";
        console.log("caso: ", estado, idventa);
        guardar_estado(idventa, estado, opera);
        clearInterval(identificadorIntervaloDeTiempo);
        cerrar_modal();
      } else {
        swal("Continuando con el pago");
      }
    });
  }

  function buscar_estado(idventa) {
    console.log("Buscando: ", idventa, sw_buscar);
    if (sw_buscar) {
      console.log("sw init search ciclo");
      identificadorIntervaloDeTiempo = setInterval(mandarMensaje, tiempo);
    } else {
      console.log("pago no realizado");
      guardar_estado(idventa, estado, "");
      $("#imagen_de_aviso").attr("src", "./img/nopago.jpg");
      setTimeout(cerrar_modal, 2000);
      clearInterval(identificadorIntervaloDeTiempo);
    }
  }

  function mandarMensaje() {
    var idventa = parseInt($("#id_venta").val());
    if (sw_buscar) {
      console.log("Ha pasado 20 segundo. - " + idventa);
      parametros = { id: idventa };
      $.ajax({
        type: "POST",
        url: "./php/busca_nroperacion.php",
        data: parametros,
        dataType: "json",
        beforeSend: function (objeto) {
          console.log("Mensaje: Cargando de vuelta...");
        },
        success: function (datos) {
          var opera = datos.nroperacion;
          if (datos.confirma && opera.length > 1) {
            $("#imagen_de_aviso").attr("src", "../img/bien.gif");
            sw_buscar = false;
            $("#opera_venta").val(opera);
            $('#cerrar_modal_confirmacion_sup').attr('disabled', true);
            $('#cerrar_modal_confirmacion_inf').attr('disabled', true);
            borrarCarrito();
            clearInterval(identificadorIntervaloDeTiempo);
            estado = "PAGADO";
            $("#estado_venta").val(estado);
            guardar_estado(idventa, estado, opera);
            console.log("actualizacion de detalles");
            $.ajax({
              type: "POST",
              url: "./php/actualizacion_productos.php",
              data: parametros,
              dataType: "json",
              beforeSend: function (objeto) {
                console.log("Mensaje: Cargando de vuelta actualizacion...");
              },
              success: function (datos) {
                if (datos.confirma) {
                  console.log("productos actualizados");
                } else {
                  console.log("error al actualizar los productos");
                }
              },
            });
            setTimeout(cerrar_modal, 2000);
          } else {
            console.log("seguimos");
          }
        },
      });
    } else {
      sw_buscar = false;
      estado = "";
      clearInterval(identificadorIntervaloDeTiempo);
      guardar_estado(idventa, estado, "");
    }
  }

  function borrarCarrito() {
    console.log("ELIMINADO CARRITO")
    if (
      localStorage.getItem("user_email") !== "" &&
      localStorage.getItem("user_email") !== null
    ) {
      nombrecarrito = "carrito" + localStorage.getItem("user_email");
      console.log(nombrecarrito);
    }
    // console.log(localStorage.carrito);
    if (
      localStorage.getItem(nombrecarrito) !== null &&
      localStorage.getItem(nombrecarrito) !== ""
    ) {
      localStorage.setItem(nombrecarrito, "[]");
    }
  }
  function cerrar_modal() {
    $("#ok_pagar").show();
    $("#ok_pagando").hide();
    $("#modalConfirmacionQr").modal("hide");
    $("#modalConfirmacionQr").modal("toggle");
    $('#cerrar_modal_confirmacion_sup').attr('disabled', false);
    $('#cerrar_modal_confirmacion_inf').attr('disabled', false);
    clearInterval(identificadorIntervaloDeTiempo);
    clearTimeout();
    sw_buscar = true;
    listar_ventas(1);
  }

  function guardar_estado(id, estado, orden) {
    var parametros = { id: id, estado: estado, orden: orden };
    $.ajax({
      type: "POST",
      url: "./php/cambiar_estado.php",
      data: parametros,
      dataType: "json",
      beforeSend: function (objeto) {
        console.log("Mensaje: Cargando de vuelta...");
      },
      success: function (datos) {
        if (datos.confirma) {
          $("#imagen_de_aviso").attr("src", "../img/bien.gif");
        } else {
          $("#imagen_de_aviso").attr("src", "../img/nopago.jpg");
        }
      },
    });
  }
});

function listar_ventas(pagina) {
  var texto = $("#texto_buscar").val();
  var id_cliente = localStorage.getItem("user_id_cliente");
  if (id_cliente == null) {
    id_cliente = 0;
  }
  console.log("listado: ", texto, pagina, id_cliente);
  var parametros = { texto: texto, pagina: pagina, idcliente: id_cliente };
  $.ajax({
    type: "POST",
    url: "./php/listarventas.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#contenido_ventas_realizadas").html("Mensaje: Cargando de vuelta...");
    },
    success: function (datos) {
      $("#contenido_ventas_realizadas").html(datos.contehtml);
    },
  });
  total_paginas(pagina);
}

function total_paginas(pagina) {
  var texto = $("#texto_buscar").val();
  var id_cliente = localStorage.getItem("user_id_cliente");
  if (id_cliente == null) {
    id_cliente = 0;
  }
  console.log(texto, pagina, id_cliente);
  var parametros = { texto: texto, pagina: pagina, idcliente: id_cliente };
  $.ajax({
    type: "POST",
    url: "./php/paginacionventa.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#pagina_ventas_realizadas").html("");
    },
    success: function (datos) {
      $("#pagina_ventas_realizadas").html(datos.contehtml);
    },
  });
}

function reporte_proforma(params) {
  var form = document.createElement("form");
  form.setAttribute("method", "POST");
  form.setAttribute("action", "../user/reporte/pdfProforma.php");
  form.setAttribute("target", "_blank");
  form.innerHTML = `
      <input type="hidden" name="idta" value="${params}">
  `;
  document.body.appendChild(form);
  form.submit();
  form.remove();
}

$("#modal_anular").on("show.bs.modal", function (event) {
  var button = $(event.relatedTarget); // Bot�n que activ� el modal
  var idventa = button.data("id"); // Extraer la informaci�n de atributos de datos
  var pagina = button.data("pagina");
  var modal = $(this);
  modal.find(".modal-body #id_venta_anular").val(idventa);
  modal.find(".modal-body #pagina_actual").val(pagina);
  $(".alert").hide();
});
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
      console.log("vacio storage");
    }
  } else {
    console.log("Erroe storage");
  }
}
function anular_venta(idventa, pagina) {
  var parametros = { id: idventa };
  $.ajax({
    type: "POST",
    url: "./php/anular_venta.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      console.log("Intento de pagar: Cargando de vuelta...");
    },
    success: function (datos) {
      if (datos.status) {
        $("#modal_anular").modal("hide");
        $("#modal_anular").modal("toggle");
        swal({
          title: "Listo!",
          text: "La proforma fue anulada!",
          icon: "success",
          button: "CERRA",
        });
        listar_ventas(pagina);
      } else {
        swal({
          title: "Aviso!",
          text: "La proforma no fue anulada!",
          icon: "info",
          button: "CERRA",
        });
      }
    },
  });
}

$("#modalvoucher").on("show.bs.modal", function (event) {
  var button = $(event.relatedTarget); // Bot�n que activ� el modal
  var idventa = button.data("id"); // Extraer la informaci�n de atributos de datos
  var pagina = button.data("pagina");
  var estado = button.data("estado");
  var modal = $(this);
  modal.find(".modal-body #id_venta_voucher").val(idventa);
  modal.find(".modal-body #pagina_venta_voucher").val(pagina);
  modal.find(".modal-body #estado_venta_voucher").val(estado);
  $("#inputFileToLoad64").val("");
  $("#inputFileToLoad").val("");
  var parametros = { idventa: idventa };
  $.ajax({
    type: "POST",
    url: "./php/searchimagen.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#img_voucher_indicado").html("");
    },
    success: function (datos) {
      $("#img_voucher_indicado").html(datos.htmlimag);
    },
  });

  $(".alert").hide();
});

function encodeImageFileAsURL() {
  var filesSelected = document.getElementById("inputFileToLoad").files;
  if (filesSelected.length > 0) {
    var fileToLoad = filesSelected[0];

    var fileReader = new FileReader();

    fileReader.onload = function (fileLoadedEvent) {
      var srcData = fileLoadedEvent.target.result; // <--- data: base64

      var newImage = document.createElement("img");
      newImage.src = srcData;

      document.getElementById("img_voucher_indicado").innerHTML =
        newImage.outerHTML;
      // alert("Converted Base64 version is " + document.getElementById("img_voucher_indicado").innerHTML);
      // console.log("Converted Base64 version is " + document.getElementById("img_voucher_indicado").innerHTML);
      $("#inputFileToLoad64").val(srcData);
    };
    fileReader.readAsDataURL(fileToLoad);
  }
}

function voucher_venta(idventa, pagina) {
  var base64 = $("#inputFileToLoad64").val().trim();
  var parametros = { idventa: idventa, base64: base64 };
  $.ajax({
    type: "POST",
    url: "./php/saveimagen.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      console.log("Intento de pagar: Cargando de vuelta...");
    },
    success: function (datos) {
      if (datos.status) {
        $("#modalvoucher").modal("hide");
        $("#modalvoucher").modal("toggle");
        swal({
          title: "Listo!",
          text: "La imagen se guardo!",
          icon: "success",
          button: "CERRA",
        });
        // listar_ventas(pagina);
      } else {
        swal({
          title: "Aviso!",
          text: "La imagen no se guardo!",
          icon: "info",
          button: "CERRA",
        });
      }
    },
  });
}
