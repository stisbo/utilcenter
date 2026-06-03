<?php
if(isset($active)){
    switch ($active) {
        case "principal":
            $home = 'class="active"';
            $shoping = '';
            $perfil = '';
            $checkout = '';

            $home_mov = 'class="btn-site"';
            $shoping_mov = '';
            $perfil_mov = '';
            $checkout_mov = '';
            break;
        case "misCompras":
            $home = '';
            $shoping = 'class="active"';
            $perfil = '';
            $checkout = '';

            $home_mov = '';
            $shoping_mov = 'class="btn-site"';
            $perfil_mov = '';
            $checkout_mov = '';

            break;
        case "miperfil":
            $home = '';
            $shoping = '';
            $perfil = 'class="active"';
            $checkout = '';

            $home_mov = '';
            $shoping_mov = '';
            $perfil_mov = 'class="btn-site"';
            $checkout_mov = '';

            break;
        default:
            $home = '';
            $shoping = '';
            $perfil = '';
            $checkout = '';

            $home_mov = '';
            $shoping_mov = '';
            $perfil_mov = '';
            $checkout_mov = '';
            break;
    }
}
else{
    $home = '';
    $shoping = '';
    $perfil = '';
    $checkout = '';
}
echo '
<div class="container-fluid containerAswan fixed-top" >
   
<nav class="navbar navbar-expand-lg navbar-dark navAswan">
  <a href="../index.php"><img src="../img/logob.png" alt="" width="110" style="margin-left:2rem;"></a>
  <label for="menu-btn" class="btn menu-btn" style="color:white;"><i class="fa fa-bars"></i></label>

  <div class="navbar-collapse collapse show" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto d-none"></ul>             
    <div class="header__cart" style="width:100%;padding-bottom:0px;">
        <ul>
            <div class="header__cart__price"><a href="./login/index.php" type="button" class="btn btn-sm" id="inicio_sesion_texto"> Inicio de sesion</a></div>

            <li class="nav-item dropdown" id="boton_listado">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-user-circle" style="color:white"></i>
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <a class="dropdown-item" href="./comprasRealizadas.php">Mis compras</a>
                
                    <a class="dropdown-item" onclick="cerra_session()" style="cursor: pointer;">Cerrar sesión</a>
                </div>
            </li>
            <li>
                <a href="./user/login/index.php" type="button" class="btn btn-sm" id="inicio_sesion"><i class="fa fa-user-circle" style="color:white"></i></a>
                <a href="../shoping-cart.php"><i class="fa fa-shopping-cart" style="color:white"></i> <span id="carritototal">0</span></a>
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
          <a href="../index.php" class="desktop-item">Productos</a>
          <label class="mobile-item" onclick="redirect(\'../index\')">Productos</label>
        </li>
        <li>
          <a href="./comprasRealizadas.php" class="desktop-item">Mis compras</a>
          <label class="mobile-item" onclick="redirect(\'./comprasRealizadas\')">Mis Compras</label>
        </li>
        <li>
          <a href="./perfil.php" class="desktop-item">Mi perfil</a>
          <label class="mobile-item" onclick="redirect(\'./perfil\')">Mi Perfil</label>
        </li>
      </ul>
    </div>
  </nav>
</div>
';
?>