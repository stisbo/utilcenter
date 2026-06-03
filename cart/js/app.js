var carrito = new Map([]);
var mainService = new MainService($);
var nombrecarrito = "carrito";
// CUANDO EL DOCUMENTO ESTE LISTO
$(document).ready(function () {
  console.log(
    "La resolución de tu pantalla es: " + screen.width + " x " + screen.height,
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

  function calcularEnvio(total) {
    var storage;
    try {
      if (localStorage.getItem) {
        // sobre los montos
        var normal = localStorage.getItem("user_normal");
        if (normal == null) {
          normal = 10;
        }
        normal = parseFloat(normal);
        var medio = localStorage.getItem("user_medio");
        if (medio == null) {
          medio = 15;
        }
        medio = parseFloat(medio);
        var alto = localStorage.getItem("user_alto");
        if (alto == null) {
          alto = 20;
        }
        alto = parseFloat(alto);
        var descuento = localStorage.getItem("user_descuento");
        if (descuento == null) {
          descuento = 750;
        }
        descuento = parseFloat(descuento);
      }
    } catch (e) {
      storage = {};
    }

    // console.log("entrooo calcular envio "+total,normal,medio,alto,descuento);
    var envio = document.getElementById("envio");
    var costo = 0;
    if (total > 0) {
      if (total <= descuento) {
        // console.log("si ",normal);
        costo = normal;
        envio.innerHTML = "Bs. " + costo.toFixed(2);
        if (total <= 250) {
          // console.log("si ",medio);
          costo = medio;
          envio.innerHTML = "Bs. " + costo.toFixed(2);
          if (total <= 100) {
            // console.log("si ",medio);
            costo = medio;
            envio.innerHTML = "Bs. " + costo.toFixed(2);
          } else {
            // console.log("si ",alto);
            costo = alto;
            envio.innerHTML = "Bs. " + costo.toFixed(2);
          }
        }
      } else {
        costo = 0;
        envio.innerHTML = "Bs. " + costo.toFixed(2);
      }

      var totalsuma = total + costo;
      var tota = document.getElementById("total");
      tota.innerHTML = "Bs. " + totalsuma.toFixed(2);
    } else {
      var totalsuma = 0;
      var tota = document.getElementById("total");
      tota.innerHTML = "Bs. " + totalsuma.toFixed(2);
    }
  }

  cargarCarritoStorage();

  // listarCategorias();
  // listarMenu2();
  // selectcategoria();

  var buscador = document.getElementsByName("buscador")[0].value;
  if (buscador == "") {
    // listarProductos(1);
    console.log("buscador vacio");
  } else {
    console.log("buscador lleno");
    selectpaginationB(1);
  }

  addreduce();
  addCarrito();
  vaciarCarrito();

  function vaciarCarrito() {
    $(document).on("click", "#vaciarcarrito", function (e) {
      // console.log("entrooo");

      var total = document.getElementById("total");
      total.innerHTML = "Bs. 0.00";
      var subtotal = document.getElementById("subtotal");
      subtotal.innerHTML = "Bs. 0.00";

      carrito.clear();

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

        // Retrieve
        // document.getElementById("result").innerHTML = localStorage.getItem("lastname");
      } else {
        console.log("Erroe storage");
      }
      document.getElementById("tablaCarrito").innerHTML = "";
    });
  }

  function addreduce() {
    $(document).on("click", ".btn-number", function (e) {
      console.log("entrooo addREDUCE");
      e.preventDefault();
      fieldName = $(this).attr("data-field");
      let idProd = fieldName.match(/\[(.*?)\]/)[1];
      console.log(fieldName, "VALOR FIELDNAME");
      type = $(this).attr("data-type");
      var input = $("input[name='" + fieldName + "']");
      var currentVal = parseInt(input.val());
      console.log(currentVal, " Valor actual");
      if (!isNaN(currentVal)) {
        if (type == "minus") {
          if (currentVal > input.attr("min")) {
            input.val(currentVal - 1).change();
          }
          if (parseInt(input.val()) == input.attr("min")) {
            $(this).attr("disabled", false);
          }
        } else if (type == "plus") {
          if (currentVal < input.attr("max")) {
            input.val(currentVal + 1).change();
          }
          if (parseInt(input.val()) == input.attr("max")) {
            $(this).attr("disabled", false);
          }
        }
      } else {
        input.val(0);
      }
    });

    $(document).on("click", ".eliminar_producto", function (e) {
      console.log("entrooo");

      fieldName = $(this).attr("data-field");
      console.log(fieldName);
      var div = document.getElementById("idproducto" + fieldName);
      // console.log(div);
      div.remove();

      if (
        localStorage.getItem("user_email") !== "" &&
        localStorage.getItem("user_email") !== null
      ) {
        nombrecarrito = "carrito" + localStorage.getItem("user_email");
        console.log(nombrecarrito);
        console.log(localStorage.getItem("user_email"));
        if (
          localStorage.getItem(nombrecarrito) !== null &&
          localStorage.getItem(nombrecarrito) !== ""
        ) {
          map_email = new Map(JSON.parse(localStorage.getItem(nombrecarrito)));
          console.log("carrito email: ", map_email);
          map_email.delete(fieldName);
          console.log("carrito email Red: ", map_email);
          mapa_new = JSON.stringify(Array.from(map_email));
          console.log(mapa_new);
          localStorage.removeItem(nombrecarrito);
          localStorage.setItem(nombrecarrito, mapa_new);
        }
      }

      carrito.delete(fieldName);

      var carritototal = document.getElementById("carritototal");
      carritototal.innerHTML = carrito.size;

      if (typeof Storage !== "undefined") {
        // Store
        // localStorage.setItem("carrito", carrito);
        localStorage.carrito = JSON.stringify(Array.from(carrito.entries()));

        console.log("guardado");
        map = new Map(JSON.parse(localStorage.carrito));
        console.log("mapa: ", map);
        // carrito = map;

        let totalsuma = 0;
        document
          .querySelectorAll(".shoping__cart__total")
          .forEach(function (elem) {
            // checkboxesChecked.push(elem.value);
            totalsuma = totalsuma + parseFloat(elem.getAttribute("data-value"));
            console.log(elem.getAttribute("data-value"));
          });
        console.log(totalsuma);
        var total = document.getElementById("total");
        total.innerHTML = "Bs. " + totalsuma.toFixed(2);
        var subtotal = document.getElementById("subtotal");
        subtotal.innerHTML = "Bs. " + totalsuma.toFixed(2);

        calcularEnvio(totalsuma);
        // Retrieve
        // document.getElementById("result").innerHTML = localStorage.getItem("lastname");
      } else {
        console.log("Erroe storage");
      }

      listarCarrito(JSON.stringify(Array.from(carrito.entries())));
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
      valueCurrent = parseInt($(this).val());
      console.log("CAMBIO CAMBIO --", valueCurrent);
      console.log(
        $(this)
          .attr("name")
          .match(/\[(.*?)\]/)[1],
      );

      let id = $(this)
        .attr("name")
        .match(/\[(.*?)\]/)[1];
      var inputElement = $(this);

      // Stock Validation for ALL users
      const response = await $.ajax({
        url: "./php/validarStock.php",
        method: "post",
        data: { idProducto: id, cantidad: valueCurrent },
        dataType: "json",
      });
      if (response.success) {
        if (!response.valid) {
          swal({
            icon: "warning",
            title: "Stock insuficiente",
            text:
              "La cantidad solicitada supera el stock disponible en la tienda seleccionada. Se ha ajustado al máximo disponible: " +
              response.max_stock,
          });
          inputElement.val(response.max_stock).change();
        } else {
          $("#precio" + id).html(
            "Bs. " + parseFloat(response.precio).toFixed(2),
          );
          $("#precio" + id).attr(
            "data-value",
            parseFloat(response.precio).toFixed(2),
          );
        }
      }

      namesd = $(this).attr("name");
      // console.log(namesd);
      if (valueCurrent >= minValue) {
        $(
          ".btn-number[data-type='minus'][data-field='" + namesd + "']",
        ).removeAttr("disabled");
      } else {
        alert("Sorry, the minimum value was reached");
        $(this).val($(this).data("oldValue"));
      }
      if (valueCurrent <= maxValue) {
        $(
          ".btn-number[data-type='plus'][data-field='" + namesd + "']",
        ).removeAttr("disabled");
      } else {
        alert("Sorry, the maximum value was reached");
        $(this).val($(this).data("oldValue"));
      }

      // LOGICA AGREGADA: Actualizar carrito y calcular totales al cambiar input manualmente
      // Note: This runs synchronously. If stock is invalid, the AJAX above will revert it quickly.
      if (carrito.has(id)) {
        carrito.set(id, valueCurrent);
      }

      var precio = document
        .getElementById("precio" + id)
        .getAttribute("data-value");
      var totalprecio = document.getElementById("total" + id);

      totalprecio.innerHTML =
        " Bs. " + parseFloat(parseFloat(precio) * valueCurrent).toFixed(2);
      totalprecio.setAttribute(
        "data-value",
        parseFloat(parseFloat(precio) * valueCurrent) + "",
      );

      if (typeof Storage !== "undefined") {
        if (typeof nombrecarrito !== "undefined") {
          localStorage.setItem(
            nombrecarrito,
            JSON.stringify(Array.from(carrito.entries())),
          );
        } else {
          // Fallback or skip if nombrecarrito is not in scope (it usually is global or defined above)
          localStorage.setItem(
            "carrito",
            JSON.stringify(Array.from(carrito.entries())),
          );
        }
        // console.log("guardado manual", carrito);
      }

      const totalsuma = calculaTotalGlobal();
      calcularEnvio(totalsuma);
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
    // document.querySelectorAll("#litacarritos").forEach((item) => {
    document.querySelectorAll("#tablaCarrito").forEach((item) => {
      item.addEventListener("click", (event) => {
        console.log(event.target);
        var tagName = event.target.tagName;
        var select = event.target;
        if (tagName == "SPAN" || tagName == "BUTTON") {
          // console.log("carrito agregado");
          var id = select.getAttribute("data-value");
          // console.log("creo que fall" + id);
          if (id != null) {
            var input = $("input[name='quant[" + id + "]']");
            var currentVal = parseInt(input.val());
            // console.log("que pasas " + currentVal);
            var type = select.getAttribute("data-type");
            if (type == "minus") {
              if (currentVal != 1) {
                currentVal = currentVal - 1;
              }
            } else {
              currentVal = currentVal + 1;
            }

            console.log(currentVal);
            var cantidad = currentVal;
            if (carrito.has(id)) {
              console.log(carrito.get(id) + "obtener carrito");
              cantidad = currentVal;
            }
            carrito.set(id, cantidad);

            console.log("currentVal" + currentVal);

            var totalprecio = document.getElementById("total" + id);

            var precio = document
              .getElementById("precio" + id)
              .getAttribute("data-value");
            totalprecio.innerHTML =
              " Bs. " + parseFloat(parseFloat(precio) * cantidad).toFixed(2);
            totalprecio.setAttribute(
              "data-value",
              parseFloat(parseFloat(precio) * cantidad) + "",
            );

            var carritototal = document.getElementById("carritototal");
            carritototal.innerHTML = carrito.size;

            const totalsuma = calculaTotalGlobal();
            calcularEnvio(totalsuma);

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

              // Retrieve
              // document.getElementById("result").innerHTML = localStorage.getItem("lastname");
            } else {
              console.log("Erroe storage");
            }
          }
        }
      });
    });
  }

  // function listarMenu2() {
  //   console.log("Listado Categorias y marcas");
  //   mainService
  //     .listarCategorias()
  //     .then((data) => {
  //       var jsonData = JSON.parse(data);
  //       console.log("JSONDATA3", jsonData);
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

  function listaTablaCarrito(listacarrito) {
    console.log("Lista de carrito TABLA:  ", listacarrito);

    mainService.listarCarrito(listacarrito).then((data) => {
      var jsonData = JSON.parse(data);
      if (jsonData.success) {
        if (jsonData.productosEliminados) {
          swal({
            icon: "warning",
            title: "Productos agotados",
            text: "Algunos productos fueron eliminados de su carrito por falta de stock en la tienda seleccionada.",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Entendido",
          });

          // Sync carrito map
          // Create a Set of valid IDs
          let validIds = new Set();
          if (jsonData.data && jsonData.data.length > 0) {
            for (let i = 0; i < jsonData.data.length; i++) {
              validIds.add(String(jsonData.data[i].idProducto));
            }
          }

          // Remove invalid from map
          let keysToDelete = [];
          for (let key of carrito.keys()) {
            if (!validIds.has(String(key))) {
              keysToDelete.push(key);
            }
          }
          keysToDelete.forEach((k) => carrito.delete(k));

          // Update LocalStorage
          let nombrecarritoKey = "carrito";
          if (
            localStorage.getItem("user_email") !== "" &&
            localStorage.getItem("user_email") !== null
          ) {
            nombrecarritoKey = "carrito" + localStorage.getItem("user_email");
          }

          if (typeof Storage !== "undefined") {
            localStorage.setItem(
              nombrecarritoKey,
              JSON.stringify(Array.from(carrito.entries())),
            );
          }

          // Update badge count
          var carritototal = document.getElementById("carritototal");
          if (carritototal) {
            carritototal.innerHTML = carrito.size;
          }
        }

        var tbody = $("#tablaCarrito");
        console.log(jsonData, "DATOS TABLA CARRITO inicio");

        for (let i = 0; i < jsonData.data.length; i++) {
          const element = jsonData.data[i];
          const id = element.idProducto;
          let precio = 0.0;
          let total = 0.0;
          if (element.precioFinal < 1 && element.tipoVenta == "JERARQUIAS") {
            precio = parseFloat(element.pre_cajape01).toFixed(2);
            total = parseFloat(
              carrito.get(element.idProducto) * precio,
            ).toFixed(2);
          } else {
            precio = parseFloat(element.precioFinal).toFixed(2);
            total = parseFloat(
              carrito.get(element.idProducto) * precio,
            ).toFixed(2);
          }
          tbody.append(`
              <tr style="width:150px" id="idproducto${id}">
                <td>
                  <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_${id}.jpg" alt="img" width="50" onerror="this.src='https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg'" data-field="quant[${id}]">
                </td>
                <td>${element.nombreComercial}</td>
                <td style="text-align: right;" id="precio${id}" data-value="${precio}">Bs. ${precio}</td>
                <td style="width:143px;">
                  <div class="input-group">
                    <span class="input-group-prepend">
                      <button class="btn btn-outline-secondary btn-number" type="button" data-type="minus" data-field="quant[${id}]" data-value="${id}">
                        <span class="fa fa-minus" data-value="${id}" data-type="minus"></span>
                      </button>
                    </span>
                    <input type="text" name="quant[${id}]" class="form-control input-number" value="${carrito.get(element.idProducto)}" min="1" max="50" style="text-align: center;padding-left:0.01rem !important; padding-right:0.01rem !important">
                    <span class="input-group-append">
                      <button class="btn btn-outline-secondary btn-number" type="button" data-type="plus" data-field="quant[${id}]" data-value="${id}">
                        <span class="fa fa-plus" data-value="${id}" data-type="plus"></span>
                      </button>
                    </span>
                  </div>
                </td>
                <td style="text-align: right;" id="total${id}" data-value="${total}" class="shoping__cart__total">Bs. ${total}</td>
                <td style="text-align:center;">
                  <button class="btn btn-danger eliminar_producto" data-field="${id}"><i class="fa fa-trash"></i></button>
                </td>
              </tr>
            `);
        }

        // revisando la primera carga
        setTimeout(() => {
          const totalsuma = calculaTotalGlobal();
          calcularEnvio(totalsuma);
        }, 750);
      } else {
        console.log("No existen datos");
      }
    });
  }

  function listarCarrito(listacarrito) {
    console.log("listarCarrito" + listacarrito);

    mainService
      .listarCarrito(listacarrito)
      .then((data) => {
        // console.log(data);
        var jsonData = JSON.parse(data);
        if (jsonData.success) {
          // var tbody = document.getElementById('litacarritos');
          var div = document.getElementById("litacarritos");
          div.innerHTML = "";
          sw = false;
          console.log(jsonData, "******");
          for (let i = 0; i < jsonData.data.length; i++) {
            const element = jsonData.data[i];
            if (i % 2 == 0) {
              divcolp = document.createElement("div");
              sw = false;
              divcolp.setAttribute("class", "col-sm-6 form-inline");
            }

            var divcol = document.createElement("div");
            divcol.setAttribute("class", "col-sm-6 productoitem text-center");
            divcol.id = "idproducto" + element.idProducto;

            var divpro = document.createElement("div");
            divpro.setAttribute("class", "productoimagen");

            var aimagen = document.createElement("a");
            aimagen.setAttribute("href", "#");

            var img = document.createElement("img");
            img.src =
              "https://webinventario.com/producto/base_imagen/utilcenter/normal/1_" +
              element.idProducto +
              ".jpg";
            img.setAttribute(
              "onerror",
              'this.src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg"',
            );

            img.setAttribute("width", "100px");
            img.setAttribute("height", "100px");
            img.setAttribute("data-field", "quant[" + element.idProducto + "]");

            aimagen.appendChild(img);
            divpro.appendChild(aimagen);
            divcol.appendChild(divpro);

            var descripcion = document.createElement("p");
            var negrita = document.createElement("b");
            descripcion.setAttribute("class", "descripcion limit-2");
            negrita.innerHTML = element.nombreComercial;
            descripcion.appendChild(negrita);
            divcol.appendChild(descripcion);

            var p = document.createElement("div");
            p.setAttribute("class", "shoping__cart__price");
            p.id = "precio" + element.idProducto;

            if (element.precioU1 < 1 && element.tipoVenta == "JERARQUIAS") {
              p.setAttribute(
                "data-value",
                parseFloat(element.pre_cajape01).toFixed(2) + "",
              );
              p.textContent =
                " Bs. " + parseFloat(element.pre_cajape01).toFixed(2);
            } else {
              p.setAttribute(
                "data-value",
                parseFloat(element.precioU1).toFixed(2) + "",
              );
              p.textContent = " Bs. " + parseFloat(element.precioU1).toFixed(2);
            }

            divcol.appendChild(p);

            var row = document.createElement("div");
            row.setAttribute("class", "row");

            var col = document.createElement("div");
            col.setAttribute("class", "col-lg-12 col-md-12 col-sm-12");

            var inputgroup = document.createElement("div");
            inputgroup.setAttribute("class", "input-group");

            var prepend = document.createElement("span");
            prepend.setAttribute("class", "input-group-prepend");

            var button = document.createElement("button");
            button.setAttribute(
              "class",
              "btn btn-outline-secondary btn-number",
            );
            button.setAttribute("type", "button");
            // button.setAttribute('disabled','disabled');
            button.setAttribute("data-type", "minus");
            button.setAttribute(
              "data-field",
              "quant[" + element.idProducto + "]",
            );
            button.setAttribute("data-value", element.idProducto + "");

            var spanminus = document.createElement("span");
            spanminus.setAttribute("class", "fa fa-minus");
            spanminus.setAttribute("data-value", element.idProducto + "");
            spanminus.setAttribute("data-type", "minus");

            button.appendChild(spanminus);
            prepend.appendChild(button);
            inputgroup.appendChild(prepend);

            var input = document.createElement("input");
            input.setAttribute("type", "text");
            input.setAttribute("name", "quant[" + element.idProducto + "]");
            input.setAttribute("class", "form-control input-number");
            input.setAttribute("value", "" + carrito.get(element.idProducto));
            input.setAttribute("min", "1");
            input.setAttribute("max", "50");
            input.setAttribute("style", "text-align: center");
            // input.setAttribute("disabled", false);

            inputgroup.appendChild(input);

            var append = document.createElement("span");
            append.setAttribute("class", "input-group-append");

            var buttonp = document.createElement("button");
            buttonp.setAttribute(
              "class",
              "btn btn-outline-secondary btn-number",
            );
            buttonp.setAttribute("type", "button");
            buttonp.setAttribute("data-type", "plus");
            buttonp.setAttribute(
              "data-field",
              "quant[" + element.idProducto + "]",
            );
            buttonp.setAttribute("data-value", element.idProducto + "");

            var spanplus = document.createElement("span");
            spanplus.setAttribute("class", "fa fa-plus");
            spanplus.setAttribute("data-value", element.idProducto + "");
            spanplus.setAttribute("data-type", "plus");

            buttonp.appendChild(spanplus);
            append.appendChild(buttonp);
            inputgroup.appendChild(append);

            col.appendChild(inputgroup);

            row.appendChild(col);
            divcol.appendChild(row);

            var divmasmenos = document.createElement("div");
            divmasmenos.setAttribute("class", "container-fluid");

            var row = document.createElement("div");
            row.setAttribute("class", "row");

            var coltotal = document.createElement("div");
            coltotal.setAttribute(
              "class",
              "col-lg-12 col-md-12 shoping__cart__total text-center",
            );
            coltotal.id = "total" + element.idProducto;
            if (element.precioU1 < 1 && element.tipoVenta == "JERARQUIAS") {
              // p.innerHTML = " Bs." + parseFloat(element.pre_cajape01).toFixed(2) ;
              coltotal.setAttribute(
                "data-value",
                "" +
                  parseFloat(
                    carrito.get(element.idProducto) *
                      parseFloat(element.pre_cajape01).toFixed(2),
                  ).toFixed(2),
              );
              coltotal.textContent =
                " Bs. " +
                parseFloat(
                  carrito.get(element.idProducto) *
                    parseFloat(element.pre_cajape01).toFixed(2),
                ).toFixed(2);
            } else {
              // p.innerHTML = " Bs." + parseFloat(element.precioU1).toFixed(2) ;
              coltotal.setAttribute(
                "data-value",
                "" +
                  parseFloat(
                    carrito.get(element.idProducto) *
                      parseFloat(element.precioU1).toFixed(2),
                  ).toFixed(2),
              );
              coltotal.textContent =
                " Bs. " +
                parseFloat(
                  carrito.get(element.idProducto) *
                    parseFloat(element.precioU1).toFixed(2),
                ).toFixed(2);
            }
            row.appendChild(coltotal);

            divmasmenos.appendChild(row);

            var divagregar = document.createElement("div");
            divagregar.setAttribute(
              "class",
              "container-fluid productocarritolista",
            );

            var rowagre = document.createElement("div");
            rowagre.setAttribute("class", "row");

            var divagre = document.createElement("div");
            divagre.setAttribute("class", "col-lg-12 col-md-12");
            var a = document.createElement("a");
            a.setAttribute("type", "button");
            a.setAttribute("href", "#");
            a.setAttribute(
              "class",
              "btn btn-block btn-danger eliminar_producto",
            );
            a.setAttribute("data-field", "" + element.idProducto);

            var span = document.createElement("span");
            span.setAttribute("class", "icon_close");
            span.setAttribute("style", "color:white");
            a.appendChild(span);
            divagre.appendChild(a);

            rowagre.appendChild(divagre);
            divagregar.appendChild(rowagre);

            divcol.appendChild(divmasmenos);
            divcol.appendChild(divagregar);

            if (i % 2 == 1) {
              divcolp.appendChild(divcol);
              sw = true;
              div.appendChild(divcolp);
            } else {
              divcolp.appendChild(divcol);
            }
          }
          if (!sw) {
            var divcol = document.createElement("div");
            divcol.setAttribute("class", "col-sm-6 productoitem");
            divcolp.appendChild(divcol);
            div.appendChild(divcolp);
          }

          var proQty = $(".pro-qty");
          // proQty.prepend('<span class="dec qtybtn">-</span>');
          // proQty.append('<span class="inc qtybtn">+</span>');
          proQty.on("click", ".qtybtn", function () {
            // console.log("hola");
            var $button = $(this);
            var oldValue = $button.parent().find("input").val();
            if ($button.hasClass("inc")) {
              var newVal = parseFloat(oldValue) + 1;
            } else {
              // Don't allow decrementing below zero
              if (oldValue > 0) {
                var newVal = parseFloat(oldValue) - 1;
              } else {
                newVal = 0;
              }
            }
            $button.parent().find("input").val(newVal);
          });

          let totalsuma = 0;
          document
            .querySelectorAll(".shoping__cart__total")
            .forEach(function (elem) {
              // checkboxesChecked.push(elem.value);
              totalsuma =
                totalsuma + parseFloat(elem.getAttribute("data-value"));
              // console.log(elem);
            });

          var total = document.getElementById("total");
          total.innerHTML = "Bs. " + totalsuma.toFixed(2);
          var subtotal = document.getElementById("subtotal");
          subtotal.innerHTML = "Bs. " + totalsuma.toFixed(2);

          calcularEnvio(totalsuma);

          // console.log(totalsuma.toFixed(2));
        } else {
          console.log("No existen datos");
        }
      })
      .catch((err) => {
        console.log(err);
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

        console.log(carrito.values());

        // console.log("LISTAR CARRITO ",JSON.stringify(Array.from(carrito.keys())));

        listaTablaCarrito(JSON.stringify(Array.from(carrito.entries())));

        // listarCarrito(JSON.stringify(Array.from(carrito.keys())));
        // $('#efectuar_pago').disabled();
        $("#efectuar_pago").show();
        $("#efectuar_pago_disa").hide();
      } else {
        // $('#efectuar_pago').disabled();
        $("#efectuar_pago").hide();
        $("#efectuar_pago_disa").show();
        console.log("vacio storage--");
      }
    } else {
      console.log("Erroe storage");
    }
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
          listarProductos(nropaginas);
        }
      });

    // document.querySelectorAll('#idTotalpaginacion').forEach(item => {
    //     item.addEventListener('click', event => {
    //       console.log(event.target);
    //     })
    //   })
  }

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
  //   });
  // }
});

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

function calculaTotalGlobal() {
  let totalsuma = 0;
  document.querySelectorAll(".shoping__cart__total").forEach(function (elem) {
    totalsuma = totalsuma + parseFloat(elem.getAttribute("data-value"));
    console.log("Recorrido:::", elem);
  });
  console.log("calculaTotalGlobal::", totalsuma);
  var total = document.getElementById("total");
  total.innerHTML = "Bs. " + totalsuma.toFixed(2);
  var subtotal = document.getElementById("subtotal");
  subtotal.innerHTML = "Bs. " + totalsuma.toFixed(2);
  return totalsuma;
}
function productoTabla(id) {}
