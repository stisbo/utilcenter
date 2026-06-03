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
    console.log("entrooo calcular envio " + total);
    var envio = document.getElementById("envio");
    var costo = 0;
    if (total > 0) {
      if (total <= 750) {
        console.log("si");
        costo = 10;
        envio.innerHTML = "Bs. " + costo.toFixed(2);
        if (total <= 250) {
          costo = 15;
          envio.innerHTML = "Bs. " + costo.toFixed(2);

          if (total <= 100) {
            costo = 20;
            envio.innerHTML = "Bs. " + costo.toFixed(2);
          } else {
            costo = 15;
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

  listarCategorias();
  selectcategoria();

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
      document.getElementById("litacarritos").innerHTML = "";
    });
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

    $(document).on("click", ".icon_close", function (e) {
      console.log("entrooo");

      fieldName = $(this).attr("data-field");
      // console.log(fieldName);
      var tr = document.getElementById("tr" + fieldName);
      // console.log(tr);
      tr.remove();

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
    });

    $(document).on("focusin", ".input-number", function () {
      // $('.input-number').focusin(function(){
      $(this).data("oldValue", $(this).val());
    });

    $(document).on("change", ".input-number", function () {
      // $('.input-number').change(function() {
      // console.log("entro en input number");

      minValue = parseInt($(this).attr("min"));
      maxValue = parseInt($(this).attr("max"));
      valueCurrent = parseInt($(this).val());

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
    document.querySelectorAll("#litacarritos").forEach((item) => {
      item.addEventListener("click", (event) => {
        console.log(event.target);
        var tagName = event.target.tagName;
        var select = event.target;
        if (tagName == "SPAN" || tagName == "BUTTON") {
          console.log("carrito agregado");

          var id = select.getAttribute("data-value");
          console.log("creo que fall" + id);
          if (id != null) {
            var input = $("input[name='quant[" + id + "]']");
            var currentVal = parseInt(input.val());
            console.log("que pasas " + currentVal);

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

            console.log(precio);
            totalprecio.innerHTML =
              " Bs. " + parseFloat(parseFloat(precio) * cantidad).toFixed(2);
            totalprecio.setAttribute(
              "data-value",
              parseFloat(parseFloat(precio) * cantidad) + "",
            );

            var carritototal = document.getElementById("carritototal");
            carritototal.innerHTML = carrito.size;

            let totalsuma = 0;
            document
              .querySelectorAll(".shoping__cart__total")
              .forEach(function (elem) {
                // checkboxesChecked.push(elem.value);
                totalsuma =
                  totalsuma + parseFloat(elem.getAttribute("data-value"));
                console.log(elem.getAttribute("data-value"));
              });
            console.log(totalsuma);
            var total = document.getElementById("total");
            total.innerHTML = "Bs. " + totalsuma.toFixed(2);
            var subtotal = document.getElementById("subtotal");
            subtotal.innerHTML = "Bs. " + totalsuma.toFixed(2);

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

  function listarCarrito(listacarrito) {
    console.log("listarCarrito" + listacarrito);

    mainService
      .listarCarrito(listacarrito)
      .then((data) => {
        // console.log(data);
        var jsonData = JSON.parse(data);
        if (jsonData.success) {
          var tbody = document.getElementById("litacarritos");
          // tbody.innerHTML = "";

          for (let i = 0; i < jsonData.data.length; i++) {
            const element = jsonData.data[i];

            var tr = document.createElement("tr");
            tr.id = "tr" + element.idProducto;

            var td1 = document.createElement("td");
            td1.setAttribute("class", "shoping__cart__item");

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

            var h5 = document.createElement("h5");
            h5.textContent = element.nombreComercial;
            td1.appendChild(img);
            td1.appendChild(h5);

            var td2 = document.createElement("td");
            td2.setAttribute("class", "shoping__cart__price");
            td2.id = "precio" + element.idProducto;

            if (element.precioU1 < 1 && element.tipoVenta == "JERARQUIAS") {
              td2.setAttribute(
                "data-value",
                parseFloat(element.pre_cajape01).toFixed(2) + "",
              );
              td2.textContent =
                " Bs. " + parseFloat(element.pre_cajape01).toFixed(2);
            } else {
              td2.setAttribute(
                "data-value",
                parseFloat(element.precioU1).toFixed(2) + "",
              );
              td2.textContent =
                " Bs. " + parseFloat(element.precioU1).toFixed(2);
            }

            var td3 = document.createElement("td");
            td3.setAttribute("class", "shoping__cart__quantity");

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
            td3.appendChild(row);

            var td4 = document.createElement("td");
            td4.setAttribute("class", "shoping__cart__total");
            td4.id = "total" + element.idProducto;

            if (element.precioU1 < 1 && element.tipoVenta == "JERARQUIAS") {
              // p.innerHTML = " Bs." + parseFloat(element.pre_cajape01).toFixed(2) ;
              td4.setAttribute(
                "data-value",
                "" +
                  parseFloat(
                    carrito.get(element.idProducto) *
                      parseFloat(element.pre_cajape01).toFixed(2),
                  ).toFixed(2),
              );
              td4.textContent =
                " Bs. " +
                parseFloat(
                  carrito.get(element.idProducto) *
                    parseFloat(element.pre_cajape01).toFixed(2),
                ).toFixed(2);
            } else {
              // p.innerHTML = " Bs." + parseFloat(element.precioU1).toFixed(2) ;
              td4.setAttribute(
                "data-value",
                "" +
                  parseFloat(
                    carrito.get(element.idProducto) *
                      parseFloat(element.precioU1).toFixed(2),
                  ).toFixed(2),
              );
              td4.textContent =
                " Bs. " +
                parseFloat(
                  carrito.get(element.idProducto) *
                    parseFloat(element.precioU1).toFixed(2),
                ).toFixed(2);
            }

            var td5 = document.createElement("td");
            td5.setAttribute("class", "shoping__cart__item__close");
            var span = document.createElement("span");
            span.setAttribute("class", "icon_close");
            span.setAttribute("data-field", "" + element.idProducto);
            td5.appendChild(span);

            tr.appendChild(td1);
            tr.appendChild(td2);
            tr.appendChild(td3);
            tr.appendChild(td4);
            tr.appendChild(td5);

            tbody.appendChild(tr);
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

        console.log(JSON.stringify(Array.from(carrito.keys())));
        listarCarrito(JSON.stringify(Array.from(carrito.keys())));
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

  function selectcategoria() {
    document
      .querySelector("#idCategorias")
      .addEventListener("click", (event) => {
        //handle click
        console.log(
          "click" + event.target.id + "click" + event.target.innerHTML,
        );
        var form = document.createElement("form");
        form.setAttribute("action", "shop-grid.php");
        form.setAttribute("method", "post");
        // form.setAttribute('target','_blank');

        var categoria = document.createElement("input");
        categoria.value = event.target.id;
        categoria.setAttribute("name", "categoria");

        var active = document.createElement("input");
        active.value = "shop";
        active.setAttribute("name", "active");

        var categorianombre = document.createElement("input");
        categorianombre.value = event.target.getAttribute("data-value");
        categorianombre.setAttribute("name", "categorianombre");

        form.appendChild(categoria);
        form.appendChild(active);
        form.appendChild(categorianombre);
        document.body.appendChild(form);
        form.submit();
        form.remove();
      });
  }
});
