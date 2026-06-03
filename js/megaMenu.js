// Manejar clicks en los títulos de categorías (headers amarillos)
$('.link-lg').click((e)=>{
  e.preventDefault();
  window.location.href = `shop-grid.php?lna=${e.target.dataset.linea}&gp=${e.target.dataset.grupo}`;
})

// Manejar clicks en los items de familia
$('.link-lgf').click((e)=>{
  e.preventDefault();
  console.log(e.target.dataset)
  window.location.href = `shop-grid.php?lna=${e.target.dataset.linea}&gp=${e.target.dataset.grupo}&fl=${e.target.dataset.familia}`;
})

// Manejar clicks en los items del menú desktop para mostrar/ocultar mega menú
document.addEventListener('DOMContentLoaded', function() {
  const desktopItems = document.querySelectorAll('.desktop-item');
  
  desktopItems.forEach((item) => {
    item.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      const parentLi = this.closest('li');
      const megaBox = parentLi.querySelector('.mega-box');
      
      // Verificar si este menú ya está abierto
      const isOpen = megaBox.classList.contains('active');
      
      // Cerrar todos los mega menús
      document.querySelectorAll('.mega-box').forEach(box => {
        box.classList.remove('active');
      });
      
      // Si no estaba abierto, abrirlo
      if (!isOpen) {
        megaBox.classList.add('active');
      }
    });
  });
  
  // Cerrar mega menú al hacer click fuera
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.nav-links li')) {
      document.querySelectorAll('.mega-box').forEach(box => {
        box.classList.remove('active');
      });
    }
  });
});

const checkboxes = document.querySelectorAll('input[type="checkbox"][name="arbol_menu"]');

// Agregar un evento de clic a cada checkbox (para móvil)
checkboxes.forEach((checkbox) => {
  checkbox.addEventListener('click', () => {
    // Desmarcar todos los checkboxes excepto el que se hizo clic
    checkboxes.forEach((otherCheckbox) => {
      if (otherCheckbox !== checkbox) {
        otherCheckbox.checked = false;
      }
    });
  });
});
function cerrarSesion() {
  $.ajax({
    url: './user/login/logout.php',
    type: 'POST',
    dataType: 'json',
    success: function(respuesta) {
      if (respuesta.status === 'ok') {
        window.location.href = "./index.php";
      }
    },
    error: function() {
      console.log('Error en la comunicación con el servidor');
    }
  });

}