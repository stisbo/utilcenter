// function load(page, filter1, buscador1) {
//     var parametros = { "action": "ajax", "page": page };

//     $("#loader").fadeIn('slow');
//     $.ajax({
//         url: 'listar.php?filter=' + filter1 + '&buscar=' + buscador1 + '&page=' + page,
//         data: parametros,
//         beforeSend: function (objeto) {
//             $("#loader").html("<img src='loader.gif'>");
//         },
//         success: function (data) {
//             $(".outer_div").html(data).fadeIn('slow');
//             $("#loader").html("");
//         }
//     })
// }
// var carrito = [];

var carrito = new Map([]);
var mainService = new MainService($);
// listarMarcas();
var nombrecarrito = "carrito";

var imagenes = [];

// CUANDO EL DOCUMENTO ESTE LISTO
$(document).ready(function () {
  console.log(
    "La resolución de tu pantalla es: " + screen.width + " x " + screen.height,
  );
  let id = $("#idLinea").val();
  if (id) {
    sugerencia("idLinea", id);
  } else {
    id = $("#marcaID").val();
    if (id != "0") {
      sugerencia("marca", id);
    } else {
      // si no hay marca mostramos productos nuevos
      sugerencia("tipo", 5);
    }
  }

  if (screen.width < 420) {
    $("#navbarSupportedContent").show();
  }
  var storage;
  try {
    if (localStorage.getItem) {
      var id_cliente = localStorage.getItem("user_id_cliente");
      if (id_cliente == null) {
        id_cliente = 0;
      }
      var nombre_cliente = localStorage.getItem("user_cliente");
      if (nombre_cliente == null) {
        nombre_cliente = "";
      }
    }
  } catch (e) {
    storage = {};
  }
  console.log(id_cliente);
  $("#idusuario").val(id_cliente);
  $("#user_cliente").val(nombre_cliente);
  if (nombre_cliente == "" && id_cliente == 0) {
    $("#inicio_sesion").show();
    $("#fin_sesion").hide();
    $("#boton_listado").hide();
  } else {
    $("#inicio_sesion").hide();
    $("#fin_sesion").show();
    $("#inicio_sesion_texto").text(nombre_cliente);
    $("#inicio_sesion_texto").prop("href", "./user/perfil.php");
    $("#boton_listado").show();
  }
  $("#inicio_sesion_texto").css("color", "white");

  // listarCategorias();
  // listarMenu2();
  // selectcategoria();

  cargarCarritoStorage();
  addCarrito();
  gotoimagenzoom();
  // gotoDetails();
  cargarproducto();
  addreduce();

  function cargarproducto(pag) {
    var idProducto = document
      .getElementById("idProducto")
      .getAttribute("data-value");

    console.log("listar producto" + idProducto);
    const imgs = [];
    mainService
      .listarProducto(idProducto)
      .then((data) => {
        // console.log('por aca: ',data);
        var jsonData = JSON.parse(data);
        if (jsonData.success) {
          console.log(jsonData.data);
          let tagSpan = "";
          for (let i = 0; i < jsonData.data.length; i++) {
            const element = jsonData.data[i];
            // console.log('elemento',element);
            var nombreProducto = document.getElementById("nombreProducto");
            var negrita = document.createElement("b");

            negrita.innerHTML = element.nombreComercial;
            nombreProducto.appendChild(negrita);

            // var descripcion = document.getElementById('descripcion');
            // descripcion.innerHTML = element.descripcion;

            var costoProducto = document.getElementById("costoProducto");
            const precioId = $("#idPrecio").val() ?? "1";
            const preciocol = "precioU" + precioId;
            const preciocajacol = "pre_cajape0" + precioId;
            if (element[preciocol] < 1 && element.tipoVenta == "JERARQUIAS") {
              costoProducto.innerHTML =
                " Bs. " + parseFloat(element[preciocajacol] ?? "0").toFixed(2);
            } else {
              costoProducto.innerHTML =
                " Bs. " + parseFloat(element[preciocol] ?? 0).toFixed(2);
            }
            // costoProducto.innerHTML = " Bs." + parseFloat(element.precioU1).toFixed(2) ;

            var descripcion2 = document.getElementById("descripcion2");
            descripcion2.innerHTML = element.descripcion;

            $("#productodatos").append(
              `<div style="font-size:15px;"><b>Código: </b><span style="color:#6f6f6f;margin-left:1px;">${element.idProducto}</span></div>`,
            );
            $("#productodatos").append(
              `<div style="font-size:15px;"><b>Marca: </b><span style="color:#6f6f6f;margin-left:5px;">${element.marca}</span></div>`,
            );

            if (element.tipo == "5") {
              tagSpan = `<span class="etiqueta-nuevo">Nuevo</span>`;
            } else if (element.tipo == "2") {
              tagSpan = `<span class="etiqueta-oferta">Oferta</span>`;
            }
            console.log(element.fotosExistentes);
            imagenes = element.fotosExistentes.split("|");
            console.log(imagenes);
          }

          if (imagenes.length >= 1) {
            $("#visor").append(
              `<img class="img-selector" onclick="abre(this)" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/${imagenes[0]}">`,
            );
          } else {
            $("#visor").append(
              `<img class="img-selector" onclick="abre(this)" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg">`,
            );
          }
          $("#visor").append(tagSpan);
          imagenes.forEach((img) => {
            $("#selectores").append(
              `<img class="img-selector" onclick="abre(this)" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/${img}">`,
            );
          });
          console.log("Imagenes recuperadas.... ", imgs);
        } else {
          console.log("No existen datos");
        }
      })
      .catch((err) => {
        console.log(err);
      });
  }

  function gotoimagenzoom() {
    document.querySelectorAll("#imagenProducto1").forEach((item) => {
      item.addEventListener("click", (event) => {
        console.log(event.target);
        var tagName = event.target.tagName;
        var select = event.target;
        if (tagName == "IMG") {
          console.log("gotoDetails");
          var id = select.getAttribute("data-value");
          console.log("id" + id);
          $("#modalCarrusel").modal("show");
          $("#modalCarrusel").modal("toggle");
          var parametros = { id: id };
          $.ajax({
            type: "POST",
            url: "./checkout/php/carrusel.php",
            data: parametros,
            dataType: "json",
            beforeSend: function (objeto) {
              console.log("Mensaje: Cargando de vuelta...");
              $("#imagen_de_aviso").attr("src", "./img/loading.gif");
            },
            success: function (datos) {
              if (datos.confirma) {
                $("#img_carrusel_indicado").html(datos.carrusel);
                activar_carrusel();
              } else {
                $("#imagen_de_aviso").attr("src", "./img/vacio.gif");
              }
            },
          });
        }
      });
    });
  }

  function activar_carrusel() {
    $(".carousel").carousel();

    $(".carousel-control-prev").click(function () {
      $(".carousel").carousel("prev");
    });

    $(".carousel-control-next").click(function () {
      $(".carousel").carousel("next");
    });

    $(".carousel-indicators").click(function () {
      $(".carousel").carousel("to");
    });
  }

  function totalpaginacion(nropaginas) {
    var idCategoria = document
      .getElementById("idCategoria")
      .getAttribute("data-value");

    console.log("totalpaginacion" + idCategoria);
    // idCategoria

    mainService
      .listartptalpaginacion(idCategoria)
      .then((data) => {
        // console.log(data);
        var jsonData = JSON.parse(data);
        if (jsonData.success) {
          var div = document.getElementById("idTotalpaginacion");

          var total = jsonData.data[0].total;

          var total = Math.ceil(total / 12);

          console.log("total" + total);

          for (let i = 0; i < total; i++) {
            var a = document.createElement("a");
            a.href = "#idTotalpaginacion";
            a.textContent = i + 1;
            if (i == 0) {
              a.setAttribute("class", "selectpagi");
            }

            div.appendChild(a);
          }

          addCarrito();
        } else {
          console.log("No existen datos");
        }
      })
      .catch((err) => {
        console.log(err);
      });
  }

  function selectpagination() {
    document
      .querySelector("#idTotalpaginacion")
      .addEventListener("click", (event) => {
        //handle click
        // console.log("click"+event.target);
        var nropaginas = event.target.innerHTML;

        var x = document.querySelectorAll("#idTotalpaginacion a");

        // console.log(x);
        console.log("nro de paginas" + nropaginas);
        if (!isNaN(nropaginas)) {
          for (i = 0; i < x.length; i++) {
            x[i].setAttribute("class", "hola");
          }
          var divnro = event.target.setAttribute("class", "selectpagi");

          var buscador = document.getElementsByName("buscador")[0].value;
          if (buscador == "") {
            listarProductos(nropaginas);
          } else {
            selectpaginationB(nropaginas);
          }
        }
      });

    // document.querySelectorAll('#idTotalpaginacion').forEach(item => {
    //     item.addEventListener('click', event => {
    //       console.log(event.target);
    //     })
    //   })
  }

  function addreduce() {
    $(document).on("click", ".btn-number", function (e) {
      // console.log("entrooo");

      e.preventDefault();

      fieldName = $(this).attr("data-field");
      type = $(this).attr("data-type");
      var input = $("input[name='" + fieldName + "']");
      var currentVal = parseInt(input.val());
      if (!isNaN(currentVal)) {
        if (type == "minus") {
          if (currentVal > input.attr("min")) {
            input.val(currentVal - 1).change();
          }
          if (parseInt(input.val()) == input.attr("min")) {
            $(this).attr("disabled", true);
          }
        } else if (type == "plus") {
          if (currentVal < input.attr("max")) {
            input.val(currentVal + 1).change();
          }
          if (parseInt(input.val()) == input.attr("max")) {
            $(this).attr("disabled", true);
          }
        }
      } else {
        input.val(0);
      }
    });
    $(document).on("focusin", ".input-number", function () {
      // $('.input-number').focusin(function(){
      $(this).data("oldValue", $(this).val());
    });

    $(document).on("change", ".input-number", async function (event) {
      // $('.input-number').change(function() {
      // console.log("entro en input number");

      minValue = parseInt($(this).attr("min"));
      maxValue = parseInt($(this).attr("max"));
      namesd = $(this).attr("name");
      valueCurrent = parseInt($(this).val());
      var idProd = event.target.name.match(/\[(.*?)\]/)[1];

      let error = false;
      // console.log(namesd);
      if (valueCurrent >= minValue) {
        $(
          ".btn-number[data-type='minus'][data-field='" + namesd + "']",
        ).removeAttr("disabled");
      } else {
        error = true;
        alert("Sorry, the minimum value was reached");
        $(this).val($(this).data("oldValue"));
      }
      if (valueCurrent <= maxValue) {
        $(
          ".btn-number[data-type='plus'][data-field='" + namesd + "']",
        ).removeAttr("disabled");
      } else {
        error = true;
        alert("Sorry, the maximum value was reached");
        $(this).val($(this).data("oldValue"));
      }
      var nombre_cliente = localStorage.getItem("user_cliente");
      var id_cliente = localStorage.getItem("user_id_cliente");
      if (!error && !!id_cliente && !!nombre_cliente) {
        const res = await $.ajax({
          url: "./details/php/cambiarPrecio.php",
          method: "POST",
          data: {
            idProducto: idProd,
            cantidad: valueCurrent,
          },
          dataType: "json",
        });

        if (res.success) {
          $("#costoProducto").html("Bs. " + parseFloat(res.precio).toFixed(2));
        }
      }
    });

    $(".input-number").keydown(function (e) {
      // Allow: backspace, delete, tab, escape, enter and .
      if (
        $.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
        // Allow: Ctrl+A
        (e.keyCode == 65 && e.ctrlKey === true) ||
        // Allow: home, end, left, right
        (e.keyCode >= 35 && e.keyCode <= 39)
      ) {
        // let it happen, don't do anything
        return;
      }
      // Ensure that it is a number and stop the keypress
      if (
        (e.shiftKey || e.keyCode < 48 || e.keyCode > 57) &&
        (e.keyCode < 96 || e.keyCode > 105)
      ) {
        e.preventDefault();
      }
    });
  }

  function addCarrito() {
    document.querySelectorAll("#productodatos").forEach((item) => {
      item.addEventListener("click", (event) => {
        // console.log(event.target.tagName);
        var tagName = event.target.tagName;
        var select = event.target;

        if (tagName == "A" || tagName == "I") {
          console.log("carrito agregado");

          var id = select.getAttribute("data-value");

          var input = $("input[name='quant[" + id + "]']");
          var currentVal = parseInt(input.val());

          var cantidad = currentVal;
          // producto = new Item(id, 1);
          // const resultado = carrito.find(proc => proc.id === '4931' );
          if (carrito.has(id)) {
            console.log(carrito.get(id) + "obtener carrito");
            cantidad = carrito.get(id) + currentVal;
          }
          carrito.set(id, cantidad);

          console.log("currentVal" + currentVal);

          var carritototal = document.getElementById("carritototal");
          carritototal.innerHTML = carrito.size;

          if (typeof Storage !== "undefined") {
            // Store
            // localStorage.setItem("carrito", carrito);
            localStorage.setItem(
              nombrecarrito,
              JSON.stringify(Array.from(carrito.entries())),
            );

            console.log("guardado");
            map = new Map(JSON.parse(localStorage.getItem(nombrecarrito)));
            console.log(map);
            // avisos("Producto Agregado");
            alertify.success("Producto Agregado");
            // Retrieve
            // document.getElementById("result").innerHTML = localStorage.getItem("lastname");
          } else {
            console.log("Erroe storage");
          }
        }
      });
    });
  }

  function cargarCarritoStorage() {
    if (typeof Storage !== "undefined") {
      console.log("cargarCarritoStorage");
      // console.log(localStorage.carrito);
      if (
        localStorage.getItem("user_email") !== "" &&
        localStorage.getItem("user_email") !== null
      ) {
        nombrecarrito = "carrito" + localStorage.getItem("user_email");
        console.log(nombrecarrito);
        console.log(localStorage.getItem("user_email"));
      }
      // console.log(localStorage.carrito);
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

  // function listarMenu2() {
  //   console.log("Listado Categorias y marcas");
  //   mainService
  //     .listarCategorias()
  //     .then((data) => {
  //       var jsonData = JSON.parse(data);
  //       console.log("JSONDATA5", jsonData);
  //       if (jsonData.success) {
  //         var ulf = document.getElementById("todoListo");
  //         // <ul class="dropdown-menu">
  //         var ulprim = document.createElement("ul");
  //         ulprim.setAttribute("class", "dropdown-menu show");
  //         ulprim.setAttribute("aria-labellebdy", "navbarDropdownMenuLink");
  //         ulprim.setAttribute("style", "width: auto; ");

  //         var span = document.createElement("span");
  //         span.setAttribute("class", "caret");

  //         // butt.insertBefore(span,butt.firstChild);
  //         // ul.appendChild(butt);

  //         for (let i = 0; i < jsonData.data.length; i++) {
  //           const element = jsonData.data[i];
  //           var liprim = document.createElement("li");
  //           if (element.marca.length != 0) {
  //             //   console.log("aqui hay una marca");
  //             //   console.log("element", element);
  //             liprim.setAttribute("class", "dropdown-submenu");
  //             // <a class="test" tabindex="-1" href="#">New dropdown <span class="caret"></span></a>

  //             // var div = document.createElement("div");
  //             // div.setAttribute("class", "dropdown-submenu");
  //             var a = document.createElement("a");
  //             a.setAttribute("id", "dropdownMenu" + element.idGrupo);
  //             a.setAttribute("class", "dropdown-item dropdown-toggle");
  //             a.href = "#";
  //             var span = document.createElement("span");
  //             span.setAttribute("class", "caret");

  //             a.textContent = element.grupo;
  //             a.setAttribute("data-toggle", "dropdown");

  //             var ul2 = document.createElement("ul");
  //             ul2.setAttribute("class", "dropdown-menu");
  //             ul2.setAttribute("style", "overflow:auto; max-height:465px");

  //             for (let j = 0; j < jsonData.data[i].marca.length; j++) {
  //               const element2 = jsonData.data[i].marca[j];
  //               // console.log("textContent", element2);
  //               // <li><a tabindex="-1" href="#">2nd level dropdown</a></li>
  //               var li2 = document.createElement("li");
  //               var a2 = document.createElement("a");
  //               // a2.setAttribute("tabindex", "-1");
  //               a2.href = "#";
  //               a2.setAttribute("class", "dropdown-item");
  //               a2.textContent = element2.familia;
  //               a2.setAttribute(
  //                 "id",
  //                 element.idGrupo + ":" + element2.idFamilia
  //               );

  //               li2.insertBefore(a2, li2.firstChild);
  //               ul2.insertBefore(li2, ul2.firstChild);
  //               // div2.insertBefore(a2, div2.firstChild);
  //             }

  //             // div.insertBefore(div2, div.firstChild);
  //             liprim.insertBefore(ul2, liprim.firstChild);
  //             liprim.insertBefore(a, liprim.firstChild);

  //             // div.insertBefore(a, div.firstChild);
  //             // ul.appendChild(div);
  //           } else {
  //             //   console.log("aqui no hay no marca");
  //             //   console.log("element2", element);
  //             // <li><a tabindex="-1" href="#">CSS</a></li>
  //             var a = document.createElement("a");
  //             a.setAttribute("class", "dropdown-item");
  //             a.setAttribute("data-value", "" + element.grupo);

  //             var icon = document.createElement("icon");
  //             icon.setAttribute("class", "fa fa-user");
  //             icon.style.paddingRight = "20px";
  //             icon.style.paddingLeft = "10px";

  //             a.id = element.idGrupo;
  //             a.href = "#";
  //             a.textContent = element.grupo;
  //             // a.setAttribute("data-toggle", "dropdown");
  //             // a.setAttribute("tabindex","-1");
  //             a.insertBefore(icon, a.firstChild);
  //             // a.appendChild(icon);
  //             // element.grupo;
  //             // ul.appendChild(a);
  //             liprim.insertBefore(a, liprim.firstChild);
  //           }
  //           ulprim.appendChild(liprim);
  //         }

  //         ulf.insertBefore(ulprim, ulf.firstChild);
  //       } else {
  //         console.log("No existen datos");
  //       }
  //     })
  //     .catch((err) => {
  //       console.log(err);
  //     });
  // }

  function listarCategorias() {
    console.log("listar categorias");

    mainService
      .listarCategorias()
      .then((data) => {
        // console.log(data);
        var jsonData = JSON.parse(data);
        if (jsonData.success) {
          var ul = document.getElementById("idCategorias");

          for (let i = 0; i < jsonData.data.length; i++) {
            // <a class="dropdown-item" href="#"><i class="fa fa-user" ></i>Action</a>
            const element = jsonData.data[i];

            var a = document.createElement("a");
            a.setAttribute("class", "dropdown-item");
            a.setAttribute("data-value", "" + element.grupo);
            var icon = document.createElement("icon");
            icon.setAttribute("class", "fa fa-user");
            icon.style.paddingRight = "20px";
            icon.style.paddingLeft = "10px";

            a.id = element.idGrupo;
            a.href = "#";
            a.textContent = element.grupo;
            a.insertBefore(icon, a.firstChild);
            // a.appendChild(icon);

            element.grupo;
            ul.appendChild(a);
          }
        } else {
          console.log("No existen datos");
        }
      })
      .catch((err) => {
        console.log(err);
      });
  }

  // function selectcategoria() {
  //   document.querySelector("#todoListo").addEventListener("click", (event) => {
  //     var idahora = event.target.id.toString();
  //     var h = idahora.substring(0, 1);
  //     if (h != "d") {
  //       // console.log(event.target.id);

  //       var form = document.createElement("form");
  //       form.setAttribute("action", "shop-grid.php");
  //       form.setAttribute("method", "post");

  //       var ids = idahora.split(":");
  //       if (ids.length === 2) {
  //         var idmarca = document.createElement("input");
  //         idmarca.value = ids[1];
  //         idmarca.setAttribute("name", "idmarca");
  //         form.appendChild(idmarca);
  //       }
  //       var categoria = document.createElement("input");
  //       categoria.value = ids[0];
  //       categoria.setAttribute("name", "categoria");

  //       // form.setAttribute('target','_blank');

  //       var active = document.createElement("input");
  //       active.value = "shop";
  //       active.setAttribute("name", "active");

  //       var categorianombre = document.createElement("input");
  //       categorianombre.value = event.target.getAttribute("data-value");
  //       categorianombre.setAttribute("name", "categorianombre");

  //       form.appendChild(categoria);
  //       form.appendChild(active);
  //       form.appendChild(categorianombre);

  //       document.body.appendChild(form);
  //       form.submit();
  //       form.remove();
  //     }

  //     // handle click
  //     // event.target.id;
  //     //
  //   });
  // }

  function avisos(texto) {
    swal({
      title: "Listo!",
      text: texto,
      icon: "success",
      dangerMode: true,
    });
  }
  function onerror() {
    console.log("erorrrrrr");
  }
});

function anterior_imagen() {
  // console.log(imagenes);
  tamano = imagenes.length;
  num = parseInt($("#num_imagen").val());
  idProducto = parseInt($("#id_producto").val());
  if (num < 0) {
    num = 0;
  } else {
    num = num - 1;
  }
  if (num > -1) {
    imagen = imagenes[num];
    // console.log('img: ',imagen,num);
    var imagenProducto1 = document.getElementById("imagenProducto1");
    imagenProducto1.src =
      "https://webinventario.com/producto/base_imagen/utilcenter/normal/" +
      imagen;
    imagenProducto1.onerror =
      "https://webinventario.com/producto/base_imagen/utilcenter/normal/" +
      imagen;
    imagenProducto1.setAttribute(
      "onerror",
      "this.src='https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg'",
    );
    imagenProducto1.setAttribute("data-field", "quant[" + idProducto + "]");
    imagenProducto1.setAttribute("data-value", idProducto + "");
    $("#num_imagen").val(num);
  }
}

function siguiente_imagen() {
  // console.log(imagenes);
  tamano = parseInt(imagenes.length) - 1;
  num = parseInt($("#num_imagen").val());
  idProducto = parseInt($("#id_producto").val());
  if (num == tamano) {
    num = tamano;
  } else {
    num += 1;
    // console.log('sig: ',num);
  }
  imagen = imagenes[num];
  console.log("img: ", imagen, num);
  var imagenProducto1 = document.getElementById("imagenProducto1");
  imagenProducto1.src =
    "https://webinventario.com/producto/base_imagen/utilcenter/normal/" +
    imagen;
  imagenProducto1.onerror =
    "https://webinventario.com/producto/base_imagen/utilcenter/normal/" +
    imagen;
  imagenProducto1.setAttribute(
    "onerror",
    "this.src='https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg'",
  );
  imagenProducto1.setAttribute("data-field", "quant[" + idProducto + "]");
  imagenProducto1.setAttribute("data-value", idProducto + "");
  $("#num_imagen").val(num);
}

$(".dropdown-menu a.dropdown-toggle").on("click", function (e) {
  if (!$(this).next().hasClass("show")) {
    $(this).parents(".dropdown-menu").first().find(".show").removeClass("show");
  }
  var $subMenu = $(this).next(".dropdown-menu");
  $subMenu.toggleClass("show");

  $(this)
    .parents("li.nav-item.dropdown.show")
    .on("hidden.bs.dropdown", function (e) {
      $(".dropdown-submenu .show").removeClass("show");
    });

  return false;
});

function atras_datelle(
  idproducto,
  paginaproducto,
  buscaproducto,
  marcaproducto,
  categoriaproducto,
) {
  // console.log("return - grid");
  // console.log('retornar: ',idproducto,paginaproducto,buscaproducto,marcaproducto,categoriaproducto);

  var form = document.createElement("form");
  form.setAttribute("action", "shop-grid.php");
  form.setAttribute("method", "post");

  var imputid = document.createElement("input");
  imputid.value = idproducto;
  imputid.setAttribute("name", "sw");

  var categoria = document.createElement("input");
  categoria.value = categoriaproducto;
  categoria.setAttribute("name", "categoria");

  var marca = document.createElement("input");
  marca.value = marcaproducto;
  marca.setAttribute("name", "idmarca");

  var buscar = document.createElement("input");
  buscar.value = buscaproducto;
  buscar.setAttribute("name", "buscar");

  var pagina = document.createElement("input");
  pagina.value = paginaproducto;
  pagina.setAttribute("name", "pagina");

  form.appendChild(imputid);
  form.appendChild(categoria);
  form.appendChild(marca);
  form.appendChild(buscar);
  form.appendChild(pagina);

  document.body.appendChild(form);
  form.submit();
  form.remove();
}

function abre(T) {
  console.log(T.src, "  ANTES");
  var ruta = T.src.replace("/s90-Ic42/", "/s590-Ic42/");
  document.querySelector("#visor img").src = ruta;
  console.log("RUTA ACTUAL ", ruta);
}

function sugerencia(buscaPor, id) {
  console.log("********************\nBuscaPor: ", buscaPor, " con   ", id);
  $.ajax({
    type: "POST",
    url: "./main/php/productoAleatorio.php",
    data: { cantidad: 4, parametro: buscaPor, valor: 1 },
    dataType: "json",
    beforeSend: function (objeto) {
      $("#productos-similares").html("");
    },
    success: function (datos) {
      if (datos.success) {
        let cad = "";
        if (datos.data.length > 0) {
          cad += `
          <div class="col-sm-6 form-inline">
            <div class="col-sm-6">
              <div class="banner__pic ofertafondo productoimagenp">
                <div class="row">
                  <div class="col-sm-12">
                    <a onclick="ver_detalle(${datos.data[0].idProducto}, ${datos.data[0].idLinea})">
                      <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[0].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[0].nombreComercial}">
                    </a>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-12 altura_texto">
                    <output><b>${datos.data[0].nombreComercial}</b></output><br><output> Bs. ${Number(parseFloat(datos.data[0].precio).toFixed(2))}</output>
                  </div>
                </div>
              </div>
            </div>
          `;
          if (datos.data.length > 1) {
            cad += `
            <div class="col-sm-6">
              <div class="banner__pic ofertafondo productoimagenp">
                <div class="row">
                  <div class="col-sm-12">
                    <a onclick="ver_detalle(${datos.data[1].idProducto}, ${datos.data[1].idLinea})">
                      <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[1].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[1].nombreComercial}">
                    </a>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-12 altura_texto">
                    <output><b>${datos.data[1].nombreComercial}</b></output><br><output> Bs. ${Number(parseFloat(datos.data[1].precio).toFixed(2))}</output>
                  </div>
                </div>
              </div>
            </div>
          </div>`;
            if (datos.data.length == 4) {
              cad += ` 
              <div class="col-sm-6 form-inline">
                <div class="col-sm-6">
                  <div class="banner__pic ofertafondo productoimagenp">
                    <div class="row">
                      <div class="col-sm-12">
                        <a onclick="ver_detalle(${datos.data[2].idProducto}, ${datos.data[2].idLinea})">
                        <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[2].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[2].nombreComercial}">
                        </a>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-12 altura_texto">
                        <output><b>${datos.data[2].nombreComercial}</b></output><br><output> Bs. ${Number(parseFloat(datos.data[2].precio).toFixed(2))}</output>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="banner__pic ofertafondo productoimagenp">
                    <div class="row">
                      <div class="col-sm-12">
                        <a onclick="ver_detalle(${datos.data[3].idProducto}, ${datos.data[3].idLinea})">
                        <img class="img-responsive" src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${datos.data[3].idProducto}.jpg" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" style="height:100%;" title="${datos.data[3].nombreComercial}">
                        </a>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-12 altura_texto">
                        <output><b>${datos.data[3].nombreComercial}</b></output><br><output> Bs. ${Number(parseFloat(datos.data[3].precio).toFixed(2))}</output>
                      </div>
                    </div>
                  </div>
                </div>
              </div>`;
            }
          }
        }
        $("#productos-similares").html(`
        <div class="row">
          ${cad}
        </div>
        `);
      } else {
        console.log("Ocurrio un error------ ", datos);
      }
    },
    error: function (err) {
      console.log("OCURRIO ERROR INERTNO ", err.responseText);
    },
  });
}
