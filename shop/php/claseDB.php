<?php
namespace ShopDB;
class ShopDB{
  public static $MAXPRODS = 16;

  private static function getPriceId() {
    // if (session_status() == PHP_SESSION_NONE) {
    //   session_start();
    // }
    // $categoria = strtolower($_SESSION['clasificacionCliente'] ?? '');
    // $idPrecio = $_SESSION['idPrecio'] ?? '1';
    // return $categoria == "semimayorista" || $categoria == "detalle" ? '1' : $idPrecio;
    // return $categoria == "mayorista" ? $idPrecio : '1';
    return '1';
  }

  public static function getTienda(){
    if (session_status() == PHP_SESSION_NONE) {
      session_start();
    }
    if (isset($_SESSION['tienda_seleccionada'])) {
      $tienda = $_SESSION['tienda_seleccionada']['id'];
    } else {
      include('./conexion.php');
      $sqlB = "SELECT * FROM tblVariablesMaestro;";
      $stmt = sqlsrv_query($con, $sqlB);
      if($stmt){
        $tienda = sqlsrv_fetch_array($stmt)['idTiendaEcommerce'];
      } else {
        $tienda = 1;
      }
    }
    // echo '<div style="position: fixed; bottom: 0; right: 0; z-index: 1000; color: red; font-size: 25px;">TIENDA '.$tienda.'</div>';
    return $tienda;
  }

  /**
   * Devuelve los datos de la tienda y la cantidad de registros totales para la paginacion
   */
  public static function getData($idLinea, $idGrupo, $idFamilia = null, $filtros=array()){
    $res = array('cantidad'=>0, 'tienda'=>'', 'cantPaginas'=>1, 'maximo'=>0, 'minimo'=>0);
    $res['tienda'] = 'existenciaT'.self::getTienda();
    include('./conexion.php');
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'] .")": "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT count(*) as cantidad FROM tblProductos WHERE $res[tienda] > 0 AND idLinea = $idLinea AND grupo = $idGrupo ".$filtroMarca." ".$filtroMin." ".$filtroMax;
    $sql .= ($idFamilia != null) ? " AND familia = $idFamilia" : "";
    $stmt = sqlsrv_query($con, $sql);
    if($stmt){
      $cantidad = sqlsrv_fetch_array($stmt)['cantidad'];
      $res['cantidad'] = $cantidad;
      $res['cantPaginas'] = ceil($cantidad / self::$MAXPRODS);
    }
    return $res;
  }
  public static function getProdsLineaGrupo($idLinea, $idGrupo, $page, $tienda, $filtros=array()){
    include './conexion.php';
    $inicio = ($page - 1) * self::$MAXPRODS;
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroOrden = $filtros['orden'] != null ? $preciocol." ".$filtros['orden'] .",": "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";

    $sql = "SELECT * FROM tblProductos WHERE $tienda > 0 AND idLinea = $idLinea AND grupo = $idGrupo ".$filtroMarca." ".$filtroMin." ".$filtroMax." ORDER BY ".$filtroOrden." nombreComercial OFFSET $inicio ROWS FETCH NEXT ".self::$MAXPRODS." ROWS ONLY;";
    // echo '<div style="position: fixed; bottom: 0; right: 0; z-index: 1000; color: red; font-size: 25px;">'.$sql.'</div>';
    $stmt = sqlsrv_query($con, $sql);
    $res = ''; 
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $elemento = ''; // promocion o nuevo
        if($row['tipo'] == 2){
          $elemento = '<span class="etiqueta-oferta">Oferta</span>';
        }else if($row['tipo'] == 5){
          $elemento = '<span class="etiqueta-nuevo">Nuevo</span>';
        }

        $tipoVenta = trim($row['tipoVenta']);
        $precio_venta = 0;
        if ($row[$preciocol] < 1 && $tipoVenta == "JERARQUIAS") {
          $precio_venta = number_format(floatval($row['pre_cajape0'.$preciostr]),2);
        } else {
          $precio_venta = number_format(floatval($row[$preciocol]),2);
        }

        $stock_innerHTML = " Stock : 0 unidades.";
        $equivalencia = $row['equivalencia'] != null ? $row['equivalencia'] : "";
        $existencia = floatval($row[$tienda]);
        $piezasxCajaPeque = intval($row['piezasxCajaPeque']) > 0 ? intval($row['piezasxCajaPeque']) : 1;

        if ($existencia > 0) {
          if ($existencia > 50) {
            $stock_innerHTML = " Stock : más de 50 u.";
          } else {
            $stock_innerHTML = " Stock : ".intval($existencia)." unidades.";
          }
        }

        if (($existencia / $piezasxCajaPeque) >= 1) {
          if (($existencia / $piezasxCajaPeque) > 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : más de 50 u.";
          }
          if (($existencia / $piezasxCajaPeque) < 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : ".intval($existencia / $piezasxCajaPeque)." unidades.";
          }
        }

        $res .= 
        '<div class="col-lg-3 col-md-6 col-sm-6 productoitem">
            <div class="productoimagen">
                <a href="#">
                    <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_'.$row['idProducto'].'.jpg"
                        data-field="quant['.$row['idProducto'].']" data-value="'.$row['idProducto'].'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'">'.$elemento.'
                </a>
            </div>
            <div class="prod-name-wrap">
                <p class="descripcion nombre-producto"><b>'.htmlentities($row['nombreComercial']).'</b></p>
            </div>
            <p class="stock stock-main"> '.$stock_innerHTML.'</p>
            <div class="prod-equiv-wrap">
                <p class="stock equivalencia">Equivalencia: '.$equivalencia.'</p>
            </div>
            <p id="precio'.$row['idProducto'].'"> Bs. '.$precio_venta.'</p>
            <div class="container-fluid">
              <div class="row">
                <div class="cont-agregar-prod">
                  <div class="cont-btn-agregar-prod">
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="minus" data-field="quant['.$row['idProducto'].']">-</a>
                    <input type="number" name="quant['.$row['idProducto'].']"  value="1" title="Cantidad" min="1" max="100" class="input-agregar-prod input-text qty" >
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="plus" data-field="quant['.$row['idProducto'].']">+</a>
                  </div>
                  <button type="button" title="Agregar" class="btn-agregar-prod-carrito action tocart primary" data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">
                    Agregar
                    <i style="font-size:1.2rem" class="fa fa-shopping-cart ml-2" data-existencia="'.$row[$tienda].'.0"></i> 
                  </button>
                </div>
              </div>
            </div>
        </div>';
      }
    }
    return $res;
  }

  public static function getProdsLineaGrupoFamilia($idLinea, $idGrupo, $idFamilia, $page, $tienda, $filtros=array()){
    include './conexion.php';
    $inicio = ($page - 1) * self::$MAXPRODS;
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroOrden = $filtros['orden'] != null ? $preciocol." ".$filtros['orden'].",": "";
    $res = '';
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT * FROM tblProductos WHERE $tienda > 0 AND idLinea = $idLinea AND grupo = $idGrupo AND familia = $idFamilia ".$filtroMarca." ".$filtroMin." ".$filtroMax." ORDER BY ".$filtroOrden." nombreComercial OFFSET $inicio ROWS FETCH NEXT ".self::$MAXPRODS." ROWS ONLY;";
    // echo $sql;
    $stmt = sqlsrv_query($con, $sql);
    $res = ''; 
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $elemento = ''; // promocion o nuevo
        if($row['tipo'] == 2){
          $elemento = '<span class="etiqueta-oferta">Oferta</span>';
        }else if($row['tipo'] == 5){
          $elemento = '<span class="etiqueta-nuevo">Nuevo</span>';
        }

        $tipoVenta = trim($row['tipoVenta']);
        $precio_venta = 0;
        if ($row[$preciocol] < 1 && $tipoVenta == "JERARQUIAS") {
          $precio_venta = number_format(floatval($row['pre_cajape0'.$preciostr]),2);
        } else {
          $precio_venta = number_format(floatval($row[$preciocol]),2);
        }

        $stock_innerHTML = " Stock : 0 unidades.";
        $equivalencia = $row['equivalencia'] != null ? $row['equivalencia'] : "";
        $existencia = floatval($row[$tienda]);
        $piezasxCajaPeque = intval($row['piezasxCajaPeque']);

        if ($existencia > 0) {
          if ($existencia > 50) {
            $stock_innerHTML = " Stock : más de 50 u.";
          } else {
            $stock_innerHTML = " Stock : ".intval($existencia)." unidades.";
          }
        }
        
        if($piezasxCajaPeque > 0){
          if (($existencia / $piezasxCajaPeque) >= 1) {
            if (($existencia / $piezasxCajaPeque) > 50 && $tipoVenta == "JERARQUIAS") {
              $stock_innerHTML = " Stock : más de 50 u.";
            }
            if (($existencia / $piezasxCajaPeque) < 50 && $tipoVenta == "JERARQUIAS") {
              $stock_innerHTML = " Stock : ".intval($existencia / $piezasxCajaPeque)." unidades.";
            }
          }
        }

        $res .= 
        '<div class="col-lg-3 col-md-6 col-sm-6 productoitem">
            <div class="productoimagen">
                <a href="#">
                    <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_'.$row['idProducto'].'.jpg"
                        data-field="quant['.$row['idProducto'].']" data-value="'.$row['idProducto'].'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'">'.$elemento.'
                </a>
            </div>
            <div class="prod-name-wrap">
                <p class="descripcion nombre-producto"><b>'.htmlentities($row['nombreComercial']).'</b></p>
            </div>
            <p class="stock stock-main"> '.$stock_innerHTML.'</p>
            <div class="prod-equiv-wrap">
                <p class="stock equivalencia">Equivalencia: '.$equivalencia.'</p>
            </div>
            <p id="precio'.$row['idProducto'].'"> Bs. '.$precio_venta.'</p>
            <div class="container-fluid">
              <div class="row">
                <div class="cont-agregar-prod">
                  <div class="cont-btn-agregar-prod">
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="minus" data-field="quant['.$row['idProducto'].']">-</a>
                    <input type="number" name="quant['.$row['idProducto'].']"  value="1" title="Cantidad" min="1" max="100" class="input-agregar-prod input-text qty" >
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="plus" data-field="quant['.$row['idProducto'].']">+</a>
                  </div>
                  <button type="button" title="Agregar" class="btn-agregar-prod-carrito action tocart primary" data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">
                    Agregar
                    <i style="font-size:1.2rem" class="fa fa-shopping-cart ml-2" data-existencia="'.$row[$tienda].'.0"></i> 
                  </button>
                </div>
              </div>
            </div>
        </div>';
      }
    }
    return $res;
  }

  /**
   * Devuelve la cadena para las marcas y un array con los ids de las marcas
   */
  public static function getMarcasLineaGrupoFamilia($idLinea, $idGrupo, $idFamilia, $tienda, $marcas=null){
    include './conexion.php';
    $tienda = 'existenciaT'.self::getTienda();
    $sql = "SELECT distinct tm.* FROM tblProductos as tp INNER JOIN tblMarca as tm ON tp.marca = tm.idMarca WHERE tp.$tienda > 0 AND tp.idLinea = $idLinea AND tp.grupo = $idGrupo AND tp.familia = $idFamilia;";
    $stmt = sqlsrv_query($con, $sql);    
    $cad = '';
    $marcasSeleccionadas = $marcas != null ? explode(',', $marcas) : array();
    $ids = array();
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $check = in_array($row['idMarca'], $marcasSeleccionadas) ? 'checked' : ''; 
        $imagen = $row['imagen'];
        $pic = explode('-', $imagen);
        $imagen_html = '';
        if(count($pic) > 1){
           $imagen_pic = trim($pic[1]);
           $time = time();
           $imagenmar = 'https://webinventario.com/marca/imgmarca/utilcenter/' . $imagen_pic . '?t=' . $time;
           $imagen_html = '<img src="' . $imagenmar . '" style="width: 30px; margin-left: 5px;">';
        }
        $cad .= '<li class="list-group-item marcas-list" data-marca="'.$row['idMarca'].'"><input type="checkbox" name="marca_check" class="check_marcas" value="'.$row['idMarca'].'" '.$check.' />'.$row['marca'].$imagen_html.'</li>';
        $ids[] = $row['idMarca'];
      }
    }
    return array($cad, $ids);
  }
  /**
  * Devuelve la cadena para las marcas y un array con los ids de las marcas
  */
  public static function getMarcasLineaGrupo($idLinea, $idGrupo, $tienda, $marcas=null){
    include './conexion.php';
    $tienda = 'existenciaT'.self::getTienda();
    $marcasSeleccionadas = $marcas != null ? explode(',', $marcas) : array();
    $sql = "SELECT distinct tm.* FROM tblProductos as tp INNER JOIN tblMarca as tm ON tp.marca = tm.idMarca WHERE tp.$tienda > 0 AND tp.idLinea = $idLinea AND tp.grupo = $idGrupo";
    $stmt = sqlsrv_query($con, $sql);    
    $cad = '';
    $ids = array();
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $check = in_array($row['idMarca'], $marcasSeleccionadas) ? 'checked' : ''; 
        $imagen = $row['imagen'];
        $pic = explode('-', $imagen);
        $imagen_html = '';
        if(count($pic) > 1){
           $imagen_pic = trim($pic[1]);
           $time = time();
           $imagenmar = 'https://webinventario.com/marca/imgmarca/utilcenter/' . $imagen_pic . '?t=' . $time;
           $imagen_html = '<img src="' . $imagenmar . '" style="width: 30px; margin-left: 5px;">';
        }
        $cad .= '<li class="list-group-item marcas-list" data-marca="'.$row['idMarca'].'"><input type="checkbox" name="marca_check" class="check_marcas" value="'.$row['idMarca'].'" '.$check.' />'.$row['marca'].$imagen_html.'</li>';
        $ids[] = $row['idMarca'];
      }
    }
    return array($cad, $ids);
  }

  /**
   * Devuelve los datos de la tienda y la cantidad de registros totales para la paginacion
   */
  public static function getDataBusqueda($filtros=array()){
    include './conexion.php';
    $res = array('cantidad'=>0, 'tienda'=>'', 'cantPaginas'=>1, 'maximo'=>0, 'minimo'=>0);
    $res['tienda'] = 'existenciaT'.self::getTienda();
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroSearch = "";
    if($filtros['search'] != null){
      $terminos = array_filter(explode(' ', $filtros['search']), 'strlen');
      $sqls = array();
      foreach($terminos as $t){
        $sqls[] = "(nombreComercial LIKE '%".$t."%' OR palabrasClaves LIKE '%".$t."%')";
      }
      $sJunto = str_replace(' ', '', $filtros['search']);
      $filtroSearch = "AND ((".implode(' AND ', $sqls).") OR (REPLACE(nombreComercial, ' ', '') LIKE '%".$sJunto."%' OR REPLACE(palabrasClaves, ' ', '') LIKE '%".$sJunto."%')) ";
    }
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT count(*) as cantidad FROM tblProductos WHERE $res[tienda] > 0 ".$filtroSearch." ".$filtroMin." ".$filtroMax." ".$filtroMarca;
    $stmt = sqlsrv_query($con, $sql);
    if($stmt){
      $cantidad = sqlsrv_fetch_array($stmt)['cantidad'];
      $res['cantidad'] = $cantidad;
      $res['cantPaginas'] = ceil($cantidad / self::$MAXPRODS);
    }
    return $res;
  }
  public static function getMarcasBusqueda($filtros=array()){
    include './conexion.php';
    $tienda = 'existenciaT'.self::getTienda();
    $filtroSearch = "";
    if($filtros['search'] != null){
      $terminos = array_filter(explode(' ', $filtros['search']), 'strlen');
      $sqls = array();
      foreach($terminos as $t){
        $sqls[] = "(nombreComercial LIKE '%".$t."%' OR palabrasClaves LIKE '%".$t."%')";
      }
      $sJunto = str_replace(' ', '', $filtros['search']);
      $filtroSearch = "AND ((".implode(' AND ', $sqls).") OR (REPLACE(nombreComercial, ' ', '') LIKE '%".$sJunto."%' OR REPLACE(palabrasClaves, ' ', '') LIKE '%".$sJunto."%')) ";
    }
    $sql = "SELECT distinct tm.* FROM tblProductos as tp INNER JOIN tblMarca as tm ON tp.marca = tm.idMarca WHERE tp.$tienda > 0 ".$filtroSearch;
    $stmt = sqlsrv_query($con, $sql);
    $marcasSeleccionadas = $filtros['filtroMarca'] != null ? explode(',', $filtros['filtroMarca']) : array(); 
    $cad = '';
    $ids = array();
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $check = in_array($row['idMarca'], $marcasSeleccionadas) ? 'checked' : ''; 
        $imagen = $row['imagen'];
        $pic = explode('-', $imagen);
        $imagen_html = '';
        if(count($pic) > 1){
           $imagen_pic = trim($pic[1]);
           $time = time();
           $imagenmar = 'https://webinventario.com/marca/imgmarca/utilcenter/' . $imagen_pic . '?t=' . $time;
           $imagen_html = '<img src="' . $imagenmar . '" style="width: 30px; margin-left: 5px;">';
        }
        $cad .= '<li class="list-group-item marcas-list" data-marca="'.$row['idMarca'].'"><input type="checkbox" name="marca_check" class="check_marcas" value="'.$row['idMarca'].'" '.$check.'/>'.$row['marca'].$imagen_html.'</li>';
        $ids[] = $row['idMarca'];
      }
    }
    return array($cad, $ids);
  }

  public static function getProdsBusqueda($page, $tienda, $filtros){
    include './conexion.php';
    $inicio = ($page - 1) * self::$MAXPRODS;
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroOrden = $filtros['orden'] != null ? $preciocol." ".$filtros['orden'] .",": "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $filtroSearch = "";
    if($filtros['search'] != null){
      $terminos = array_filter(explode(' ', $filtros['search']), 'strlen');
      $sqls = array();
      foreach($terminos as $t){
        $sqls[] = "(nombreComercial LIKE '%".$t."%' OR palabrasClaves LIKE '%".$t."%')";
      }
      $sJunto = str_replace(' ', '', $filtros['search']);
      $filtroSearch = "AND ((".implode(' AND ', $sqls).") OR (REPLACE(nombreComercial, ' ', '') LIKE '%".$sJunto."%' OR REPLACE(palabrasClaves, ' ', '') LIKE '%".$sJunto."%')) ";
    }
    $sql = "SELECT * FROM tblProductos WHERE $tienda > 0 ".$filtroSearch." ".$filtroMarca." ".$filtroMin." ".$filtroMax." ORDER BY ".$filtroOrden." nombreComercial OFFSET $inicio ROWS FETCH NEXT ".self::$MAXPRODS." ROWS ONLY;";
    // echo '<div style="position: fixed; bottom: 0; right: 0; z-index: 1000; color: red; font-size: 25px;">'.$sql.'</div>';
    $stmt = sqlsrv_query($con, $sql);
    $res = ''; 
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $elemento = ''; // promocion o nuevo
        if($row['tipo'] == 2){
          $elemento = '<span class="etiqueta-oferta">Oferta</span>';
        }else if($row['tipo'] == 5){
          $elemento = '<span class="etiqueta-nuevo">Nuevo</span>';
        }

        $tipoVenta = trim($row['tipoVenta']);
        $precio_venta = 0;
        if ($row[$preciocol] < 1 && $tipoVenta == "JERARQUIAS") {
          $precio_venta = number_format(floatval($row['pre_cajape0'.$preciostr]),2);
        } else {
          $precio_venta = number_format(floatval($row[$preciocol]),2);
        }

        $stock_innerHTML = " Stock : 0 unidades.";
        $equivalencia = $row['equivalencia'] != null ? $row['equivalencia'] : "";
        $existencia = floatval($row[$tienda]);
        $piezasxCajaPeque = intval($row['piezasxCajaPeque']);
        $piezasxCajaPeque = ($piezasxCajaPeque == 0) ? 1 : $piezasxCajaPeque;
        if ($existencia > 0) {
          if ($existencia > 50) {
            $stock_innerHTML = " Stock : más de 50 u.";
          } else {
            $stock_innerHTML = " Stock : ".intval($existencia)." unidades.";
          }
        }

        if (($existencia / $piezasxCajaPeque) >= 1) {
          if (($existencia / $piezasxCajaPeque) > 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : más de 50 u.";
          }
          if (($existencia / $piezasxCajaPeque) < 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : ".intval($existencia / $piezasxCajaPeque)." unidades.";
          }
        }

        $res .= 
        '<div class="col-lg-3 col-md-6 col-sm-6 productoitem">
            <div class="productoimagen">
                <a href="#">
                    <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_'.$row['idProducto'].'.jpg"
                        data-field="quant['.$row['idProducto'].']" data-value="'.$row['idProducto'].'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'">'.$elemento.'
                </a>
            </div>
            <div class="prod-name-wrap">
                <p class="descripcion nombre-producto"><b>'.htmlentities($row['nombreComercial']).'</b></p>
            </div>
            <p class="stock stock-main"> '.$stock_innerHTML.'</p>
            <div class="prod-equiv-wrap">
                <p class="stock equivalencia">Equivalencia: '.$equivalencia.'</p>
            </div>
            <p id="precio'.$row['idProducto'].'"> Bs. '.$precio_venta.'</p>
            <div class="container-fluid">
              <div class="row">
                <div class="cont-agregar-prod">
                  <div class="cont-btn-agregar-prod">
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="minus" data-field="quant['.$row['idProducto'].']">-</a>
                    <input type="number" name="quant['.$row['idProducto'].']"  value="1" title="Cantidad" min="1" max="100" class="input-agregar-prod input-text qty" >
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="plus" data-field="quant['.$row['idProducto'].']">+</a>
                  </div>
                  <button type="button" title="Agregar" class="btn-agregar-prod-carrito action tocart primary" data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">
                    Agregar
                    <i style="font-size:1.2rem" class="fa fa-shopping-cart ml-2" data-existencia="'.$row[$tienda].'.0"></i> 
                  </button>
                </div>
              </div>
            </div>
        </div>';
      }
    }
//     <div class="container-fluid productocarrito">
//     <div class="row">
//         <div class="col-lg-12 col-md-12">
//             <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
//                 data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">Agregar <i
//                     class="fa fa-shopping-cart" style="color:black" data-value="'.$row['idProducto'].'"></i>
//             </a>
//         </div>
//     </div>
// </div>
    return $res;
  }

  public static function getDataTipo($tipo, $filtros=array()){
    include './conexion.php';
    $res = array('cantidad'=>0, 'tienda'=>'', 'cantPaginas'=>1, 'maximo'=>0, 'minimo'=>0);
    $res['tienda'] = 'existenciaT'.self::getTienda();
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";

    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMax'] : "";

    $sql = "SELECT count(*) as cantidad FROM tblProductos WHERE $res[tienda] > 0 AND tipo = $tipo ".$filtroMin." ".$filtroMax." ".$filtroMarca;
    $stmt = sqlsrv_query($con, $sql);
    if($stmt){
      $cantidad = sqlsrv_fetch_array($stmt)['cantidad'];
      $res['cantidad'] = $cantidad;
      $res['cantPaginas'] = ceil($cantidad / self::$MAXPRODS);
    }
    return $res;
  }

  public static function getMarcasTipo($tipo, $tienda, $marcas=null){
    include './conexion.php';
    $sql = "SELECT distinct tm.* FROM tblProductos as tp INNER JOIN tblMarca as tm ON tp.marca = tm.idMarca WHERE tp.$tienda > 0 AND tp.tipo = $tipo";
    $stmt = sqlsrv_query($con, $sql); 
    $marcasSeleccionadas = $marcas != null ? explode(',', $marcas) : array();   
    $cad = '';
    $ids = array();
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $check = in_array($row['idMarca'], $marcasSeleccionadas) ? 'checked' : '';
        $imagen = $row['imagen'];
        $pic = explode('-', $imagen);
        $imagen_html = '';
        if(count($pic) > 1){
           $imagen_pic = trim($pic[1]);
           $time = time();
           $imagenmar = 'https://webinventario.com/marca/imgmarca/utilcenter/' . $imagen_pic . '?t=' . $time;
           $imagen_html = '<img src="' . $imagenmar . '" style="width: 30px; margin-left: 5px;">';
        }
        $cad .= '<li class="list-group-item marcas-list" data-marca="'.$row['idMarca'].'"><input type="checkbox" name="marca_check" class="check_marcas" value="'.$row['idMarca'].'" '.$check.'/>'.$row['marca'].$imagen_html.'</li>';
        $ids[] = $row['idMarca'];
      }
    }
    return array($cad, $ids);
  }

  public static function getProdsTipo($page, $tienda, $tipo, $filtros){
    include './conexion.php';
    $inicio = ($page - 1) * self::$MAXPRODS;
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroOrden = $filtros['orden'] != null ? $preciocol." ".$filtros['orden'] .",": "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT * FROM tblProductos WHERE $tienda > 0 AND tipo = $tipo ".$filtroMarca." ".$filtroMin." ".$filtroMax." ORDER BY ".$filtroOrden." nombreComercial OFFSET $inicio ROWS FETCH NEXT ".self::$MAXPRODS." ROWS ONLY;";
    // echo '******************************BUSQUEDA '.$sql;
    $stmt = sqlsrv_query($con, $sql);
    $res = ''; 
    if($stmt){
      $elemento = '';
      if($tipo == 2){
        $elemento = '<span class="etiqueta-oferta">Oferta</span>';
      }else if($tipo == 5){
        $elemento = '<span class="etiqueta-nuevo">Nuevo</span>';
      }
      while($row = sqlsrv_fetch_array($stmt)){

        $tipoVenta = trim($row['tipoVenta']);
        $precio_venta = 0;
        if ($row[$preciocol] < 1 && $tipoVenta == "JERARQUIAS") {
          $precio_venta = number_format(floatval($row['pre_cajape0'.$preciostr]),2);
        } else {
          $precio_venta = number_format(floatval($row['precioU'.$preciostr]),2);
        }

        $stock_innerHTML = " Stock : 0 unidades.";
        $equivalencia = $row['equivalencia'] != null ? $row['equivalencia'] : "";
        $existencia = floatval($row[$tienda]);
        $piezasxCajaPeque = intval($row['piezasxCajaPeque']) > 0 ? intval($row['piezasxCajaPeque']) : 1;

        if ($existencia > 0) {
          if ($existencia > 50) {
            $stock_innerHTML = " Stock : más de 50 u.";
          } else {
            $stock_innerHTML = " Stock : ".intval($existencia)." unidades.";
          }
        }

        if (($existencia / $piezasxCajaPeque) >= 1) {
          if (($existencia / $piezasxCajaPeque) > 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = "Stock : más de 50 u.";
          }
          if (($existencia / $piezasxCajaPeque) < 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : ".intval($existencia / $piezasxCajaPeque)." unidades.";
          }
        }

        $res .= 
        '<div class="col-lg-3 col-md-6 col-sm-6 productoitem">
            <div class="productoimagen">
                <a href="#">
                    <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_'.$row['idProducto'].'.jpg"
                        data-field="quant['.$row['idProducto'].']" data-value="'.$row['idProducto'].'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'">'.$elemento.'
                </a>
            </div>
            <div class="prod-name-wrap">
                <p class="descripcion nombre-producto"><b>'.htmlentities($row['nombreComercial']).'</b></p>
            </div>
            <p class="stock stock-main"> '.$stock_innerHTML.'</p>
            <div class="prod-equiv-wrap">
                <p class="stock equivalencia">Equivalencia: '.$equivalencia.'</p>
            </div>
            <p id="precio'.$row['idProducto'].'"> Bs. '.$precio_venta.'</p>
            <div class="container-fluid">
              <div class="row">
                <div class="cont-agregar-prod">
                  <div class="cont-btn-agregar-prod">
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="minus" data-field="quant['.$row['idProducto'].']">-</a>
                    <input type="number" name="quant['.$row['idProducto'].']"  value="1" title="Cantidad" min="1" max="100" class="input-agregar-prod input-text qty" >
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="plus" data-field="quant['.$row['idProducto'].']">+</a>
                  </div>
                  <button type="button" title="Agregar" class="btn-agregar-prod-carrito action tocart primary" data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">
                    Agregar
                    <i style="font-size:1.2rem" class="fa fa-shopping-cart ml-2" data-existencia="'.$row[$tienda].'.0"></i> 
                  </button>
                </div>
              </div>
            </div>
        </div>';
      }
    }
    return $res;
  }

  public static function getDataMarca($idMarca, $filtros=array()){
    $res = array('cantidad'=>0, 'tienda'=>'', 'cantPaginas'=>1, 'maximo'=>0, 'minimo'=>0);
    $res['tienda'] = 'existenciaT'.self::getTienda();
    include('./conexion.php');
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT count(*) as cantidad FROM tblProductos WHERE ".$res['tienda']." > 0  AND marca = $idMarca ".$filtroMarca." ".$filtroMin." ".$filtroMax;
    $stmt = sqlsrv_query($con, $sql);
    if($stmt){
      $cantidad = sqlsrv_fetch_array($stmt)['cantidad'];
      $res['cantidad'] = $cantidad;
      $res['cantPaginas'] = ceil($cantidad / self::$MAXPRODS);
    }
    return $res;
  }

  public static function getProdsMarca($page, $tienda, $idMarca, $filtros){
    include './conexion.php';
    $inicio = ($page - 1) * self::$MAXPRODS;
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroOrden = $filtros['orden'] != null ? $preciocol." ".$filtros['orden'] .",": "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT * FROM tblProductos WHERE $tienda > 0 AND marca = $idMarca ".$filtroMarca." ".$filtroMin." ".$filtroMax." ORDER BY ".$filtroOrden." nombreComercial OFFSET $inicio ROWS FETCH NEXT ".self::$MAXPRODS." ROWS ONLY;";
    // echo '****************************MARCA SQL'.$sql;
    $stmt = sqlsrv_query($con, $sql);
    $res = ''; 
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $elemento = '';
        if($row['tipo'] == 2){
          $elemento = '<span class="etiqueta-oferta">Oferta</span>';
        }else if($row['tipo'] == 5){
          $elemento = '<span class="etiqueta-nuevo">Nuevo</span>';
        }

        $tipoVenta = trim($row['tipoVenta']);
        $precio_venta = 0;
        if ($row[$preciocol] < 1 && $tipoVenta == "JERARQUIAS") {
          $precio_venta = number_format(floatval($row['pre_cajape0'.$preciostr]),2);
        } else {
          $precio_venta = number_format(floatval($row[$preciocol]),2);
        }

        $stock_innerHTML = " Stock : 0 unidades.";
        $equivalencia = $row['equivalencia'] != null ? $row['equivalencia'] : "";
        $existencia = floatval($row[$tienda]);
        $piezasxCajaPeque = intval($row['piezasxCajaPeque']) > 0 ? intval($row['piezasxCajaPeque']) : 1;

        if ($existencia > 0) {
          if ($existencia > 50) {
            $stock_innerHTML = " Stock : más de 50 u.";
          } else {
            $stock_innerHTML = " Stock : ".intval($existencia)." unidades.";
          }
        }

        if (($existencia / $piezasxCajaPeque) >= 1) {
          if (($existencia / $piezasxCajaPeque) > 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : más de 50 u.";
          }
          if (($existencia / $piezasxCajaPeque) < 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : ".intval($existencia / $piezasxCajaPeque)." unidades.";
          }
        }

        $res .= 
        '<div class="col-lg-3 col-md-6 col-sm-6 productoitem">
            <div class="productoimagen">
                <a href="#">
                    <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_'.$row['idProducto'].'.jpg"
                        data-field="quant['.$row['idProducto'].']" data-value="'.$row['idProducto'].'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'">'.$elemento.'
                </a>
            </div>
            <div class="prod-name-wrap">
                <p class="descripcion nombre-producto"><b>'.htmlentities($row['nombreComercial']).'</b></p>
            </div>
            <p class="stock stock-main"> '.$stock_innerHTML.'</p>
            <div class="prod-equiv-wrap">
                <p class="stock equivalencia">Equivalencia: '.$equivalencia.'</p>
            </div>
            <p id="precio'.$row['idProducto'].'"> Bs. '.$precio_venta.'</p>
            <div class="container-fluid">
              <div class="row">
                <div class="cont-agregar-prod">
                  <div class="cont-btn-agregar-prod">
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="minus" data-field="quant['.$row['idProducto'].']">-</a>
                    <input type="number" name="quant['.$row['idProducto'].']"  value="1" title="Cantidad" min="1" max="100" class="input-agregar-prod input-text qty" >
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="plus" data-field="quant['.$row['idProducto'].']">+</a>
                  </div>
                  <button type="button" title="Agregar" class="btn-agregar-prod-carrito action tocart primary" data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">
                    Agregar
                    <i style="font-size:1.2rem" class="fa fa-shopping-cart ml-2" data-existencia="'.$row[$tienda].'.0"></i> 
                  </button>
                </div>
              </div>
            </div>
        </div>';
      }
    }
    return $res;
  }

  public static function getDataLineaBaner($idLinea, $filtros=array()){
    $res = array('cantidad'=>0, 'tienda'=>'', 'cantPaginas'=>1, 'maximo'=>0, 'minimo'=>0);
    $res['tienda'] = 'existenciaT'.self::getTienda();
    include('./conexion.php');
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";
    $sql = "SELECT count(*) as cantidad FROM tblProductos WHERE ".$res['tienda']." > 0  AND idLinea = $idLinea ".$filtroMarca." ".$filtroMin." ".$filtroMax;
    $stmt = sqlsrv_query($con, $sql);
    if($stmt){
      $cantidad = sqlsrv_fetch_array($stmt)['cantidad'];
      $res['cantidad'] = $cantidad;
      $res['cantPaginas'] = ceil($cantidad / self::$MAXPRODS);
    }
    return $res;
  }
  public static function getProdsLineaBaner($page, $tienda, $idLinea, $filtros){
    include './conexion.php';
    $inicio = ($page - 1) * self::$MAXPRODS;
    $preciostr = self::getPriceId();
    $preciocol = 'precioU'.$preciostr;
    $filtroMarca = $filtros['filtroMarca'] != null ? "AND marca IN (".$filtros['filtroMarca'].")" : "";
    $filtroOrden = $filtros['orden'] != null ? $preciocol." ".$filtros['orden'] .",": "";
    $filtroMin = $filtros['filtroPrecioMin'] != null ? "AND ".$preciocol." >= ".$filtros['filtroPrecioMin'] : "";
    $filtroMax = $filtros['filtroPrecioMax'] != null ? "AND ".$preciocol." <= ".$filtros['filtroPrecioMax'] : "";

    $sql = "SELECT * FROM tblProductos WHERE $tienda > 0 AND idLinea = $idLinea ".$filtroMarca." ".$filtroMin." ".$filtroMax." ORDER BY ".$filtroOrden." nombreComercial OFFSET $inicio ROWS FETCH NEXT ".self::$MAXPRODS." ROWS ONLY;";
    // echo '****************************MARCA SQL'.$sql;
    $stmt = sqlsrv_query($con, $sql);
    $res = ''; 
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $elemento = '';
        if($row['tipo'] == 2){
          $elemento = '<span class="etiqueta-oferta">Oferta</span>';
        }else if($row['tipo'] == 5){
          $elemento = '<span class="etiqueta-nuevo">Nuevo</span>';
        }

        $tipoVenta = trim($row['tipoVenta']);
        $precio_venta = 0;
        if ($row[$preciocol] < 1 && $tipoVenta == "JERARQUIAS") {
          $precio_venta = number_format(floatval($row['pre_cajape0'.$preciostr]),2);
        } else {
          $precio_venta = number_format(floatval($row[$preciocol]),2);
        }

        $stock_innerHTML = " Stock : 0 unidades.";
        $equivalencia = $row['equivalencia'] != null ? $row['equivalencia'] : "";
        $existencia = floatval($row[$tienda]);
        $piezasxCajaPeque = intval($row['piezasxCajaPeque']);

        if ($existencia > 0) {
          if ($existencia > 50) {
            $stock_innerHTML = " Stock : más de 50 u.";
          } else {
            $stock_innerHTML = " Stock : ".intval($existencia)." unidades.";
          }
        }

        if ($piezasxCajaPeque > 0 && ($existencia / $piezasxCajaPeque) >= 1) {
          if (($existencia / $piezasxCajaPeque) > 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : más de 50 u.";
          }
          if (($existencia / $piezasxCajaPeque) < 50 && $tipoVenta == "JERARQUIAS") {
            $stock_innerHTML = " Stock : ".intval($existencia / $piezasxCajaPeque)." unidades.";
          }
        }
        
        $res .= 
        '<div class="col-lg-3 col-md-6 col-sm-6 productoitem">
            <div class="productoimagen">
                <a href="#">
                    <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_'.$row['idProducto'].'.jpg"
                        data-field="quant['.$row['idProducto'].']" data-value="'.$row['idProducto'].'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'">'.$elemento.'
                </a>
            </div>
            <div class="prod-name-wrap">
                <p class="descripcion nombre-producto"><b>'.htmlentities($row['nombreComercial']).'</b></p>
            </div>
            <p class="stock stock-main"> '.$stock_innerHTML.'</p>
            <div class="prod-equiv-wrap">
                <p class="stock equivalencia">Equivalencia: '.$equivalencia.'</p>
            </div>
            <p id="precio'.$row['idProducto'].'"> Bs. '.$precio_venta.'</p>
            <div class="container-fluid">
              <div class="row">
                <div class="cont-agregar-prod">
                  <div class="cont-btn-agregar-prod">
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="minus" data-field="quant['.$row['idProducto'].']">-</a>
                    <input type="number" name="quant['.$row['idProducto'].']"  value="1" title="Cantidad" min="1" max="100" class="input-agregar-prod input-text qty" >
                    <a href="javascript:void(0)" class="btn-agregar-prod btn-number" data-type="plus" data-field="quant['.$row['idProducto'].']">+</a>
                  </div>
                  <button type="button" title="Agregar" class="btn-agregar-prod-carrito action tocart primary" data-value="'.$row['idProducto'].'" data-existencia="'.$row[$tienda].'.0">
                    Agregar
                    <i style="font-size:1.2rem" class="fa fa-shopping-cart ml-2" data-existencia="'.$row[$tienda].'.0"></i> 
                  </button>
                </div>
              </div>
            </div>
        </div>';
      }
    }
    return $res;
  }
  public static function getMarcasLineaBan($idLinea, $tienda, $marcas=null){
    include './conexion.php';
    $sql = "SELECT distinct tm.* FROM tblProductos as tp INNER JOIN tblMarca as tm ON tp.marca = tm.idMarca WHERE tp.$tienda > 0 AND tp.idLinea = $idLinea";
    $stmt = sqlsrv_query($con, $sql);
    $marcasSeleccionadas = $marcas != null ? explode(',', $marcas) : array();   
    $cad = '';
    $ids = array();
    if($stmt){
      while($row = sqlsrv_fetch_array($stmt)){
        $check = in_array($row['idMarca'], $marcasSeleccionadas) ? 'checked' : '';
        $imagen = $row['imagen'];
        $pic = explode('-', $imagen);
        $imagen_html = '';
        if(count($pic) > 1){
           $imagen_pic = trim($pic[1]);
           $time = time();
           $imagenmar = 'https://webinventario.com/marca/imgmarca/utilcenter/' . $imagen_pic . '?t=' . $time;
           $imagen_html = '<img src="' . $imagenmar . '" style="width: 30px; margin-left: 5px;">';
        }
        $cad .= '<li class="list-group-item marcas-list" data-marca="'.$row['idMarca'].'"><input type="checkbox" name="marca_check" class="check_marcas" value="'.$row['idMarca'].'" '.$check.'/>'.$row['marca'].$imagen_html.'</li>';
        $ids[] = $row['idMarca'];
      }
    }
    return array($cad, $ids);
  }
}
?>