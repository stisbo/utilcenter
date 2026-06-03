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
    this.listarProductos = function (categoria,buscar,preciomin,preciomax,checkbox,orden,pag,idMarca,idMarcaFiltro) {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/listarProductos.php?categoria=${categoria}&buscar=${buscar}&preciomin=${preciomin}&preciomax=${preciomax}&checkbox=${checkbox}&orden=${orden}&pag=${pag}&idMarca=${idMarca}&idMarcaFiltro=${idMarcaFiltro}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.listarProdGrupo = function (id){
        return new Promise(function (resolve, reject) {
            $.get(`main/php/listarProdGrupo.php?grupo=${id}`, function (data, status) {         
                if (data) {
                    // console.log('data', data)
                    // console.log('status', status)
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.listarMarcas = function (categoria,buscar,preciomin,preciomax) {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/listarMarcas.php?categoria=${categoria}&buscar=${buscar}&preciomin=${preciomin}&preciomax=${preciomax}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }
    this.listartotalpaginacionGrupo = function (idgrupo) {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/totalpaginacionGrupo.php?grupo=${idgrupo}`, function (data, status) {         
                if (data) {
                    return resolve(data);
                } else {
                    return reject(data);
                }
            });
        })
    }

    this.listartptalpaginacion = function (categoria,buscar,preciomin,preciomax,checkbox,idMarca) {

        return new Promise(function (resolve, reject) {
            $.get(`shop/php/totalpaginacion.php?categoria=${categoria}&buscar=${buscar}&preciomin=${preciomin}&preciomax=${preciomax}&checkbox=${checkbox}&idMarca=${idMarca}&idMarcaFiltro=${idMarcaFiltro}`, function (data, status) {         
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