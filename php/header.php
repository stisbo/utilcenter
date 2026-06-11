<?php
function compararPorCantidad($a, $b) {
  $countA = count($a);
  $countB = count($b);
  
  if ($countA === $countB) {
    return 0;
  }
  
  return ($countA < $countB) ? -1 : 1;
}

function obtenerHTMLSesion() {
  return '
  <a href="./user/login/index.php" class="btn btn-sm nav-login-text" id="inicio_sesion_texto">Inicio sesion</a>

  <div class="nav-item dropdown" id="boton_listado">
      <a class="nav-link dropdown-toggle nav-user-icon" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fa fa-user-circle" style="color:white"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
          <a class="dropdown-item" href="./user/comprasRealizadas.php">Mis compras</a>
          <a class="dropdown-item" onclick="cerra_session()" style="cursor: pointer;">Cerrar sesión</a>
      </div>
  </div>

  <a href="./user/login/index.php" class="btn btn-sm" id="inicio_sesion"><i class="fa fa-user-circle" style="color:white"></i></a>
  ';
}

$nuevoSQL = "SELECT DISTINCT tp.idLinea, tp.grupo as idGrupo, tg.grupo, tp.familia as idFamilia, tf.familia
FROM tblProductos as tp
INNER JOIN tblGrupo as tg
ON tp.grupo = tg.idGrupo
INNER JOIN tblFamilia as tf
ON tp.familia = tf.idFamilia
WHERE tp.idLinea in (1,2,3,5,8,10,11)
ORDER BY tp.idLinea;";
$stmt = $base_de_datos->query($nuevoSQL);

$lineasArr = array();
$familiaArr = array();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
  if(!isset($lineasArr[$row['idLinea']])){
    $lineasArr[$row['idLinea']] = [];
  }
  if(!isset($familiaArr[$row['idGrupo']])) {
    $familiaArr[$row['idGrupo']] = [];
  }
  $lineasArr[$row['idLinea']][$row['idGrupo']] = $row['grupo'];
  $familiaArr[$row['idGrupo']][$row['idFamilia']] = $row['familia'];  
}


$menus = array();
$arteDiseno = '';

$lineasIndices = [1,2,5,8,10,11];
// Solo mostramos 6 categorias 
foreach ($lineasIndices as $lin) {
  $cadLinea = '';
  $cantCategorias = 0;
  foreach ($lineasArr[$lin] as $keyg => $grupo) {
  
    if((count($familiaArr[$keyg]) >= 2 && $cantCategorias < 6) || $lin == 10){
      $cadLinea .= '
      <div class="row">
        <header class="link-lg" data-linea="'.$lin.'" data-grupo="'.$keyg.'" title="'.$grupo.'">'.$grupo.'</header>
        <ul class="mega-links">
      ';
      $famCad = '';
      foreach($familiaArr[$keyg] as $keyf => $familia){
        $famCad .= '<li><a href="javascript:void(0)" class="link-lgf" data-linea="'.$lin.'" data-grupo="'.$keyg.'" data-familia="'.$keyf.'">'.$familia.'</a></li>';
      }
      $cadLinea .= $famCad . '</ul>
      </div>';
      $cantCategorias++;
    }
  }
  $menus[] = $cadLinea;
}

$categoriasNombres = [
  1 => 'Arte y diseño',
  2 => 'Bazar',
  5 => 'Manualidades',
  8 => 'Papelería',
  10 => 'Tecnología',
  11 => 'Útiles'
];

$desktopMegaMenuHTML = '';
foreach ($lineasIndices as $lin) {
  $nombreCat = $categoriasNombres[$lin];
  
  $desktopMegaMenuHTML .= '
  <div class="desktop-col">
    <div class="category-header">'.$nombreCat.'</div>
    <div class="category-content-list">
  ';
  
  $cantCategorias = 0;
  foreach ($lineasArr[$lin] as $keyg => $grupo) {
    if((count($familiaArr[$keyg]) >= 2 && $cantCategorias < 6) || $lin == 10){
      $desktopMegaMenuHTML .= '
      <div class="group-segment">
        <span class="link-lg group-title-header" data-linea="'.$lin.'" data-grupo="'.$keyg.'" title="'.$grupo.'">'.$grupo.'</span>
        <ul class="mega-links-desktop">
      ';
      
      foreach($familiaArr[$keyg] as $keyf => $familia){
        $desktopMegaMenuHTML .= '<li><a href="javascript:void(0)" class="link-lgf" data-linea="'.$lin.'" data-grupo="'.$keyg.'" data-familia="'.$keyf.'">'.$familia.'</a></li>';
      }
      
      $desktopMegaMenuHTML .= '
        </ul>
      </div>';
      $cantCategorias++;
    }
  }
  
  $desktopMegaMenuHTML .= '
    </div>
  </div>';
}

$buscar = isset($buscar) ? $buscar:'';
$tiendaSeleccionadaHTML = '';
if (isset($_SESSION['tienda_seleccionada'])) {
    $tiendaSeleccionadaHTML = '
    <div class="d-flex flex-column ml-2 ml-md-3" style="color: white; line-height: 1.2; overflow: hidden; max-width: 50vw;">
        <span class="text-truncate" style="font-weight: bold; font-size: 0.9rem; display: block;">' . htmlspecialchars($_SESSION['tienda_seleccionada']['nombre']) . '</span>
        <span class="text-truncate" style="font-size: 0.75rem; opacity: 0.9; display: block;"><i class="fa fa-map-marker"></i> ' . htmlspecialchars($_SESSION['tienda_seleccionada']['direccion']) . '</span>
    </div>';
}
echo '
<div class="container-fluid containerAswan fixed-top" >

<!-- ====== NAVBAR SUPERIOR ====== -->
<nav class="navbar navbar-dark navAswan nav-aswan-layout">

  <!-- Logo -->
  <div class="d-flex align-items-center nav-logo-area">
      <a class="navbar-brand mr-0" href="./"><img src="img/logob.png" alt="Util Center" width="110"></a>
      '.$tiendaSeleccionadaHTML.'
  </div>

  <!-- Botón Categorías: desktop abre el panel grande, mobile abre panel lateral -->
  <button class="btn btn-categorias" id="toggle-mega-menu" type="button">
    <i class="fa fa-bars"></i>
    <span class="categorias-text">Categorias</span>
  </button>

  <!-- Barra de búsqueda -->
  <form class="form-inline nav-search-form" id="formBuscador" onsubmit="return false;">
    <input class="form-control search-input" type="text" placeholder="Buscar..." name="buscador" id="search" value="'.$buscar.'">
    <div class="input-group-append">
        <button class="btn btn-secondary custom-btn" type="button">
            <i class="fa fa-search"></i>
        </button>
    </div>
  </form>

  <!-- Zona derecha -->
  <div class="nav-right-area">
    <button class="btn btn-sm nav-search-toggle" id="toggle-search-mobile" type="button">
      <i class="fa fa-search" style="color:white"></i>
    </button>
    '.obtenerHTMLSesion().'

    <a href="./shoping-cart.php" class="nav-cart-link">
      <span class="mis-compras-text">Mis compras</span>
      <i class="fa fa-shopping-cart" style="color:white"></i>
      <span id="carritototal" class="cart-count">0</span>
    </a>
  </div>
</nav>

<!-- ====== PANEL MEGA MENÚ DESKTOP ====== -->
<!-- Se expande desde arriba al presionar el botón "Categorías" (solo visible en desktop) -->
<div id="desktop-mega-panel">
  <div class="dmp-inner">
    '.$desktopMegaMenuHTML.'
  </div>
</div>

<!-- ====== NAV MOBILE: Panel lateral deslizable (solo visible en mobile) ====== -->
<nav id="nav_users">
    <div class="wrapper">
      <input type="radio" name="slider" id="menu-btn">
      <input type="radio" name="slider" id="close-btn">
      <label for="close-btn" class="menu-overlay"></label>
      <ul class="nav-links">
        <label for="close-btn" class="btn close-btn"><i class="fa fa-times"></i></label>

        <li>
          <input name="arbol_menu" type="checkbox" id="dm_arte">
          <label for="dm_arte" class="mobile-item">Arte y diseño</label>
          <div class="mega-box">
            <div class="content">'.$menus[0].'</div>
          </div>
        </li>
        <li>
          <input name="arbol_menu" type="checkbox" id="dm_bazar">
          <label for="dm_bazar" class="mobile-item">Bazar</label>
          <div class="mega-box">
            <div class="content">'.$menus[1].'</div>
          </div>
        </li>
        <li>
          <input name="arbol_menu" type="checkbox" id="dm_manualidades">
          <label for="dm_manualidades" class="mobile-item">Manualidades</label>
          <div class="mega-box">
            <div class="content">'.$menus[2].'</div>
          </div>
        </li>
        <li>
          <input name="arbol_menu" type="checkbox" id="dm_papeleria">
          <label for="dm_papeleria" class="mobile-item">Papelería</label>
          <div class="mega-box">
            <div class="content">'.$menus[3].'</div>
          </div>
        </li>
        <li>
          <input name="arbol_menu" type="checkbox" id="dm_tecnologia">
          <label for="dm_tecnologia" class="mobile-item">Tecnología</label>
          <div class="mega-box">
            <div class="content">'.$menus[4].'</div>
          </div>
        </li>
        <li>
          <input name="arbol_menu" type="checkbox" id="dm_utiles">
          <label for="dm_utiles" class="mobile-item">Útiles</label>
          <div class="mega-box">
            <div class="content">'.$menus[5].'</div>
          </div>
        </li>

      </ul>
    </div>
  </nav>
</div>

';
?>

<!-- fin header.php -->
