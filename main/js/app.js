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
var sadsd = "";
var ant="";


// setInterval(displayHello, 1000);

// function displayHello() {
//     sadsd += "Hello";

//   console.log(sadsd);
//   if(sadsd=="Hello"){
//     sadsd ="hola";
//   }
// }

var mainService = new MainService($);
// listarMarcas();
var contador = 0;
var nombrecarrito = "carrito";

// CUANDO EL DOCUMENTO ESTE LISTO
$(document).ready(function () {
  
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

  // listarCategorias();
  // listarMenu2();
  // selectcategoria();

  cargarCarritoStorage();
  // buscardor();
   
  // function listarMenu2(){
  //   console.log("Listado Categorias y marcas");
  //   mainService.listarCategorias().then((data)=> {
  //     var jsonData = JSON.parse(data);
  //     console.log('JSONDATA', jsonData)
  //     if (jsonData.success){
  //       var ulf = document.getElementById("todoListo");
  //       // <ul class="dropdown-menu">
  //       var ulprim = document.createElement("ul");
  //       ulprim.setAttribute("class","dropdown-menu show");
  //       ulprim.setAttribute("aria-labellebdy","navbarDropdownMenuLink")
  //       ulprim.setAttribute("style","width: auto; ");

  //       var span = document.createElement("span");
  //       span.setAttribute("class","caret");

  //       // butt.insertBefore(span,butt.firstChild);
  //       // ul.appendChild(butt);

  //       for (let i = 0; i < jsonData.data.length; i++) {
  //         const element = jsonData.data[i];
  //         var liprim = document.createElement("li");
  //           if (element.marca.length != 0) {
  //              //   console.log("aqui hay una marca");
  //           //   console.log("element", element);
  //           liprim.setAttribute("class", "dropdown-submenu")
  //           // <a class="test" tabindex="-1" href="#">New dropdown <span class="caret"></span></a>

  //           // var div = document.createElement("div");
  //           // div.setAttribute("class", "dropdown-submenu");
  //           var a = document.createElement("a");
  //           a.setAttribute("id", "dropdownMenu" + element.idGrupo);
  //           a.setAttribute("class","dropdown-item dropdown-toggle");
  //           a.href = "#";
  //           var span = document.createElement("span");
  //           span.setAttribute("class","caret");

  
  //           a.textContent = element.grupo;
  //           a.setAttribute("data-toggle","dropdown" );

  //           var ul2 = document.createElement("ul");
  //           ul2.setAttribute("class","dropdown-menu");
  //           ul2.setAttribute("style","overflow:auto; max-height:465px");

  //           for (let j = 0; j < jsonData.data[i].marca.length; j++) {
  //             const element2 = jsonData.data[i].marca[j];
  //             // console.log("textContent", element2);
  //             // <li><a tabindex="-1" href="#">2nd level dropdown</a></li>
  //             var li2 = document.createElement("li");              
  //             var a2 = document.createElement("a");
  //             // a2.setAttribute("tabindex", "-1");
  //             a2.href = "#";
  //             a2.setAttribute("class", "dropdown-item");
  //             a2.textContent = element2.marca;
  //             a2.setAttribute("id",element.idGrupo+":"+element2.idMarca);

  //             li2.insertBefore(a2,li2.firstChild);
  //             ul2.insertBefore(li2,ul2.firstChild);
  //             // div2.insertBefore(a2, div2.firstChild);
  //           }

  //           // div.insertBefore(div2, div.firstChild);
  //           liprim.insertBefore(ul2,liprim.firstChild);
  //           liprim.insertBefore(a,liprim.firstChild);

  //           // div.insertBefore(a, div.firstChild);
  //           // ul.appendChild(div);

  //         } else {
  //         //   console.log("aqui no hay no marca");
  //         //   console.log("element2", element);
  //         // <li><a tabindex="-1" href="#">CSS</a></li>
  //           var a = document.createElement("a");
  //           a.setAttribute("class", "dropdown-item");
  //           a.setAttribute("data-value", "" + element.grupo);

  //           var icon = document.createElement("icon");
  //           icon.setAttribute("class", "fa fa-user");
  //           icon.style.paddingRight = "20px";
  //           icon.style.paddingLeft = "10px";

  //           a.id = element.idGrupo;
  //           a.href = "#";
  //           a.textContent = element.grupo;
  //           // a.setAttribute("data-toggle", "dropdown");
  //           // a.setAttribute("tabindex","-1");
  //           a.insertBefore(icon, a.firstChild);
  //           // a.appendChild(icon);
  //           // element.grupo;
  //           // ul.appendChild(a);
  //           liprim.insertBefore(a,liprim.firstChild);
  //         }
  //         ulprim.appendChild(liprim);

  //       }
      
  //       ulf.insertBefore(ulprim,ulf.firstChild);
  //     }
  //     else {
  //       console.log("No existen datos");
  //     }
  //   }).catch((err) => {
  //     console.log(err);});
      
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
            if (element.marca.length != 0) {
            //   console.log("aqui hay una marca");
            //   console.log("element", element);
              var div = document.createElement("div");
              div.setAttribute("class", "dropdown-submenu");
              var a = document.createElement("a");
              a.setAttribute("id", "dropdownMenu" + element.idGrupo);
              a.href = "#";
              a.setAttribute("role", "button");
              a.setAttribute("data-toggle", "dropdown");
              a.setAttribute("aria-haspopup", "true");
              a.setAttribute("aria-expanded", "false");
              a.setAttribute("class", "dropdown-item dropdown-toggle");
              a.textContent = element.grupo;

              var div2 = document.createElement("div");
              div2.setAttribute(
                "aria-labelledby",
                "dropdownMenu" + element.idGrupo
              );
              div2.setAttribute("class", "dropdown-menu border-0 shadow");

              for (let j = 0; j < jsonData.data[i].marca.length; j++) {
                const element2 = jsonData.data[i].marca[j];
                // console.log("textContent", element2);

                var a2 = document.createElement("a");
                a2.setAttribute("tabindex", "-1");
                a2.href = "#";
                a2.setAttribute("class", "dropdown-item");
                a2.textContent = element2.marca;

                div2.insertBefore(a2, div2.firstChild);
              }

              div.insertBefore(div2, div.firstChild);

              div.insertBefore(a, div.firstChild);

              ul.appendChild(div);
            } else {
            //   console.log("aqui no hay no marca");
            //   console.log("element2", element);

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
              a.setAttribute("data-toggle", "dropdown");
              a.insertBefore(icon, a.firstChild);
              // a.appendChild(icon);

              element.grupo;
              ul.appendChild(a);
            }
          }
        } else {
          console.log("No existen datos");
        }
      })
      .catch((err) => {
        console.log(err);
      });

    // ------------------------------------------------------- //
    // Multi Level dropdowns
    // ------------------------------------------------------ //
    $("div.dropdown-menu [data-toggle='dropdown']").on(
      "click",
      function (event) {
        event.preventDefault();
        event.stopPropagation();

        $(this).siblings().toggleClass("show");

        if (!$(this).next().hasClass("show")) {
          $(this)
            .parents(".dropdown-menu")
            .first()
            .find(".show")
            .removeClass("show");
        }
        $(this)
          .parents("li.nav-item.dropdown.show")
          .on("hidden.bs.dropdown", function (e) {
            $(".dropdown-submenu .show").removeClass("show");
          });
      }
    );
  }


  // function selectcategoria() {
  //   document
  //     .querySelector("#todoListo")
  //     .addEventListener("click", (event) => {
  //       var idahora=event.target.id.toString();
  //       console.log("ID AHORA --- ", idahora)
  //       var h=idahora.substring(0,1);
  //       if (h!="d"){
  //           // console.log(event.target.id);

  //           var form = document.createElement("form");
  //           form.setAttribute("action", "shop-grid.php");
  //           form.setAttribute("method", "post");

  //           var ids=idahora.split(':');
  //           if(ids.length===2){
  //               var idmarca = document.createElement("input");
  //               idmarca.value = ids[1];
  //               idmarca.setAttribute("name","idmarca");
  //               form.appendChild(idmarca);
  //           }
  //           var categoria = document.createElement("input");
  //           categoria.value = ids[0];
  //           categoria.setAttribute("name", "categoria");

  //           // form.setAttribute('target','_blank');

  //           var active = document.createElement("input");
  //           active.value = "shop";
  //           active.setAttribute("name", "active");

  //           var categorianombre = document.createElement("input");
  //           categorianombre.value = event.target.getAttribute("data-value");
  //           categorianombre.setAttribute("name", "categorianombre");

  //           form.appendChild(categoria);
  //           form.appendChild(active);
  //           form.appendChild(categorianombre);

  //           document.body.appendChild(form);
  //           form.submit();
  //           form.remove();
  //       }
        
  //       // handle click
  //       // event.target.id;
  //       // 
  //     });
  // }
  function listarCategoriasDivision(slug) {
    var formModal = document.getElementById("modalAddCategoria");
    equipoJugadoresService
      .listarCategoria(slug)
      .then((data) => {
        console.log("data >>> ", data);
        var contenedorTabla = formModal.querySelector("#categorias-agregadas");
        var jsonData = JSON.parse(data);
        if (jsonData.success) {
          contenedorTabla.innerHTML = `
              <table class="table table-striped table-hover">
                  <thead>
                  <tr>
                      <th>No.</th>
                      <th>Categoria</th>
                      <th>Acciones</th>
                  </tr>
                  </thead>
                  <tbody></tbody>
              </table>
              `;

          var bodytable = contenedorTabla.querySelector("tbody");
          console.log(jsonData);
          for (let i = 0; i < jsonData.data.length; i++) {
            const element = jsonData.data[i];
            var trow = document.createElement("tr");
            var tcolNo = document.createElement("td");
            tcolNo.textContent = i + 1;
            var tcolName = document.createElement("td");
            tcolName.textContent = element.categoria;
            var tcolAction = document.createElement("td");

            var buttonEditarCategoria = document.createElement("button");
            buttonEditarCategoria.setAttribute("class", "btn btn-info");
            buttonEditarCategoria.setAttribute("type", "button");
            buttonEditarCategoria.setAttribute("data-toggle", "modal");
            buttonEditarCategoria.setAttribute(
              "data-target",
              "#modalEditarCategoria"
            );
            buttonEditarCategoria.innerHTML = `<i class='glyphicon glyphicon-edit'></i>`;
            buttonEditarCategoria.addEventListener("click", function (e) {
              console.log(element);

              mdEditarCategoria(e, element.idCategoria, element.categoria);
            });

            var buttonDeleteCategoria = document.createElement("button");
            buttonDeleteCategoria.setAttribute("class", "btn btn-danger");
            buttonDeleteCategoria.setAttribute("type", "button");
            buttonDeleteCategoria.setAttribute("data-toggle", "modal");
            buttonDeleteCategoria.setAttribute(
              "data-target",
              "#modalDeleteCategoria"
            );
            buttonDeleteCategoria.innerHTML = `<i class='glyphicon glyphicon-trash'></i>`;
            buttonDeleteCategoria.addEventListener("click", function (e) {
              mdEliminarEquipo(e, element.idCategoria);
            });
            tcolAction.appendChild(buttonEditarCategoria);
            tcolAction.appendChild(buttonDeleteCategoria);
            trow.appendChild(tcolNo);
            trow.appendChild(tcolName);
            trow.appendChild(tcolAction);
            bodytable.appendChild(trow);
          }
        } else {
          contenedorTabla.innerHTML = "No Existen datos.";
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
});

$('.dropdown-menu a.dropdown-toggle').on('click', function(e) {
  if (!$(this).next().hasClass('show')) {
    $(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
  }
  var $subMenu = $(this).next(".dropdown-menu");
  $subMenu.toggleClass('show');


  $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
    $('.dropdown-submenu .show').removeClass("show");
  });


  return false;
});

// $(function () {
//   // ------------------------------------------------------- //
//   // Multi Level dropdowns
//   // ------------------------------------------------------ //
//   $("div.dropdown-menu [data-toggle='dropdown']").on("click", function (event) {
//     event.preventDefault();
//     event.stopPropagation();

//     $(this).siblings().toggleClass("show");

//     if (!$(this).next().hasClass("show")) {
//       $(this)
//         .parents(".dropdown-menu")
//         .first()
//         .find(".show")
//         .removeClass("show");
//     }
//     $(this)
//       .parents("li.nav-item.dropdown.show")
//       .on("hidden.bs.dropdown", function (e) {
//         $(".dropdown-submenu .show").removeClass("show");
//       });
//   });
// });