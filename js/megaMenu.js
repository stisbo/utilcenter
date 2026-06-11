/**
 * megaMenu.js — Util Center
 *
 * Lógica para alternar la visibilidad del mega menú en Desktop y Mobile.
 */

document.addEventListener('DOMContentLoaded', function () {

  var toggleBtn    = document.getElementById('toggle-mega-menu');
  var desktopPanel = document.getElementById('desktop-mega-panel');
  var menuBtnRadio = document.getElementById('menu-btn'); // Radio button para mobile

  /* --- Clic en el botón "Categorías" --- */
  if (toggleBtn) {
    toggleBtn.addEventListener('click', function (e) {
      e.stopPropagation();

      if (window.innerWidth > 980) {
        // En desktop: Alternar la clase "activo" en el panel grande y en el botón
        if (desktopPanel) {
          desktopPanel.classList.toggle('activo');
        }
        toggleBtn.classList.toggle('activo');
      } else {
        // En mobile: Abrir el menú lateral marcando el radio button
        if (menuBtnRadio) {
          menuBtnRadio.checked = true;
        }
      }
    });
  }

  /* --- Cerrar el panel desktop al hacer clic fuera del mismo --- */
  document.addEventListener('click', function (e) {
    if (window.innerWidth <= 980) return;
    if (!desktopPanel) return;

    var clickAdentroPanel = desktopPanel.contains(e.target);
    var clickAdentroBoton = toggleBtn && toggleBtn.contains(e.target);

    if (!clickAdentroPanel && !clickAdentroBoton) {
      desktopPanel.classList.remove('activo');
      if (toggleBtn) toggleBtn.classList.remove('activo');
    }
  });

  /* --- Comportamiento Móvil: Asegurar que solo un acordeón de categoría esté expandido --- */
  var checkboxes = document.querySelectorAll('input[type="checkbox"][name="arbol_menu"]');
  checkboxes.forEach(function (cb) {
    cb.addEventListener('click', function () {
      if (window.innerWidth <= 980) {
        checkboxes.forEach(function (other) {
          if (other !== cb) {
            other.checked = false;
          }
        });
      }
    });
  });

  /* --- Navegación al hacer clic en los grupos --- */
  document.querySelectorAll('.link-lg').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var lna = el.dataset.linea;
      var gp  = el.dataset.grupo;
      window.location.href = 'shop-grid.php?lna=' + lna + '&gp=' + gp;
    });
  });

  /* --- Navegación al hacer clic en las familias --- */
  document.querySelectorAll('.link-lgf').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var lna = el.dataset.linea;
      var gp  = el.dataset.grupo;
      var fl  = el.dataset.familia;
      window.location.href = 'shop-grid.php?lna=' + lna + '&gp=' + gp + '&fl=' + fl;
    });
  });

  /* --- Alternar barra de búsqueda en Mobile --- */
  var toggleSearchBtn = document.getElementById('toggle-search-mobile');
  var searchForm = document.getElementById('formBuscador');

  if (toggleSearchBtn && searchForm) {
    toggleSearchBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      searchForm.classList.toggle('activo');
      if (searchForm.classList.contains('activo')) {
        var inputSearch = searchForm.querySelector('#search');
        if (inputSearch) inputSearch.focus();
      }
    });
  }

  /* --- Cerrar el buscador al hacer clic fuera del mismo --- */
  document.addEventListener('click', function (e) {
    if (window.innerWidth <= 980) {
      if (searchForm && searchForm.classList.contains('activo')) {
        var clickInsideSearch = searchForm.contains(e.target);
        var clickInsideToggle = toggleSearchBtn && toggleSearchBtn.contains(e.target);
        if (!clickInsideSearch && !clickInsideToggle) {
          searchForm.classList.remove('activo');
        }
      }
    }
  });

});

/* --- Función cerrar sesión --- */
function cerra_session() {
  $.ajax({
    url: './user/login/logout.php',
    type: 'POST',
    dataType: 'json',
    success: function (respuesta) {
      if (respuesta.status === 'ok') {
        window.location.href = './index.php';
      }
    },
    error: function () {
      console.log('Error al cerrar sesión');
    }
  });
}