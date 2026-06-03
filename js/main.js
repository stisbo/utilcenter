"use strict";

(function ($) {
  /*------------------
        Preloader
    --------------------*/
  $(window).on("load", function () {
    $(".loader").fadeOut();
    $("#preloder").delay(200).fadeOut("slow");

    /*------------------
            Gallery filter
        --------------------*/
    $(".featured__controls li").on("click", function () {
      $(".featured__controls li").removeClass("active");
      $(this).addClass("active");
    });
    if ($(".featured__filter").length > 0) {
      var containerEl = document.querySelector(".featured__filter");
      var mixer = mixitup(containerEl);
    }
  });

  /*------------------
        Background Set
    --------------------*/
  $(".set-bg").each(function () {
    var bg = $(this).data("setbg");
    $(this).css("background-image", "url(" + bg + ")");
  });

  //Humberger Menu
  $(".humberger__open").on("click", function () {
    $(".humberger__menu__wrapper").addClass("show__humberger__menu__wrapper");
    $(".humberger__menu__overlay").addClass("active");
    $("body").addClass("over_hid");
  });

  $(".humberger__menu__overlay").on("click", function () {
    $(".humberger__menu__wrapper").removeClass(
      "show__humberger__menu__wrapper",
    );
    $(".humberger__menu__overlay").removeClass("active");
    $("body").removeClass("over_hid");
  });

  /*------------------
    Navigation
  --------------------*/
  $(".mobile-menu").slicknav({
    prependTo: "#mobile-menu-wrap",
    allowParentLinks: true,
  });

  /*-----------------------
        Categories Slider
    ------------------------*/
  $(".categories__slider").owlCarousel({
    loop: true,
    margin: 0,
    items: 4,
    dots: false,
    nav: true,
    navText: [
      "<span class='fa fa-angle-left'><span/>",
      "<span class='fa fa-angle-right'><span/>",
    ],
    animateOut: "fadeOut",
    animateIn: "fadeIn",
    smartSpeed: 1200,
    autoHeight: false,
    autoplay: true,
    responsive: {
      0: {
        items: 1,
      },

      480: {
        items: 2,
      },

      768: {
        items: 3,
      },

      992: {
        items: 4,
      },
    },
  });

  $(".hero__categories__all").on("click", function () {
    $(".hero__categories ul").slideToggle(400);
  });

  // lista por grupo
  // $(".nav-item").click((event) => {
  //   const val = event.target.id.split(':');

  //   // console.log(val.length == 2 ? 'ITEM SUBMENU' : 'NO ES')
  //   if(val.length == 3 ){
  //     var form = document.createElement("form");
  //     form.setAttribute("method", "POST");
  //     form.setAttribute("action", "shop-grid.php");
  //     form.innerHTML = `
  //       <input type="hidden" name="idgrupo" value="${val[2]}">
  //       `;
  //     document.body.appendChild(form);
  //     form.submit();
  //     form.remove();
  //   }else{

  //   }
  // })

  /*--------------------------
        Latest Product Slider
    ----------------------------*/
  $(".latest-product__slider").owlCarousel({
    loop: true,
    margin: 0,
    items: 1,
    dots: false,
    nav: true,
    navText: [
      "<span class='fa fa-angle-left'><span/>",
      "<span class='fa fa-angle-right'><span/>",
    ],
    smartSpeed: 1200,
    autoHeight: false,
    autoplay: true,
  });

  /*-----------------------------
        Product Discount Slider
    -------------------------------*/
  $(".product__discount__slider").owlCarousel({
    loop: true,
    margin: 0,
    items: 3,
    dots: true,
    smartSpeed: 1200,
    autoHeight: false,
    autoplay: true,
    responsive: {
      320: {
        items: 1,
      },

      480: {
        items: 2,
      },

      768: {
        items: 2,
      },

      992: {
        items: 3,
      },
    },
  });

  /*---------------------------------
        Product Details Pic Slider
    ----------------------------------*/
  $(".product__details__pic__slider").owlCarousel({
    loop: true,
    margin: 20,
    items: 4,
    dots: true,
    smartSpeed: 1200,
    autoHeight: false,
    autoplay: true,
  });

  /*-----------------------
    Price Range Slider
  ------------------------ */
  var rangeSlider = $(".price-range"),
    minamount = $("#minamount"),
    maxamount = $("#maxamount"),
    minPrice = rangeSlider.data("min"),
    maxPrice = rangeSlider.data("max");
  rangeSlider.slider({
    range: true,
    min: minPrice,
    max: maxPrice,
    values: [minPrice, maxPrice],
    slide: function (event, ui) {
      minamount.val("$" + ui.values[0]);
      maxamount.val("$" + ui.values[1]);
    },
  });
  minamount.val("$" + rangeSlider.slider("values", 0));
  maxamount.val("$" + rangeSlider.slider("values", 1));

  /*--------------------------
        Select
    ----------------------------*/
  //   $("select").niceSelect();

  /*------------------
    Single Product
  --------------------*/
  $(".product__details__pic__slider img").on("click", function () {
    var imgurl = $(this).data("imgbigurl");
    var bigImg = $(".product__details__pic__item--large").attr("src");
    if (imgurl != bigImg) {
      $(".product__details__pic__item--large").attr({
        src: imgurl,
      });
    }
  });

  /*-------------------
    Quantity change
  --------------------- */
  // var proQty = $('.pro-qty');
  // proQty.prepend('<span class="dec qtybtn">-</span>');
  // proQty.append('<span class="inc qtybtn">+</span>');
  // proQty.on('click', '.qtybtn', function () {
  //     console.log("hola");
  //     var $button = $(this);
  //     var oldValue = $button.parent().find('input').val();
  //     if ($button.hasClass('inc')) {
  //         var newVal = parseFloat(oldValue) + 1;
  //     } else {
  //         // Don't allow decrementing below zero
  //         if (oldValue > 0) {
  //             var newVal = parseFloat(oldValue) - 1;
  //         } else {
  //             newVal = 0;
  //         }
  //     }
  //     $button.parent().find('input').val(newVal);
  // });
})(jQuery);

function mapa_open(latitud, longitud) {
  var parametros = { latitud: latitud, longitud: longitud };
  console.log("buscando: ", parametros);
  $.ajax({
    type: "POST",
    url: "./php/ubicacion_cliente.php",
    dataType: "json",
    data: parametros,
    beforeSend: function (objeto) {
      $("#mapa_ubicacion_cliente").html("Mensaje: Cargando de vuelta...");
    },
    success: function (datos) {
      $("#mapa_ubicacion_cliente").html(datos.html);
      console.log("Encontrar buscando: ", latitud, longitud);
      var map = L.map("map").setView([latitud, longitud], 16);
      L.tileLayer("http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 18,
      }).addTo(map);
      L.control.scale().addTo(map);
      L.marker([latitud, longitud], { draggable: true })
        .addTo(map)
        .on("move", function (event) {
          console.log("ENTRNADO AQUI ?", this.getLatLng().lat);
          console.log("ENTRNADO AQUI ?", this.getLatLng().lng);
          $("#latitud").val(this.getLatLng().lat);
          $("#longitud").val(this.getLatLng().lng);
          console.log(
            "INPUT Latitud VALOR : ",
            latitud,
            "INPUT Longitud VALOR : ",
            longitud,
          );
        });
    },
  });
}

function listar_productos(num, pag, ord) {
  var parametros = {
    num: num,
    pag: pag,
    ord: ord,
  };
  $.ajax({
    url: "./main/php/listarproductos.php",
    type: "post",
    data: parametros,
    dataType: "json",
    success: function (response) {
      console.log(response);
      if (response.status == 1) {
        $("#imagenes_promocion").html(response.contehtml);
      } else {
      }
    },
    beforeSend: function () {
      console.log("Esperando respuesta......");
    },
  });

  $.ajax({
    type: "POST",
    url: "./main/php/paginacionproducto.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#pagina_imagenes_promocion").html("");
    },
    success: function (datos) {
      $("#pagina_imagenes_promocion").html(datos.contehtml);
    },
  });

  var id_precio = localStorage.getItem("user_idprecio");
  if (id_precio == null) {
    id_precio = 1;
  }

  $.ajax({
    type: "POST",
    url: "./main/php/productoAleatorio.php",
    data: { cantidad: 4, parametro: "tipo", valor: 5, id_precio: id_precio },
    dataType: "json",
    beforeSend: function (objeto) {
      console.log("haciendo peticion de productos nuevos.......");
      $("#productos-nuevos").html("");
    },
    success: function (datos) {
      if (datos.success) {
        if (datos.data.length == 4) {
          $("#productos-nuevos").html(`
          <div class="row">
            <div class="col-sm-6 form-inline">
              <div class="col-sm-6">
                <div class="banner__pic ofertafondo productoimagen">
                  <div class="row">
                    <div class="col-sm-12">
                      <a onclick="ver_detalle(${datos.data[0].idProducto}, ${datos.data[0].idLinea})">
                        <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[0].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[0].nombreComercial}">
                      </a>
                  </div>
              </div>
              <div class="row">
                  <div class="col-sm-12 ">
                      <output class="altura_texto"><b>${datos.data[0].nombreComercial}</b></output><output> Bs. ${Number(parseFloat(datos.data[0].precio).toFixed(2))}</output>
                  </div>
              </div>
          </div>
      </div>
      <div class="col-sm-6">
        <div class="banner__pic ofertafondo productoimagen">
          <div class="row">
            <div class="col-sm-12">
              <a onclick="ver_detalle(${datos.data[1].idProducto},${datos.data[1].idLinea})">
                <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[1].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[1].nombreComercial}">
              </a>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12 ">
            <output class="altura_texto"><b>${datos.data[1].nombreComercial}</b></output><output> Bs. ${Number(parseFloat(datos.data[1].precio).toFixed(2))}</output>
            </div>
          </div>
        </div>
      </div></div><div class="col-sm-6 form-inline"><div class="col-sm-6">
        <div class="banner__pic ofertafondo productoimagen">
          <div class="row">
            <div class="col-sm-12">
              <a onclick="ver_detalle(${datos.data[2].idProducto}, ${datos.data[2].idLinea})">
                <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[2].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[2].nombreComercial}">
              </a>
            </div>
          </div>
            <div class="row">
              <div class="col-sm-12 ">
                <output class="altura_texto"><b>${datos.data[2].nombreComercial}</b></output><output> Bs. ${Number(parseFloat(datos.data[2].precio).toFixed(2))}</output>
              </div>
            </div>
        </div>
      </div><div class="col-sm-6">
        <div class="banner__pic ofertafondo productoimagen">
          <div class="row">
            <div class="col-sm-12">
              <a onclick="ver_detalle(${datos.data[3].idProducto}, ${datos.data[3].idLinea})">
                <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[3].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[3].nombreComercial}">
              </a>
            </div>
          </div>
            <div class="row">
              <div class="col-sm-12 ">
                <output class="altura_texto"><b>${datos.data[3].nombreComercial}</b></output><output> Bs. ${Number(parseFloat(datos.data[3].precio).toFixed(2))}</output>
              </div>
            </div>
        </div>
      </div></div></div>
          `);
        }

        console.log("VALORES---\n", datos.data);
      } else {
        console.log("Ocurrio un error------ ", datos);
      }
    },
    error: function (err) {
      console.log("OCURRIO ERROR INERTNO ", err.responseText);
    },
  });

  console.log("INGRESO A LA FUNCION DE CARGA");
}

function listar_marcas(num, pag, caso) {
  var parametros = {
    num: num,
    pag: pag,
    caso: caso,
  };
  $.ajax({
    url: "./main/php/listarmarcasimagenes.php",
    type: "post",
    data: parametros,
    dataType: "json",
    success: function (response) {
      console.log(response);
      if (response.status == 1) {
        $("#imagenes_promocion_marcas").html(response.contehtml);
      } else {
      }
    },
    beforeSend: function () {
      console.log("Esperando respuesta......");
    },
  });

  $.ajax({
    type: "POST",
    url: "./main/php/paginacionmarca.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#pagina_imagenes_promocion_marca").html("");
    },
    success: function (datos) {
      $("#pagina_imagenes_promocion_marca").html(datos.contehtml);
    },
  });
}

function listar_nuevos(num, pag, caso) {
  var parametros = {
    num: num,
    pag: pag,
    caso: caso,
  };
  $.ajax({
    url: "./main/php/listarproductosNuevos.php",
    type: "post",
    data: parametros,
    dataType: "json",
    success: function (response) {
      console.log(response);
      if (response.status == 1) {
        $("#imagenes_nuevo").html(response.contehtml);
      } else {
      }
    },
    beforeSend: function () {
      console.log("Respueta de productos nuevos");
    },
  });

  $.ajax({
    type: "POST",
    url: "./main/php/paginacionproductosnuevos.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      $("#pagina_imagenes_nuevo").html("");
    },
    success: function (datos) {
      $("#pagina_imagenes_nuevo").html(datos.contehtml);
    },
  });
}

function ver_detalle(id, idLinea) {
  // console.log("id producto: ", id);
  var form = document.createElement("form");
  form.setAttribute("method", "POST");
  form.setAttribute("action", "shop-details.php");
  form.innerHTML = `
    <input type="hidden" name="id" value="${id}">
    <input type="hidden" name="idLinea" value="${idLinea}">
  `;
  document.body.appendChild(form);
  form.submit();
  form.remove();
}

function ver_productos_marca(id) {
  var form = document.createElement("form");
  form.setAttribute("method", "POST");
  form.setAttribute("action", `shop-grid.php?fmk=${id}`);
  form.innerHTML = `
    <input type="hidden" name="id_marca_filtro" value="${id}">
    `;
  document.body.appendChild(form);
  form.submit();
  form.remove();
}

// function iniciar_carrusel() {
//   var parametros = {
//     caso: "true",
//   };
//   $.ajax({
//     type: "GET",
//     url: "https://webinventario.com/ecom_img/imagenes.php",
//     data: parametros,
//     dataType: "json",
//     beforeSend: function (objeto) {
//     },
//     success: function (datos) {
//       console.log(datos);
//       if (datos.status == 1) {
//         var cad_img = datos.imgs;
//         console.log("imgs obtenidas: ", cad_img);
//         // var vec = cad_img.split("-i-");
//         var vec = cad_img;
//       } else {
//         console.log("Datos no extraidos");
//         var vec = [];
//       }
//       console.log(vec);
//       var html =
//         '<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel"><ol class="carousel-indicators">';
//       var clase = 'class="active"';
//       for (let index = 0; index < vec.length; index++) {
//         html +=
//           '<li data-target="#carouselExampleIndicators" data-slide-to="' +
//           index +
//           '" ' +
//           clase +
//           "></li>";
//         clase = "";
//       }
//       html += "</ol>";
//       html += '<div class="carousel-inner">';
//       var clase2 = "active";
//       for (let index = 0; index < vec.length; index++) {
//         var element = vec[index].img;
//         var posi = parseInt(index) + 1;
//         var idLinea = vec[index].idLinea;
//         html +=
//           '<div class="carousel-item ' +
//           clase2 +
//           '"><img class="img-responsive" data-id="'+idLinea+'" src="https://webinventario.com/ecom_img/' +
//           element +
//           "?t=" +
//           new Date().getTime() +
//           '" alt="' +
//           posi +
//           ' slide"></div>';
//         var clase2 = "";
//       }
//       html += "</div>";
//       html +=
//         '<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Previous</span></a><a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Next</span></a></div>';
//       $("#contenedor_carrusel").html(html);
//       $("#carouselExampleIndicators").carousel();
//     },
//   });
// }

function iniciar_carrusel() {
  var parametros = {
    subdominio: "aswan",
  };
  // const dominioBase = "http://localhost/webinventario.com/Linea/";
  const dominioBase = "https://webinventario.com/Linea/";
  $.ajax({
    type: "POST",
    url: dominioBase + "servicioPortadas.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {},
    success: function (datos) {
      console.log(datos);
      if (datos.status == 1) {
        var cad_img = datos.data;
        console.log("imgs obtenidas: ", cad_img);
        // var vec = cad_img.split("-i-");
        var vec = cad_img;
      } else {
        console.log("Datos no extraidos");
        var vec = [];
      }
      console.log(vec);
      var html =
        '<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel"><ol class="carousel-indicators">';
      var clase = 'class="active"';
      for (let index = 0; index < vec.length; index++) {
        html +=
          '<li data-target="#carouselExampleIndicators" data-slide-to="' +
          index +
          '" ' +
          clase +
          "></li>";
        clase = "";
      }
      html += "</ol>";
      html += '<div class="carousel-inner">';
      var clase2 = "active";
      for (let index = 0; index < vec.length; index++) {
        var element = vec[index].ruta;
        var posi = parseInt(index) + 1;
        var idLinea = vec[index].idLinea;
        html +=
          '<div style="cursor:pointer" onclick="bannerLinea(' +
          idLinea +
          ')" class="carousel-item ' +
          clase2 +
          '"><img class="img-responsive" data-id="' +
          idLinea +
          '" src="' +
          dominioBase +
          element +
          "?t=" +
          new Date().getTime() +
          '" alt="' +
          posi +
          ' slide"></div>';
        var clase2 = "";
      }
      html += "</div>";
      html +=
        '<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Previous</span></a><a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Next</span></a></div>';
      // $("#contenedor_carrusel").html(html);
      $("#carouselExampleIndicators").carousel();
    },
    error: function (e) {
      console.log(e);
    },
  });
}

$("#formDistribuidor").submit(function (e) {
  console.log("vemos el E", e);
  e.preventDefault();
  var nombre = document.getElementById("nombretrabaja").value;
  var correo = document.getElementById("correotrabaja").value;
  var telefono = document.getElementById("telefono").value;
  var tipocomercio = document.getElementById("tipocomercio").value;
  var direccion = document.getElementById("direccion").value;
  var mensaje = document.getElementById("mensajetrabaja").value;

  var parametros = {
    nombre: nombre,
    correo: correo,
    telefono: telefono,
    tipocomercio: tipocomercio,
    direccion: direccion,
    mensaje: mensaje,
  };

  //   distribuidor_correo.php

  $.ajax({
    type: "POST",
    url: "./distribuidor_correo.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      console.log("enviando correo...");
    },
    success: function (datos) {
      console.log("vemos la respuesta", datos);
      if (datos) {
        avisos("En breve nuestro personal se pondrá en contacto con usted.");
      } else {
        alerta("No se pudo enviar la solicitud.");
      }
      document.getElementById("formDistribuidor").reset();
    },
  });
});

$("#formContacto").submit(function (e) {
  // console.log("vemos el E", e);
  e.preventDefault();
  var nombre = document.getElementById("nombrecontactos").value;
  var correo = document.getElementById("correocontactos").value;
  var telefono = document.getElementById("telefonocontactos").value;
  var mensaje = document.getElementById("mensajecontactos").value;

  var parametros = {
    nombre: nombre,
    correo: correo,
    telefono: telefono,
    mensaje: mensaje,
  };

  $.ajax({
    type: "POST",
    url: "./contactos_correo.php",
    data: parametros,
    dataType: "json",
    beforeSend: function (objeto) {
      console.log("enviando correo...");
    },
    success: function (datos) {
      console.log("vemos la respuesta", datos);
      if (datos) {
        avisos(
          "Gracias por contactarse con nosotros, en breve nuestro personal se pondra en contacto con usted.",
        );
      } else {
        alerta("No se pudo enviar la solicitud");
      }
      document.getElementById("formContacto").reset();
    },
  });
});

function avisos(texto) {
  swal({
    title: "Listo!",
    text: texto,
    icon: "success",
    dangerMode: true,
  });
}

function alerta(texto) {
  swal({
    title: "Aviso!",
    text: texto,
    icon: "warning",
    dangerMode: true,
  });
}

function bannerLinea(idLinea) {
  console.log("vemos el id", idLinea);
  window.location.href = `shop-grid.php?bnlin=${idLinea}`;
}

function lista_prodcutos_busqueda(filtro) {
  // console.log("filtro: ", filtro, " categoria: ", categoria);
  var form = document.createElement("form");
  form.setAttribute("method", "GET");
  // form.setAttribute("target", "_blank");
  form.setAttribute("action", `./shop-grid.php`);
  form.innerHTML = `
    <input type="hidden" name="tpt" value="${filtro}">
    `;
  document.body.appendChild(form);
  form.submit();
  form.remove();
}
