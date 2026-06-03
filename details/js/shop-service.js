function MainService($) {

    this.listarCategorias = function () {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/listarCategorias.php`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    //Agregar division
    this.listarProducto = function (idProducto) {

        return new Promise(function (resolve, reject) {
            $.get(`details/php/listarProducto.php?idProducto=${idProducto}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.listarMarcas = function () {

        return new Promise(function (resolve, reject) {
            $.get(`main/php/listarMarcas.php`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.listartptalpaginacion = function (categoria) {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/totalpaginacion.php?categoria=${categoria}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.listartptalpaginacionB = function (buscador) {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/totalpaginacionB.php?buscador=${buscador}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.buscarconget = function (buscador,pag) {
        // console.log("buscador" +buscador+" nropaginas" +nropaginas);
        return new Promise(function (resolve, reject) {
            $.get(`shop/php/listarProductosBget.php?buscador=${buscador}&pag=${pag}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.buscar = function (event,pag) {
        return new Promise(function (resolve, reject) {
            var formulario = event.target;
            event.preventDefault();
            var formData = new FormData(formulario);
            formData.append('pag', pag);
            
            // var id = formulario.getAttribute('slug');
            $.ajax({
                url: `shop/php/listarProductosB.php`,
                type: "POST",
                data: formData,
                beforeSend: function (objeto) {
                    // $(".datos_ajax_delete").html("Mensaje: Cargando...");
                    console.log("Antes de elemento");
                },
                success: function (datos) {
                    return resolve(datos);
                },
                error: function (err) {
                    return reject(err);
                },
                cache: false,
                contentType: false,
                processData: false
            });
        })
    }

    

}