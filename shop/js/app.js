var idMarca = 0;
var paginadorglobal = 0;
var carrito = new Map([]);
var checkboxesChecked = [];
var mainService = new MainService($);

var nombrecarrito = "carrito";
var pagina_actual = 1;
// CUANDO EL DOCUMENTO ESTE LISTO
$(document).ready(function () {
  const grupo = $("#idgrupo");

  console.log(
    "La resolución de tu pantalla es: " + screen.width + " x " + screen.height
  );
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

  cargarCarritoStorage();
  addCarrito();
  gotoDetails();
  addreduce();

  // listarMarcas();

  selectCheckbox();


  function addreduce() {
    $(document).on("click", ".btn-number", function (e) {
      e.preventDefault();
      fieldName = $(this).attr("data-field");
      let idProd = fieldName.match(/\[(.*?)\]/)[1];
      // console.log(idProd,'---- valor ID')
      type = $(this).attr("data-type");
      var input = $("input[name='" + fieldName + "']");
      var currentVal = parseInt(input.val());
      // console.log('tiene cantidad de productos', currentVal)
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
      minValue = parseInt($(this).attr("min"));
      maxValue = parseInt($(this).attr("max"));
      valueCurrent = parseInt($(this).val());
      var idProd = event.target.name.match(/\[(.*?)\]/)[1];
      console.log(valueCurrent);
      console.log(idProd);
      namesd = $(this).attr("name");
      let error = false;
      // console.log(namesd);
      if (valueCurrent >= minValue) {
        $(
          ".btn-number[data-type='minus'][data-field='" + namesd + "']"
        ).removeAttr("disabled");
      } else {
        error = true;
        alert("Sorry, the minimum value was reached");
        $(this).val($(this).data("oldValue"));
      }
      if (valueCurrent <= maxValue) {
        $(
          ".btn-number[data-type='plus'][data-field='" + namesd + "']"
        ).removeAttr("disabled");
      } else {
        error = true;
        alert("Sorry, the maximum value was reached");
        $(this).val($(this).data("oldValue"));
      }
      var nombre_cliente = localStorage.getItem('user_cliente');
      var id_cliente = localStorage.getItem('user_id_cliente');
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
          $("#precio" + idProd).html("Bs. " + parseFloat(res.precio).toFixed(2));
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

  function gotoDetails() {
    var idCategoria = document
      .getElementById("idCategoria")
      .getAttribute("data-value");
    var idMarca = document
      .getElementById("idCategoria")
      .getAttribute("data-idmarca");
    var busca = document
      .getElementById("idCategoria")
      .getAttribute("data-busca");

    document.querySelectorAll("#idlistaProductos").forEach((item) => {
      item.addEventListener("click", (event) => {
        // console.log(event.target);
        var tagName = event.target.tagName;
        var select = event.target;

        var id_precio = localStorage.getItem('user_idprecio');
        if (id_precio == null) {
          id_precio = 1;
        }

        if (tagName == "IMG") {
          var id = select.getAttribute("data-value");
          console.log("id: " + id, idCategoria, idMarca, busca, pagina_actual);
          var form = document.createElement("form");
          form.setAttribute("action", "shop-details.php");
          form.setAttribute("method", "post");

          form.innerHTML = `
            <input type="hidden" name="id" value="${id}">
            <input type="hidden" name="categoria" value="${idCategoria}">
            <input type="hidden" name="marca" value="${idMarca}">
            <input type="hidden" name="busca" value="${busca}">
            <input type="hidden" name="pagina" value="${pagina_actual}">
            <input type="hidden" name="id_precio" value="${id_precio}">`;
          document.body.appendChild(form);
          form.submit();
          form.remove();
        }
      });
    });
  }

  function addCarrito() {
    document.querySelectorAll("#idlistaProductos").forEach((item) => {
      item.addEventListener("click", (event) => {
        // console.log(event.target.tagName);
        var tagName = event.target.tagName;
        var select = event.target;
        var tipoBoton = select.getAttribute("data-type");
        if ((tagName == "A" || tagName == "I" || tagName == "BUTTON") && !tipoBoton) {
          console.log("carrito agregado");

          var id = select.getAttribute("data-value");
          var existencia = select.getAttribute("data-existencia");

          var input = $("input[name='quant[" + id + "]']");
          var currentVal = parseInt(input.val());

          var cantidad = currentVal;
          if (parseInt(cantidad) <= parseInt(existencia)) {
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
                JSON.stringify(Array.from(carrito.entries()))
              );

              console.log("guardado");
              map = new Map(JSON.parse(localStorage.getItem(nombrecarrito)));
              console.log(map);
              alertify.success('Producto agregado');
              // avisos("Producto Agregado");
              // Retrieve
              // document.getElementById("result").innerHTML = localStorage.getItem("lastname");
            } else {
              console.log("Erroe storage");
            }
          } else {
            alertify.warning('Cantidad fuera de stock.');
            // alerta("Cantidad del Producto Insuficiente.");
          }
        }


      });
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
        console.log("vacio storage");
      }
    } else {
      console.log("Erroe storage");
    }
  }


  $("#formprecio").submit(function (e) {
    e.preventDefault();
    let url = window.location.origin;
    url += window.location.pathname;
    const params = new URLSearchParams(window.location.search);
    // params.delete('s');
    params.delete('p');
    const newUrl = url + '?' + params;
    let cadNamesForm = '';
    cadNamesForm += $("#precioMin").val() != '' ? `<input type="hidden" name="precioMin" value="${$("#precioMin").val()}">` : '';
    cadNamesForm += $("#precioMax").val() != '' ? `<input type="hidden" name="precioMax" value="${$("#precioMax").val()}">` : '';
    cadNamesForm += $('input[name="optradio"]:checked').val() != undefined ? `<input type="hidden" name="orden" value="${$('input[name="optradio"]:checked').val()}">` : '<input type="hidden" name="orden" value="ASC">';
    let marcasSeleccionadas = '';
    $('input[name="marca_check"]:checked').each((_, element) => {
      marcasSeleccionadas += $(element).val() + ',';
    })
    marcasSeleccionadas = marcasSeleccionadas.slice(0, -1);
    console.log(marcasSeleccionadas)
    var form = document.createElement("form");
    form.setAttribute("method", "POST");
    form.setAttribute("action", newUrl);
    form.innerHTML = `${cadNamesForm} 
    <input type="hidden" name="marcaGrid" value="${marcasSeleccionadas}">`;
    document.body.appendChild(form);
    form.submit();
    form.remove();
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

  function selectCheckbox() {

    $(document).on("change", "input[type='radio']", function () {
      if (this.checked) {
        console.log("checked radio " + this.value);
      }
    });
  }

  function onerror() {
    console.log("erorrrrrr");
  }
});

$('.prev-next').click((e) => {
  e.preventDefault();
  const max = Number($('#totalPaginacions').val());
  const valor = Number(e.target.dataset.value);
  let params = new URLSearchParams(location.search);
  var parametro = params.get("p")
  parametro = parametro == null ? 1 : parametro;
  let pagina = Number(parametro) + (valor);
  if (pagina >= 1 && pagina <= max) {
    var url = new URL(window.location.href);
    url.searchParams.set('p', `${pagina}`);
    window.location.href = url.toString();
  }
})

$('.page-link.pages').click((e) => {
  e.preventDefault();
  let pagina = e.target.dataset.value;
  // ver si existen valores para enviar por tipo post
  if ($("#hayFiltroOrden").val() != '' || $("#hayFiltroMinimo").val() != '' || $("#hayFiltroMaximo").val() != '') {
    let cadNamesForm = cadenaEnvioPost();

    var url = new URL(window.location.href);
    url.searchParams.set('p', `${pagina}`);
    var form = document.createElement("form");
    form.setAttribute("method", "POST");
    form.setAttribute("action", url.toString());
    form.innerHTML = `${cadNamesForm}`;
    document.body.appendChild(form);
    form.submit();
    form.remove();
  } else {
    var url = new URL(window.location.href);
    url.searchParams.set('p', `${pagina}`);
    window.location.href = url.toString();
  }

})

// $(".list-group-item.marcas-list").click((e)=>{
//   let url = window.location.origin;
//   url += window.location.pathname;
//   const params = new URLSearchParams(window.location.search);
//   // params.delete('s');
//   params.delete('p');
//   const newUrl = url + '?' + params;
//   console.log(e.target.dataset);
//   const idMarca = e.target.dataset.marca;
//   var form = document.createElement("form");
//   form.setAttribute("method", "POST");
//   form.setAttribute("action", newUrl);
//   let cadNamesForm = '';
//   cadNamesForm += $("#precioMin").val() != '' ? `<input type="hidden" name="precioMin" value="${$("#precioMin").val()}">` : '';
//   cadNamesForm += $("#precioMax").val() != '' ? `<input type="hidden" name="precioMax" value="${$("#precioMax").val()}">` : '';
//   cadNamesForm += $('input[name="optradio"]:checked').val() != undefined ? `<input type="hidden" name="orden" value="${$('input[name="optradio"]:checked').val()}">` : '';
//   form.innerHTML = `
//     <input type="hidden" name="marcaGrid" value="${idMarca}">
//     ${cadNamesForm}
//   `;
//   document.body.appendChild(form);
//   form.submit();
//   form.remove();
// })

$(".list-group-item.marcas-list").click((e) => {
  if (e.target.childNodes[0]) {
    const checkbox = $(e.target.childNodes[0]);
    checkbox.prop("checked", !checkbox.prop("checked"));
  }
})



function colocarFooterAlFinal() {
  const contenedor = document.querySelector('.container-fluid.fluidproductos.cont-ajuste-menu');
  const footer = document.querySelector('.container-fluid.footerfondo');

  const alturaContenedor = contenedor.offsetHeight;
  const alturaVentana = window.innerHeight;
  const alturaFooter = footer.offsetHeight;

  if (alturaContenedor + alturaFooter < alturaVentana) {
    const alturaRestante = alturaVentana - alturaContenedor - 300;
    contenedor.style.minHeight = alturaContenedor + alturaRestante + 'px';
  }
}

// Llama a la función cuando se carga la página y cuando se redimensiona la ventana
window.addEventListener('load', colocarFooterAlFinal);
window.addEventListener('resize', colocarFooterAlFinal);

$('#formBuscador').submit((e) => {
  e.preventDefault();
  const busqueda = $('#search').val();
  console.log(busqueda)
  if (busqueda.length > 2) {
    const cadena = window.location.origin + window.location.pathname + `?s=${busqueda}`;
    window.location.href = cadena;
  }
})

$("#search").change(function () {
  // unicamente cuando no tiene ningun valor
  if ($("#search").val() == "") {
    const url = new URLSearchParams(window.location.search);
    url.delete('s');
    window.location.search = url.toString();
  }
})

function cadenaEnvioPost() {
  // console.log("CADENA ENVIO POST")
  let cadNamesForm = '';
  cadNamesForm += $("#hayFiltroMinimo").val() != '' ? `<input type="hidden" name="precioMin" value="${$("#hayFiltroMinimo").val()}">` : '';
  cadNamesForm += $("#hayFiltroMaximo").val() != '' ? `<input type="hidden" name="precioMax" value="${$("#hayFiltroMaximo").val()}">` : '';
  cadNamesForm += $("#hayFiltroOrden").val() != '' ? `<input type="hidden" name="orden" value="${$("#hayFiltroOrden").val()}">` : '<input type="hidden" name="orden" value="ASC">';
  return cadNamesForm;
}

// Logic for mobile-friendly expand on tap
$(document).ready(function () {
  // Toggle active class on click for product name and equivalence
  $(document).on('click', '.nombre-producto, .equivalencia', function (e) {
    e.stopPropagation(); // Prevent closing immediately

    // Optional: Close other expanded items if you want only one open at a time
    // $('.nombre-producto, .equivalencia').not(this).removeClass('active');

    // Toggle current item
    $(this).toggleClass('active');
  });

  // Close when clicking outside
  $(document).on('click', function (e) {
    if (!$(e.target).closest('.nombre-producto, .equivalencia').length) {
      $('.nombre-producto, .equivalencia').removeClass('active');
    }
  });
});