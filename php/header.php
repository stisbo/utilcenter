<?php
function compararPorCantidad($a, $b) {
  $countA = count($a);
  $countB = count($b);
  
  if ($countA === $countB) {
    return 0;
  }
  
  return ($countA < $countB) ? -1 : 1;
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
   
<nav class="navbar navbar-expand-lg navbar-dark navAswan justify-content-between">
  <div class="d-flex align-items-center" style="overflow: hidden;margin-left:2rem;">
      <a class="navbar-brand mr-0" href="./index.php"><img src="img/logob.png" alt="" width="110"></a> 
      '.$tiendaSeleccionadaHTML.' 
  </div>
  <label for="menu-btn" class="btn menu-btn" style="color:white;"><i class="fa fa-bars"></i></label>

  <div class="navbar-collapse collapse show" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto d-none"></ul>
            
    <form class="form-inline" id="formBuscador" onsubmit="return false;">
      <input class="form-control mr-sm-2 search-input" type="text" placeholder="Buscar..." name="buscador" id="search" value="'.$buscar.'">
      <div class="input-group-append">
          <button class="btn btn-secondary custom-btn">
              <i class="fa fa-search"></i>
          </button>
      </div>
    </form>
                     
    <div class="header__cart" style="width:100%;padding-bottom:0px;">
        <ul>
        <div class="header__cart__price"><a href="./user/login/index.php" type="button" class="btn btn-sm" id="inicio_sesion_texto"> Inicio de sesion</a></div>

        <li class="nav-item dropdown" id="boton_listado">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-user-circle" style="color:white"></i>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="./user/comprasRealizadas.php">Mis compras</a>
            
                <a class="dropdown-item" onclick="cerra_session()" style="cursor: pointer;">Cerrar sesión</a>
            </div>
        </li>
        <li>
            <a href="./user/login/index.php" type="button" class="btn btn-sm" id="inicio_sesion"><i class="fa fa-user-circle" style="color:white"></i></a>
            <a href="./shoping-cart.php"><i class="fa fa-shopping-cart" style="color:white"></i> <span id="carritototal">0</span></a>
        </li>
        </ul>
    </div>              
        
  </div>
</nav>

<nav id="nav_users">
    <div class="wrapper">
      <input type="radio" name="slider" id="menu-btn">
      <input type="radio" name="slider" id="close-btn">
      <ul class="nav-links">
        <label for="close-btn" class="btn close-btn"><i class="fa fa-times"></i></label>
        <li>
          <a href="#" class="desktop-item">Arte y diseño <i class="fa fa-chevron-down"></i></a>
          <input name="arbol_menu" type="checkbox" id="dm_arte">
          <label for="dm_arte" class="mobile-item">Arte y diseño</label>
          <div class="mega-box">
            <div class="content">
              '.$menus[0].'
            </div>
          </div>
        </li>
        <li>
          <a href="#" class="desktop-item">Bazar <i class="fa fa-chevron-down"></i></a>
          <input name="arbol_menu" type="checkbox" id="dm_bazar">
          <label for="dm_bazar" class="mobile-item">Bazar</label>
          <div class="mega-box">
            <div class="content">
              '.$menus[1].'
            </div>
          </div>
        </li>

        <li>
          <a href="#" class="desktop-item">Manualidades <i class="fa fa-chevron-down"></i></a>
          <input name="arbol_menu" type="checkbox" id="dm_manualidades">
          <label for="dm_manualidades" class="mobile-item">Manualidades</label>
          <div class="mega-box">
            <div class="content">
              '.$menus[2].'
            </div>
          </div>
        </li>

        <li>
          <a href="#" class="desktop-item">Papelería <i class="fa fa-chevron-down"></i></a>
          <input name="arbol_menu" type="checkbox" id="dm_papeleria">
          <label for="dm_papeleria" class="mobile-item">Papelería</label>
          <div class="mega-box">
            <div class="content">
              '.$menus[3].'
            </div>
          </div>
        </li>

        <li>
          <a href="#" class="desktop-item">Tecnología <i class="fa fa-chevron-down"></i></a>
          <input name="arbol_menu" type="checkbox" id="dm_tecnologia">
          <label for="dm_tecnologia" class="mobile-item">Tecnología</label>
          <div class="mega-box">
            <div class="content">
              '.$menus[4].'
            </div>
          </div>
        </li>

        <li>
          <a href="#" class="desktop-item">Útiles <i class="fa fa-chevron-down"></i></a>
          <input name="arbol_menu" type="checkbox" id="dm_utiles">
          <label for="dm_utiles" class="mobile-item">Útiles</label>
          <div class="mega-box">
            <div class="content">
              '.$menus[5].'
            </div>
          </div>
        </li>

      </ul>
    </div>
  </nav>
</div>

';
?>

<!-- 
// <div class="dropdown-menu sobrepuesto" style="overflow:auto; width: auto; height: 465px;" aria-labelledby="navbarDropdown" id="unique">
        // </div> -->

</style>