var carrito = new Map([]);
var mainService = new MainService($);
var productos_comprados = [];
var nombrecarrito = "carrito";
function datos_productos(idpro, preci, canti, nombr) {
    this.idpro = idpro;
    this.preci = preci;
    this.canti = canti;
    this.nombr = nombr;
}
var ciclos = 15;
var tiempo = [10000, 7000, 3000, 2000];
var ubi = 0;
var veces = 0; var sw_buscar = true; var id_venta_principal = 0;

var latitud = '-16.495600';
var longitud = '-68.133563';
// CUANDO EL DOCUMENTO ESTE LISTO

$(document).ready(function () {

    recuperar_datos();
    console.log('auto coordenada: ', latitud_cliente, longitud_cliente);
    if (nombre_cliente == '' && id_cliente == 0) {
        $('#inicio_sesion').show();
        $('#fin_sesion').hide();
        $('#boton_listado').hide();
        cargarMapa();
    } else {
        $('#inicio_sesion').hide();
        $('#fin_sesion').show();
        $('#inicio_sesion_texto').text(nombre_cliente);
        $('#inicio_sesion_texto').prop('href', './user/perfil.php');
        $('#boton_listado').show();
        cargarMapaSearch(latitud_cliente, longitud_cliente);
    }
    $('#inicio_sesion_texto').css('color', 'white');

    function calcularEnvio() {

        var storage;
        try {
            if (localStorage.getItem) {
                // sobre los montos
                var normal = localStorage.getItem('user_normal');
                if (normal == null) {
                    normal = 10;
                }
                normal = parseFloat(normal);
                var medio = localStorage.getItem('user_medio');
                if (medio == null) {
                    medio = 15;
                }
                medio = parseFloat(medio);
                var alto = localStorage.getItem('user_alto');
                if (alto == null) {
                    alto = 20;
                }
                alto = parseFloat(alto);
                var descuento = localStorage.getItem('user_descuento');
                if (descuento == null) {
                    descuento = 750;
                }
                descuento = parseFloat(descuento);
            }
        } catch (e) {
            storage = {};
        }

        // console.log("entrooo calcular envio "+total);
        var total = document.getElementById('totalcompra').value;
        var envio = document.getElementById('envio');
        var costo = 0;
        if (total > 0) {
            if (total <= descuento) {
                console.log("si");
                costo = normal;
                envio.innerHTML = "Bs. " + costo.toFixed(2);
                if (total <= 250) {

                    costo = medio;
                    envio.innerHTML = "Bs. " + costo.toFixed(2);

                    if (total <= 100) {
                        costo = medio;
                        envio.innerHTML = "Bs. " + costo.toFixed(2);

                    } else {
                        costo = alto;
                        envio.innerHTML = "Bs. " + costo.toFixed(2);
                    }
                }
            } else {
                costo = 0;
                envio.innerHTML = "Bs. " + costo.toFixed(2);
            }

            var sumatotal = parseFloat(total) + costo;
            console.log(sumatotal);
            // var tota = document.getElementsByClassName('checkout__order__total');
            $('.checkout__order__total').html('Total <span>Bs. ' + sumatotal.toFixed(2) + ' </span>');
            $('#totalcompra').val(sumatotal);

        }
        else {
            var sumatotal = 0;
            $('.checkout__order__total').html('Total <span>Bs. ' + sumatotal.toFixed(2) + ' </span>');
            $('#totalcompra').val(sumatotal);

        }



    }

    cargarCarritoStorage();

    // listarCategorias();
    // listarMenu2();
    //selectcategoria();

    // El listener va asignado al input
    $("#imagen").change(function () {
        console.log("inset image");
        readURL(this);
    });

    $('#formChekout').submit(function (e) {
        e.preventDefault()
        $("#imagen_de_aviso").attr('src', "./img/popup.gif");
        var idcliente = parseInt($('#idusuario').val());

        if (!validarUsuario(idcliente)) {
            redirigirLogin(idcliente);
            return;
        }

        realizarPago(e, idcliente);
    });

    $("#modalConfirmacionQr").on("hidden.bs.modal", function () {
        $('#ok_pagar').show();
        $('#ok_pagando').hide();
        var estado = $('#estado_venta').val();
        var id = parseInt($('#id_venta').val());
        var opera = $('#opera_venta').val();
        console.log('caso: ', estado, id);
        guardar_estado(id, estado, opera);
        clearInterval(identificadorIntervaloDeTiempo);
    });

    function redireccionar() {
        window.location.href = "./user/comprasRealizadas.php";
    }

    document.getElementById("cerrar_modal_confirmacion_sup").addEventListener("click", cerrar_modal_confirmacion, false);

    document.getElementById("cerrar_modal_confirmacion_inf").addEventListener("click", cerrar_modal_confirmacion, false);

    function cerrar_modal_confirmacion() {
        swal({
            title: "Esta seguro?",
            text: "Se procede a suspender el pago",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
            .then((willDelete) => {
                if (willDelete) {
                    swal("Operación anulada", {
                        icon: "success",
                    });
                    $('#ok_pagar').show();
                    $('#ok_pagando').hide();
                    var estado = $('#estado_venta').val();
                    var id = parseInt($('#id_venta').val());
                    var opera = $('#opera_venta').val();
                    console.log('caso: ', estado, id);
                    guardar_estado(id, estado, opera);
                    clearInterval(identificadorIntervaloDeTiempo);
                    cerrar_modal();
                    console.log('reenvio de pagina');
                    redireccionar_compras();
                } else {
                    swal("Continuando con el pago");
                }
            });
    }

    function cargarMapa(listacarrito) {
        var map = L.map('map').
            setView([latitud, longitud],
                16);
        L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            // attribution: 'Map data &copy; <a href="http://openstreetmap.org">OpenStreetMap</a> contributors, <a href="http://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery © <a href="http://cloudmade.com">CloudMade</a>',
            maxZoom: 18
        }).addTo(map);
        L.control.scale().addTo(map);
        // L.marker([-16.4935, -68.1480],{draggable: true}).addTo(map).bindPopup("<B>Nombre</B>:OSO<BR><B>Dirección:</B>Calle Chapare<BR><B>Servicios:</B>DESARROLO DE SOFTWARE<BR><B>Teléfono:</B>70470524");;
        L.marker([latitud, longitud], { draggable: true }).addTo(map).on('move', function (event) {
            // console.log("ENTRNADO AQUI ?",this.getLatLng().lat)
            latitud = this.getLatLng().lat;
            longitud = this.getLatLng().lng;
            $('#inputLatitud').val(this.getLatLng().lat)
            $('#inputLongitud').val(this.getLatLng().lng)
            // $('#inputLongitud').val(this.getLatLng().lng)
            // console.log("INPUT Latitud VALOR : ",$('#inputLatitud').val());
        })
    }

    function cargarMapaSearch(latitud, longitud) {
        var map = L.map('map').setView([latitud, longitud], 16);
        L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18
        }).addTo(map);
        L.control.scale().addTo(map);

        var marker = L.marker([latitud, longitud], { draggable: true }).addTo(map).on('move', function (event) {
            latitud = this.getLatLng().lat;
            longitud = this.getLatLng().lng;
            $('#inputLatitud').val(this.getLatLng().lat)
            $('#inputLongitud').val(this.getLatLng().lng)
        })

        // Lógica del botón "Mi ubicación"
        $('#btn-mi-ubicacion').click(function () {
            var $btn = $(this);
            var originalContent = $btn.html();

            if (navigator.geolocation) {
                // Mostrar estado de carga
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Localizando...');

                navigator.geolocation.getCurrentPosition(function (position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;

                    // Actualizar mapa y marcador
                    map.setView([lat, lng], 16);
                    marker.setLatLng([lat, lng]);

                    // Actualizar inputs ocultos
                    $('#inputLatitud').val(lat);
                    $('#inputLongitud').val(lng);

                    // Restaurar botón
                    $btn.prop('disabled', false).html(originalContent);

                }, function (error) {
                    // Restaurar botón
                    $btn.prop('disabled', false).html(originalContent);

                    // Manejo de errores de geolocalización
                    var mensajeError = "No se pudo obtener la ubicación.";
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            mensajeError = "Permiso de ubicación denegado. Por favor, habilite el acceso a su ubicación.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            mensajeError = "La información de ubicación no está disponible.";
                            break;
                        case error.TIMEOUT:
                            mensajeError = "Se agotó el tiempo para obtener la ubicación.";
                            break;
                    }
                    swal({
                        title: "Atención",
                        text: mensajeError,
                        icon: "warning",
                        dangerMode: true,
                    });
                });
            } else {
                swal({
                    title: "Error",
                    text: "Su navegador no soporta geolocalización.",
                    icon: "error",
                    dangerMode: true,
                });
            }
        });
    }

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                // Asignamos el atributo src a la tag de imagen
                $('#imagenmuestra').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function buscar_estado(idventa) {
        console.log(idventa);
        if (sw_buscar) {
            if (ubi == 3) {
                tiempo_busqueda = tiempo[3];
            } else {
                tiempo_busqueda = tiempo[ubi];
                ubi += 1;
            }
            identificadorIntervaloDeTiempo = setInterval(mandarMensaje, tiempo_busqueda);
        } else {
            guardar_estado(id_venta_principal, estado, '');
            $("#imagen_de_aviso").attr('src', "./img/nopago.jpg");
            setTimeout(cerrar_modal, 10000);
            clearInterval(identificadorIntervaloDeTiempo);
        }
    }

    function mandarMensaje() {

        if (sw_buscar) {
            console.log("Ha pasado 20 segundo. - " + id_venta_principal);
            parametros = { 'id': id_venta_principal };
            $.ajax({
                type: "POST",
                url: "./checkout/php/busca_nroperacion.php",
                data: parametros,
                dataType: 'json',
                beforeSend: function (objeto) {
                    console.log("Mensaje: Cargando de vuelta...");
                },
                success: function (datos) {
                    var opera = datos.nroperacion;
                    if (datos.confirma && opera.length > 1) {
                        $("#imagen_de_aviso").attr('src', "./img/bien.gif");
                        // bloquear boton cerrar
                        $('#cerrar_modal_confirmacion_sup').attr('disabled', true);
                        $('#cerrar_modal_confirmacion_inf').attr('disabled', true);
                        sw_buscar = false;
                        $('#opera_venta').val(opera);
                        clearInterval(identificadorIntervaloDeTiempo);
                        estado = 'PAGADO';
                        $('#estado_venta').val(estado);
                        guardar_estado(id_venta_principal, estado, opera);

                        console.log('actualizacion de detalles');
                        $.ajax({
                            type: "POST",
                            url: "./checkout/php/actualizacion_productos.php",
                            data: parametros,
                            dataType: 'json',
                            beforeSend: function (objeto) {
                                console.log("Mensaje: Cargando de vuelta actualizacion...");
                            },
                            success: function (datos) {
                                if (datos.confirma) {
                                    console.log('productos actualizados');
                                    $('#mensaje_confirmacion').val('PAGO REALIZADO CON EXITO');
                                    // borrar carrito
                                    borrarCarrito();
                                } else {
                                    console.log('error al actualizar los productos');
                                }
                            }
                        });
                        setTimeout(cerrar_modal, 10000);
                        setTimeout(redireccionar_compras, 12000);
                    } else {
                        console.log('seguimos');
                    }
                }
            });
        } else {
            sw_buscar = false;
            estado = '';
            clearInterval(identificadorIntervaloDeTiempo);
            guardar_estado(id_venta_principal, estado, '');
        }
    }

    function borrarCarrito() {
        console.log("borrarCarrito");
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
            localStorage.setItem(nombrecarrito, "[]");
        }
    }

    function redireccionar_compras() {
        window.location.href = "./user/comprasRealizadas.php";
    }

    function listarCarrito(listacarrito) {
        console.log("listarCarrito checkout", listacarrito);
        // idCategoria
        mainService.listarCarrito(listacarrito)
            .then(data => {
                // console.log(data);
                var jsonData = JSON.parse(data);
                if (jsonData.success) {
                    var ul = document.getElementById('listacheckout');
                    // lista.innerHTML = "";
                    productos_comprados = [];
                    for (let i = 0; i < jsonData.data.length; i++) {
                        const iterator = carrito.keys();
                        // console.log(iterator);
                        const element = jsonData.data[i];
                        var idproducto = element.idProducto;
                        var nombre = element.nombreComercial;

                        // if(element.precioU1 < 1 && element.tipoVenta == "JERARQUIAS"){                     
                        //     var costo = Math.round((parseFloat(element.pre_cajape01))*100)/100;
                        // } else{
                        //     var costo = Math.round((parseFloat(element.precioU1))*100)/100;
                        // }             
                        costo = Math.round((parseFloat(element.precioFinal)) * 100) / 100;

                        // console.log("sa: "+idproducto);
                        var li = document.createElement('li');
                        li.textContent = nombre;

                        for (const key of iterator) {
                            // console.log('cada caso: ',key,carrito.get(key));
                            if (parseInt(key) == parseInt(idproducto)) {
                                cantidad = parseInt(carrito.get(key));
                            }
                        }

                        var span = document.createElement('span');
                        span.textContent = cantidad + ' X ' + costo;
                        li.appendChild(span);
                        ul.appendChild(li);
                        ul.style.fontSize = "8px";

                        produc = new datos_productos(idproducto, costo, cantidad, nombre);
                        // console.log(produc);
                        productos_comprados.push(produc);
                    }
                    // console.log(productos_comprados);
                    monto_total = 0;
                    for (let index = 0; index < productos_comprados.length; index++) {
                        const element = productos_comprados[index];
                        monto_total += Math.round((parseFloat(element.canti * element.preci)) * 100) / 100;
                    }
                    monto_total = Math.round((parseFloat(monto_total)) * 100) / 100;
                    $('#totalcompra').val(monto_total);
                    // console.log(monto_total);
                    $('.checkout__order__subtotal').html('Subtotal <span>Bs. ' + monto_total.toFixed(2) + '</span>');
                    $('.checkout__order__total').html('Total <span>Bs. ' + monto_total + ' </span>');

                    calcularEnvio();
                }
                else {
                    console.log("No existen datos");
                }
            })
            .catch(err => {
                console.log(err);
            });
    }

    function cerrar_modal() {
        $('#ok_pagar').show();
        $('#ok_pagando').hide();
        $('#modalConfirmacionQr').modal('hide');
        $('#modalConfirmacionQr').modal('toggle');
        $('#cerrar_modal_confirmacion_sup').attr('disabled', false);
        $('#cerrar_modal_confirmacion_inf').attr('disabled', false);
        clearInterval(identificadorIntervaloDeTiempo);
        clearTimeout();
        redireccionar_compras();
    }

    function guardar_estado(id, estado, orden) {
        var parametros = { 'id': id, 'estado': estado, 'orden': orden };
        $.ajax({
            type: "POST",
            url: "./checkout/php/cambiar_estado.php",
            data: parametros,
            dataType: 'json',
            beforeSend: function (objeto) {
                console.log("Mensaje: Cargando de vuelta...");
            },
            success: function (datos) {
                if (datos.confirma) {
                    $("#imagen_de_aviso").attr('src', "./img/bien.gif");
                    carrito = new Map([]);
                    nombrecarrito = "carrito" + localStorage.getItem('user_email');
                    localStorage.removeItem(nombrecarrito);
                } else {
                    $("#imagen_de_aviso").attr('src', "./img/nopago.jpg");
                }
            }
        });
    }

    function cargarCarritoStorage() {
        if (typeof (Storage) !== "undefined") {
            console.log("cargarCarritoStorage");
            if (localStorage.getItem('user_email') !== "" && localStorage.getItem('user_email') !== null) {

                nombrecarrito = "carrito" + localStorage.getItem('user_email');
                console.log(nombrecarrito);
                console.log(localStorage.getItem('user_email'));
            }
            // console.log(localStorage.carrito);
            if (localStorage.getItem(nombrecarrito) !== null && localStorage.getItem(nombrecarrito) !== "") {
                map = new Map(JSON.parse(localStorage.getItem(nombrecarrito)));
                var carritototal = document.getElementById('carritototal');
                carritototal.innerHTML = map.size;
                carrito = map;
                console.log(map);
                $('#numproductos').val(map.size);
                console.log(JSON.stringify(Array.from(carrito.entries())));
                listarCarrito(JSON.stringify(Array.from(carrito.entries())));
            } else {
                console.log("vacio storage");
            }
        } else {
            console.log("Erroe storage");
        }
    }

    function selectpagination() {

        document.querySelector('#idTotalpaginacion').addEventListener('click', event => {
            //handle click
            // console.log("click"+event.target);
            var nropaginas = event.target.innerHTML;


            var x = document.querySelectorAll('#idTotalpaginacion a');

            // console.log(x);
            console.log("nro de paginas" + nropaginas)
            if (!isNaN(nropaginas)) {
                for (i = 0; i < x.length; i++) {
                    x[i].setAttribute('class', 'hola');
                }
                var divnro = event.target.setAttribute('class', 'selectpagi');
                listarProductos(nropaginas);
            }



        });

        // document.querySelectorAll('#idTotalpaginacion').forEach(item => {
        //     item.addEventListener('click', event => {
        //       console.log(event.target);
        //     })
        //   })

    }

    function addCarrito() {

        document.querySelectorAll('#idlistaProductos').forEach(item => {
            item.addEventListener('click', event => {
                console.log(event.target.tagName);
                var tagName = event.target.tagName;
                var select = event.target;
                if (tagName == "A" || tagName == "I") {
                    console.log("carrito agregado");

                    var id = select.getAttribute('data-value');
                    var cantidad = 1;
                    // producto = new Item(id, 1);
                    // const resultado = carrito.find(proc => proc.id === '4931' );           
                    if (carrito.has(id)) {
                        cantidad = carrito.get(id) + 1;
                    }
                    carrito.set(id, cantidad);

                    console.log(carrito);

                    var carritototal = document.getElementById('carritototal');
                    carritototal.innerHTML = carrito.size;

                }
            })
        })

    }


    function listarMenu2() {
        console.log("Listado Categorias y marcas");
        mainService.listarCategorias().then((data) => {
            var jsonData = JSON.parse(data);
            console.log('JSONDATA4', jsonData)
            if (jsonData.success) {
                var ulf = document.getElementById("todoListo");
                // <ul class="dropdown-menu">
                var ulprim = document.createElement("ul");
                ulprim.setAttribute("class", "dropdown-menu show");
                ulprim.setAttribute("aria-labellebdy", "navbarDropdownMenuLink")
                ulprim.setAttribute("style", "width: auto; ");

                var span = document.createElement("span");
                span.setAttribute("class", "caret");

                // butt.insertBefore(span,butt.firstChild);
                // ul.appendChild(butt);

                for (let i = 0; i < jsonData.data.length; i++) {
                    const element = jsonData.data[i];
                    var liprim = document.createElement("li");
                    if (element.marca.length != 0) {
                        //   console.log("aqui hay una marca");
                        //   console.log("element", element);
                        liprim.setAttribute("class", "dropdown-submenu")
                        // <a class="test" tabindex="-1" href="#">New dropdown <span class="caret"></span></a>

                        // var div = document.createElement("div");
                        // div.setAttribute("class", "dropdown-submenu");
                        var a = document.createElement("a");
                        a.setAttribute("id", "dropdownMenu" + element.idGrupo);
                        a.setAttribute("class", "dropdown-item dropdown-toggle");
                        a.href = "#";
                        var span = document.createElement("span");
                        span.setAttribute("class", "caret");


                        a.textContent = element.grupo;
                        a.setAttribute("data-toggle", "dropdown");

                        var ul2 = document.createElement("ul");
                        ul2.setAttribute("class", "dropdown-menu");
                        ul2.setAttribute("style", "overflow:auto; max-height:465px");

                        for (let j = 0; j < jsonData.data[i].marca.length; j++) {
                            const element2 = jsonData.data[i].marca[j];
                            // console.log("textContent", element2);
                            // <li><a tabindex="-1" href="#">2nd level dropdown</a></li>
                            var li2 = document.createElement("li");
                            var a2 = document.createElement("a");
                            // a2.setAttribute("tabindex", "-1");
                            a2.href = "#";
                            a2.setAttribute("class", "dropdown-item");
                            a2.textContent = element2.familia;
                            a2.setAttribute("id", element.idGrupo + ":" + element2.idFamilia);

                            li2.insertBefore(a2, li2.firstChild);
                            ul2.insertBefore(li2, ul2.firstChild);
                            // div2.insertBefore(a2, div2.firstChild);
                        }

                        // div.insertBefore(div2, div.firstChild);
                        liprim.insertBefore(ul2, liprim.firstChild);
                        liprim.insertBefore(a, liprim.firstChild);

                        // div.insertBefore(a, div.firstChild);
                        // ul.appendChild(div);

                    } else {
                        //   console.log("aqui no hay no marca");
                        //   console.log("element2", element);
                        // <li><a tabindex="-1" href="#">CSS</a></li>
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
                        // a.setAttribute("data-toggle", "dropdown");
                        // a.setAttribute("tabindex","-1");
                        a.insertBefore(icon, a.firstChild);
                        // a.appendChild(icon);
                        // element.grupo;
                        // ul.appendChild(a);
                        liprim.insertBefore(a, liprim.firstChild);
                    }
                    ulprim.appendChild(liprim);

                }

                ulf.insertBefore(ulprim, ulf.firstChild);
            }
            else {
                console.log("No existen datos");
            }
        }).catch((err) => {
            console.log(err);
        });

    }


    function listarCategorias() {

        console.log("listar categorias");

        mainService.listarCategorias()
            .then(data => {
                // console.log(data);
                var jsonData = JSON.parse(data);
                if (jsonData.success) {
                    var ul = document.getElementById('idCategorias');

                    for (let i = 0; i < jsonData.data.length; i++) {
                        // <a class="dropdown-item" href="#"><i class="fa fa-user" ></i>Action</a>
                        const element = jsonData.data[i];

                        var a = document.createElement('a');
                        a.setAttribute('class', 'dropdown-item');
                        a.setAttribute('data-value', '' + element.grupo);
                        var icon = document.createElement('icon');
                        icon.setAttribute('class', 'fa fa-user');
                        icon.style.paddingRight = "20px";
                        icon.style.paddingLeft = "10px";

                        a.id = element.idGrupo;
                        a.href = "#";
                        a.textContent = element.grupo;
                        a.insertBefore(icon, a.firstChild);
                        // a.appendChild(icon);

                        element.grupo
                        ul.appendChild(a);
                    }
                }
                else {
                    console.log("No existen datos");
                }

            })
            .catch(err => {
                console.log(err);
            });
    }


    function selectcategoria() {
        document
            .querySelector("#todoListo")
            .addEventListener("click", (event) => {
                var idahora = event.target.id.toString();
                var h = idahora.substring(0, 1);
                if (h != "d") {
                    // console.log(event.target.id);

                    var form = document.createElement("form");
                    form.setAttribute("action", "shop-grid.php");
                    form.setAttribute("method", "post");

                    var ids = idahora.split(':');
                    if (ids.length === 2) {
                        var idmarca = document.createElement("input");
                        idmarca.value = ids[1];
                        idmarca.setAttribute("name", "idmarca");
                        form.appendChild(idmarca);
                    }
                    var categoria = document.createElement("input");
                    categoria.value = ids[0];
                    categoria.setAttribute("name", "categoria");

                    // form.setAttribute('target','_blank');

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
                }

                // handle click
                // event.target.id;
                // 
            });
    }
    // -- Lógica de Pago Refactorizada --

    function validarUsuario(idcliente) {
        console.log('id cliente existente: ', idcliente);
        return !(idcliente == 0 || idcliente == null || idcliente == '');
    }

    function redirigirLogin(idcliente) {
        console.log('OK, redirigiendo al login');
        var form = document.createElement("form");
        form.setAttribute("method", "post")
        form.setAttribute("action", "user/login/index.php")
        form.innerHTML = `
              <input type="hidden" name="idcliente" value="${idcliente}">`;
        document.body.appendChild(form);
        form.submit();
        form.remove();
    }

    function realizarPago(e, idcliente) {
        $('#ok_pagar').hide();
        $('#ok_pagando').show();
        var nombre_cliente = $('#user_cliente').val();

        mainService.pagar(e).then(data => {
            console.log(data);
            var jsonData = JSON.parse(data);
            if (jsonData.success) {
                procesarVentaCreada(jsonData, nombre_cliente, idcliente);
            } else {
                console.log('Error al crear venta');
            }
        })
            .catch(err => {
                console.log("Error en el pago: ", err);
            });
    }

    function procesarVentaCreada(jsonData, nombre_cliente, idcliente) {
        console.log("guardado");
        var idventa = jsonData.idventa;
        var tipo = jsonData.tipo;
        var uuid = jsonData.uuid;

        $('#id_venta').val(idventa);

        // Mostrar Modal según tipo de pago
        configurarModalPago(tipo);

        var monto = Math.round((parseFloat($('#totalcompra').val())) * 100) / 100;
        $('#mensaje_monto').val('Esperando el pago de: ' + monto + ' Bs.');
        id_venta_principal = idventa;

        if (productos_comprados.length === 0) {
            swal({
                title: "Error",
                text: "No hay productos en la lista para procesar. Por favor recargue la página.",
                icon: "error",
                dangerMode: true,
            });
            return;
        }

        console.log('Listar productos:: ', productos_comprados);
        var stringproductos = JSON.stringify(productos_comprados);
        var parametros = { 'id': id_venta_principal, 'datos': stringproductos, 'cliente': nombre_cliente, 'idcliente': idcliente, 'tipo': tipo };
        console.log('parametros', parametros);
        console.log('monto', monto, "uuid", uuid)

        // Generar QR si aplica
        if (monto) {
            generarQRBanco(monto, uuid, idventa);
        } else {
            console.log("no tienes monto");
        }

        // Guardar detalles
        guardarDetallesVenta(parametros, tipo, idventa);

        // Iniciar monitoreo
        buscar_estado(idventa);
    }

    function configurarModalPago(tipo) {
        if (tipo == 'QR') {
            $('#modalConfirmacionQr').modal('show');
            $('#modalConfirmacionQr').modal('toggle');
            $('#mensaje_pago').val('Escanea el c\u00F3digo QR con la aplicaci\u00F3n de tu banco para realizar el pago');
        } else if (tipo == 'TB') {
            $('#modalConfirmacionQr').modal('show');
            $('#modalConfirmacionQr').modal('toggle');
            $('#mensaje_pago').val('Realizar la transferencia a esta cuenta:');
            var numerocuenta = $('#numerocuenta').val();
            var dueno = $('#dueno').val();
            var cedula = $('#cedula').val();
            var banco = $('#banco').val();
            $('#tipo_pago_indicado').html('<div style="padding-top: 30%;"><output style="font-size:200%; font-weight: bold; color: #000000;">' + banco + '</output><br><output style="font-size:200%; font-weight: bold; color: #000000;">Nombre: ' + dueno + '</output><br><output style="font-size:200%; font-weight: bold; color: #000000;">CI: ' + cedula + '</output><br><output style="font-size:300%; font-weight: bold; color: #000000;">' + numerocuenta + '</output></div>');
        }
    }

    function generarQRBanco(monto, uuid, idventa) {
        console.log("monto", monto, "uuid", uuid);
        var parametros2 = { monto: monto, uuid: uuid };
        $.ajax({
            type: "POST",
            url: "./qr_banco/main.php",
            data: parametros2,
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
                    url: "user/php/guardarIdQr.php",
                    data: { idVenta: idventa, idQr: idQr },
                    success: function (datos) {
                        console.log("respuesta", datos);
                    }
                });
                $("#bcpImageQrCheckOut").attr("src", myImage);
            },
        });
    }

    function guardarDetallesVenta(parametros, tipo, idventa) {
        $.ajax({
            type: "POST",
            url: "./checkout/php/guardar_detalle.php",
            data: parametros,
            dataType: 'json',
            beforeSend: function (objeto) {
                console.log("Mensaje: Cargando de vuelta...");
            },
            success: function (datos) {
                if (datos.confirma) {
                    console.log('detalle guardado');
                    if (tipo == 'CE') {
                        swal({
                            title: "Listo",
                            text: datos.result + '\n' + datos.avisos,
                            icon: "success",
                            dangerMode: true,
                        })
                        clearInterval(identificadorIntervaloDeTiempo);
                        setTimeout(redireccionar, 2000);
                    }
                } else {
                    console.log('MENSAJE Server', datos.result, datos.avisos);
                    rollbackVenta(parametros, datos);
                }
            }
        });
    }

    function rollbackVenta(parametros, datosError) {
        $.ajax({
            type: "POST",
            url: "./checkout/php/borrar_compra.php",
            data: parametros,
            dataType: 'json',
            beforeSend: function (objeto) {
                console.log("Mensaje: Cargando de vuelta...");
            },
            success: function (anulado) {
                if (anulado.confirma) {
                    console.log('Compra borrada');
                } else {
                    console.log('error al guardar detalle');
                }
            }
        });

        swal({
            title: "Aviso",
            text: datosError.result + '\n' + datosError.avisos,
            icon: "warning",
            dangerMode: true,
        }).then((willDelete) => {
            $('#ok_pagar').show();
            $('#ok_pagando').hide();
            var estado = $('#estado_venta').val();
            var id = parseInt($('#id_venta').val());
            var opera = $('#opera_venta').val();
            console.log('caso: ', estado, id);
            guardar_estado(id, estado, opera);
            clearInterval(identificadorIntervaloDeTiempo);
            cerrar_modal();
        });
    }

});

$('.dropdown-menu a.dropdown-toggle').on('click', function (e) {
    if (!$(this).next().hasClass('show')) {
        $(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
    }
    var $subMenu = $(this).next(".dropdown-menu");
    $subMenu.toggleClass('show');


    $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function (e) {
        $('.dropdown-submenu .show').removeClass("show");
    });


    return false;
});


function recuperar_datos() {
    console.log('recuperar datos del usuario-cliente');
    id_cliente = 0;
    nombre_cliente = '';
    paterno_cliente = '';
    materno_cliente = '';
    cedula_cliente = '';
    celular_cliente = '';
    nits_cliente = '';
    email_cliente = '';
    razon_cliente = '';
    domicilio_cliente = '';
    latitud_cliente = latitud;
    longitud_cliente = longitud;

    try {
        if (localStorage.getItem) {
            id_cliente = localStorage.getItem('user_id_cliente');
            if (id_cliente == "null" || id_cliente == null) {
                id_cliente = 0;
            }
            nombre_cliente = localStorage.getItem('user_cliente');
            if (nombre_cliente == "null" || nombre_cliente == null) {
                nombre_cliente = '';
            }
            paterno_cliente = localStorage.getItem('user_paterno');
            if (paterno_cliente == "null" || paterno_cliente == null) {
                paterno_cliente = '';
            }
            materno_cliente = localStorage.getItem('user_materno');
            if (materno_cliente == "null" || materno_cliente == null) {
                materno_cliente = '';
            }
            cedula_cliente = localStorage.getItem('user_cedula');
            if (cedula_cliente == "null" || cedula_cliente == null) {
                cedula_cliente = '';
            }
            celular_cliente = localStorage.getItem('user_celular');
            if (celular_cliente == "null" || celular_cliente == null) {
                celular_cliente = '';
            }
            nits_cliente = localStorage.getItem('user_nits');
            if (nits_cliente == "null" || nits_cliente == null) {
                nits_cliente = '';
            }
            email_cliente = localStorage.getItem('user_email');
            if (email_cliente == "null" || email_cliente == null) {
                email_cliente = '';
            }
            razon_cliente = localStorage.getItem('user_razon');
            if (razon_cliente == "null" || razon_cliente == null) {
                razon_cliente = '';
            }
            domicilio_cliente = localStorage.getItem('user_domicilio');
            if (domicilio_cliente == "null" || domicilio_cliente == null) {
                domicilio_cliente = '';
            }
            latitud_cliente = localStorage.getItem('user_latitud');
            if (latitud_cliente == "null" || latitud_cliente == null || latitud_cliente == "") {
                latitud_cliente = latitud;
            }
            longitud_cliente = localStorage.getItem('user_longitud');
            if (longitud_cliente == "null" || longitud_cliente == null || longitud_cliente == "") {
                longitud_cliente = longitud;
            }
            pago_cliente = localStorage.getItem('user_pago');
            if (pago_cliente == "null" || pago_cliente == null || pago_cliente == "") {
                pago_cliente = 'NO';
            }
        }
    } catch (e) {
        storage = {};
    }

    if (nits_cliente != '') {
        nitci = nits_cliente;
    } else {
        nitci = cedula_cliente;
    }
    console.log(id_cliente);
    if (parseInt(id_cliente) == 0) {
        swal("Tienes que iniciar sesión", {
            icon: "warning",
        });
    } else {
        $('#idusuario').val(id_cliente);
        $('#user_cliente').val(nombre_cliente);
        $('#nombreChekout').val(nombre_cliente);
        $('#apellidosPaternoChekout').val(paterno_cliente);
        $('#apellidosMaternoChekout').val(materno_cliente);
        $('#direccionChekout').val(domicilio_cliente);
        $('#inputLongitud').val(longitud_cliente);
        $('#inputLatitud').val(latitud_cliente);
        $('#razonChekout').val(razon_cliente);
        $('#nitciChekout').val(nitci);
        $('#celularChekout').val(celular_cliente);
        $('#emailChekout').val(email_cliente);
    }
    if (pago_cliente == 'SI') {
        $('#check_pago').show();
    } else {
        $('#check_pago').hide();
    }
}

$(document).on("change", "#apellidosPaternoChekout", function (e) {
    const appelido = e.target.value;
    const razonSocial = $("#razonChekout").val();
    if (razonSocial.length < 1) {
        $("#razonChekout").val(appelido);
    }
});