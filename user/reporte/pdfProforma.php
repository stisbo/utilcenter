<?php 
// ob_start();
// error_reporting(E_ALL & ~E_NOTICE);
// ini_set('display_errors', 0);
// ini_set('log_errors', 1);
  require_once('../../conexion.php');

    date_default_timezone_set('America/La_Paz');
    $idventa=intval($_POST["idta"]);
    $tipo=4;
    $title1='Proforma';

    $usuariostbl = "SELECT * FROM tblUsuarios";
    $query_user = sqlsrv_query($con, $usuariostbl);
    $listausuarios = array();
    while ($usu = sqlsrv_fetch_array($query_user)) {
      $listausuarios[$usu['idUsuario']]=$usu['nombres'];
    }
    // print_r($listausuarios);

    $maestro = "SELECT * FROM tblVentasMaestro WHERE idVenta=".$idventa;
    $query_m = sqlsrv_query($con, $maestro);
    $dato=sqlsrv_fetch_array($query_m);
    $title0="Proforma";
    $clie = $dato['cliente'];
    $date = $dato['fecha'];
    $hora = $dato['hora'];
    $estado = $dato['estado'];
    $obse = $dato['observaciones'];
    $idcliente = $dato['idCliente'];
    $precioTotal = $dato['montoTotalFactura'];

    if(trim($dato['lugarEntrega']) != 'undefined'){
      $dir_desti = $dato['lugarEntrega'];
    }else{
      $dir_desti = '__________________________________';
    }

    $refer = $dato['referenciaOrden'];
    $vigen = $dato['vigenciaOrden'];
    $all_pro = $dato['cantidadProductos'];
    $idRedundante = $dato['idRedundante'];
    if(isset($dato['vencimientoOrden'])){
      $venci = date_format($dato['vencimientoOrden'],'d/m/Y');
    }else{
      $venci = '';
    }
    

    if(intval($idcliente)>0){
      $listacliente = "SELECT * FROM tblClientes WHERE idCliente = ".$idcliente;
      $query_lista = sqlsrv_query($con, $listacliente);
      $datocli=sqlsrv_fetch_array($query_lista);
      $domicilio = $datocli['domicilio'];
      $telefonos = $datocli['telefonos'];
      $referencia = $datocli['referencia'];
      $latitud = $datocli['latitud'];
      $longitud = $datocli['longitud'];
      $nombre = $datocli['nombre'];
    }else{
      $domicilio = '';
      $telefonos = '';
      $referencia = 'Nunguna';
      $latitud = '-16.4957604';
      $longitud = '-68.1334734';
      $nombre = 'SN';
    }

    $idvariable = $dato['idVariableDetalle'];
    $nombreUserConsigna = '';
    $estado = $dato['estado'];
    $maquina = $dato['maquina'];
    $billete = round($dato['billete'],2);
    $monto = round($dato['montoTotal'],2);
    $maps = "https://maps.google.com?q=".$latitud.",".$longitud;
    // $fechave = date_format($date, 'Y-m-d');
    $year = date("Y", time());
    $autor = "© STIS ".$year;
    $fech = date_format($date, 'd/m/Y');
    $fecha = date_format($date, 'Ymd');
    $style = array(
      'border' => false,
      'padding' => 0,
      'fgcolor' => array(0,0,0),
      'bgcolor' => false
    );

    $variables = "SELECT * FROM tblVariablesDetalle, tblVariablesMaestro WHERE tblVariablesDetalle.idVariableMaestro = tblVariablesMaestro.idVariableMaestro AND idVariableDetalle = $idvariable";
    $consvar = sqlsrv_query($con, $variables);
    $vari =sqlsrv_fetch_array($consvar);
    $nom_em = $vari['nombreEmpresa'];
    $sucurs = $vari['sucursal'];
    $ciudad = $vari['ciudad'];
    $direcc = $vari['direccion'];
    $nit = $vari['NIT'];
    $telefo = $vari['telefono'];
    $autori = $vari['NoAutorizacion'];
    $llaved = $vari['llaveDosificacion'];
    $numfac = $dato['NoFactura'];
    $p1 = $vari['p1'];
    $p2 = $vari['p2'];
    $p3 = $vari['p3'];
    $p4 = $vari['p4'];
    $p5 = $vari['p5'];
    switch ($tipo) {
      case 2:
        $tipo_orden = "ORDER BY tblVentasDetalle.idTienda, tblProductos.nombreComercial ASC";
        break;
      case 3:
        $tipo_orden = "ORDER BY tblProductos.nombreComercial ASC";
        break;
      case 4:
        $tipo_orden = "ORDER BY tblProductos.barras ASC";
        break;
      default:
        $tipo_orden = "";
        break;
    }
    $detalle = "SELECT barras, cantidad, tblProductos.piezasxCaja as xcajas, nombreComercial, precioVendido, LEN(nombreComercial) as longitud , tblVentasDetalle.textPresentacion, tblVentasDetalle.piezasXCaja, tblVentasDetalle.idTienda, tblPresentacion.presentacion, tbltiendas.tienda,tbld.cantidad_dev,tblProductos.tipoVenta FROM tblVentasDetalle LEFT JOIN (SELECT SUM(dev.cantidad) as cantidad_dev, dev.lote as love_dev, dev.idProducto, dev.idVenta FROM tblDevolucion dev, tblVentasDetalle tvd, tblVentasMaestro tvm WHERE dev.idVenta = tvd.id AND tvd.idVenta = tvm.idVenta AND tvm.idVenta = $idventa GROUP BY dev.lote,dev.idProducto,dev.idVenta) tbld ON tblVentasDetalle.id = tbld.idVenta, tblProductos, tblPresentacion, tblTiendas WHERE tblVentasDetalle.idProducto = tblProductos.idProducto AND tblTiendas.idTienda = tblVentasDetalle.idTienda AND tblProductos.presentacion = tblPresentacion.idPresentacion  AND tblVentasDetalle.idVenta =".$idventa." $tipo_orden;";
  require_once('../../tcpdf/tcpdf.php'); 
  // $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false); 

  class MYPDF extends TCPDF { 
    //Page header
    public function Header() {
        // Set font
        $this->SetFont('helvetica', '', 8);
        //$this->MultiCell(210, 2, "Procesador: ".$respon, 0, 'L', 0, 1, 140, 50, true);
        // Title
        $this->MultiCell(210, 2, "___________________________________________________________________________________________________", 0, 'L', 0, 1, 10, 48, true);
        $this->Cell(0, 15, '', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->MultiCell(210, 2, "", 0, 'L', 0, 1, 155, 43, true);
    }
    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M'); 
    }
  }
    
$width = 216;
$height = 279;
$pageLayout = array($width, $height); // or array($height, $width) 

$pdf = new MYPDF('P', 'mm', $pageLayout, true, 'UTF-8', false);
  // $pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);

  $pdf->SetCreator(PDF_CREATOR);

  // set default header data
  $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);
  
  // set header and footer fonts
  $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
  $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
  
  // // set default monospaced font
  $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
  
  // set margins
  // $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
  $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
  $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
  
  // set auto page breaks
  $pdf->SetAutoPageBreak(TRUE, 15);
  
  // set image scale factor
  // $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
  
  // set some language-dependent strings (optional)
  if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
      require_once(dirname(__FILE__).'/lang/eng.php');
      $pdf->setLanguageArray($l);
  }

  $pdf->SetAuthor($autor);
  $pdf->SetTitle($title1);
  $pdf->setPrintHeader(false); 
  $pdf->setPrintFooter(true);
  $pdf->SetMargins(10, 10, 10, false);  


  $pdf->SetFont('times', '', 12);
  $pdf->addPage();

  if($obse == 'ANULADO'){
    $titulo1 = $obse.', Proforma';
    $color_celda = 'background-color:#FA8072;';
  }else{
    $titulo1 = 'Proforma';
    $color_celda = '';
  }

  $verOpcionEnviosOS = 'NO';
  if (isset($_COOKIE['variables']) && strlen(trim($_COOKIE['variables']))>0) {
    $vecvar = explode('^',$_COOKIE['variables']);
    if(isset($vecvar[6]) && strlen(trim($vecvar[6]))>0){
      $verOpcionEnviosOS = trim($vecvar[6]);
    }
  }
  
  if($verOpcionEnviosOS == 'SI'){
    $dato_tipo_envio = 'Tipo Entrega: '.$dato['tipoEnvio'];
    if (intval($dato['idUsuarioEnvio'])>0) {
      $dato_user_envio = 'Responsable: '.$listausuarios[intval($dato['idUsuarioEnvio'])];
    } else {
      $dato_user_envio = 'Responsable: ..........';
    }
    
    
  }else{
    $dato_tipo_envio = '';
    $dato_user_envio = '';
  }
    // $pdf->setCellPaddings(1, 1, 1, 1);
    // $pdf->setCellMargins(1, 1, 1, 1);
    $pdf->SetFillColor(255, 255, 127);

    $tabla ='<table border="0" cellpadding="1">';
    $tabla .='
              <tr><td width="273" align="left" style="text-align: left; font-size:100%;">'.$direcc.'</td>
                  <td width="57" align="left" style="font-weight: bold; text-align: left; font-size:80%;"></td>
                  <td width="190" align="center" style="font-weight: bold; text-align: left; font-size:140%; '.$color_celda.'">'.$titulo1.'</td>
              </tr>
              <tr><td width="173" align="left" style="text-align: left; font-size:100%;">'.$ciudad.'</td>
                  <td width="200" align="left" style="font-weight: bold; text-align: left; font-size:80%;">'.$dato_tipo_envio.'</td>
                  <td width="20" align="left" style="font-weight: bold; text-align: left; font-size:80%;">Nro. </td>
                  <td width="130" align="center" style=" text-align: left; border: 1px solid #000; font-size:80%;">'.$idventa.'</td>
              </tr>
              <tr><td width="173" align="left" style="text-align: left; font-size:100%;">Tel. '.$telefo.'</td>
                  <td width="200" align="left" style="font-weight: bold; text-align: left; font-size:80%;">'.$dato_user_envio.'</td>
                  <td width="30" align="left" style="font-weight: bold; text-align: left; font-size:80%;">Fecha: </td>
                  <td width="120" align="center" style=" text-align: left; font-size:80%;">'.$fech.'</td>
              </tr>
              <tr>
                  <td width="100" align="left" style="font-weight: bold; text-align: left;  solid #000;">Cod-Cliente: </td>
                  <td width="100" align="left" style="text-align: left;  solid #000;">'.$idcliente.'</td>
              </tr>
              <tr>
                  <td width="100" align="left" style="font-weight: bold; text-align: left;  solid #000;">Contacto: </td>
                  <td width="250" align="left" style="text-align: left;  solid #000;">'.$clie.'</td>
              </tr>
              <tr>
                  <td width="100" align="left" style="font-weight: bold; text-align: left;  solid #000;">Despachante: </td>
                  <td width="100" align="left" style="text-align: left;  solid #000;">--</td>
              </tr>
              <tr>
                  <td width="100" align="left" style="font-weight: bold; border: 1px solid #000; text-align: left; solid #000;">Referencia: </td>
                  <td width="100" align="left" style="font-weight: bold; border: 1px solid #000; text-align: left; solid #000;">Vendedor: </td>
                  <td width="100" align="left" style="font-weight: bold; border: 1px solid #000; text-align: left; solid #000;">Fecha Vencimiento: </td>
                  <td width="100" align="left" style="font-weight: bold; border: 1px solid #000; text-align: left; solid #000;">Condiciones: </td>
              </tr>
              <tr>
                  <td width="100" align="left" style="border: 1px solid #000; text-align: left; solid #000;">'.$refer.'</td>
                  <td width="100" align="left" style="border: 1px solid #000; text-align: left; solid #000;">--</td>
                  <td width="100" align="center" style="border: 1px solid #000; text-align: left; solid #000;">'.$venci.'</td>
                  <td width="100" align="left" style="border: 1px solid #000; text-align: left; solid #000;">'.$vigen.' dias</td>
              </tr>';
    $tabla .='</table>';
    $preto = 0;
    $query_d = sqlsrv_query($con, $detalle);
    $row_count = sqlsrv_has_rows( $query_d );
    if ($row_count === false){
      $content .= '<tr><td colspan="2">No hay productos en esta venta.</td></tr>';
    } else {
      $tabla .='<table border="0" cellpadding="1">
        <thead>
          <tr>
              <td width="25" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">Nº</td>
              <td width="70" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">ARTICÚLO</td>
              <td width="200" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">DESCRIPCIÓN</td>
              <td width="70" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">TIENDA</td>
              <td width="45" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">CANTIDAD</td>
              <td width="40" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">PRES</td>
              <td width="45" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">P/UNIDAD</td>
              <td width="50" align="center" style="font-weight: bold; padding: 8px; text-align: left; border-bottom: 1px solid #000; font-size:80%;">SUBTOTAL</td>
          </tr>
        </thead>
      <tbody>';
      $fontSize = 10;
      $pdf->SetFont('Helvetica','', $fontSize);
      $cantidad_total = 0;
      $espacio = 5; $tope = 51; $indi = 1; $swra = 1; $pag = 1;
  while ($deta = sqlsrv_fetch_array($query_d)) {

    $canti_total = floatval($deta['cantidad']) - floatval($deta['cantidad_dev']);
    $cantidad = $canti_total/$deta['piezasXCaja'];
      if($canti_total > 0){
        if($deta['tipoVenta'] == 'JERARQUIAS'){
          if(intval($deta['piezasXCaja'])>1){
            switch ($deta['textPresentacion']) {
              case 'DOC':
                $unidad = 'DC';
                break;
              case 'CAJ.P.':
                $unidad = 'CP('.$deta['piezasXCaja'].')';
                break;
              case 'CAJ.G.':
                $unidad = 'CG('.$deta['piezasXCaja'].')';
                break;
              default:
                $unidad = 'U';
                break;
            }
          }else{
            $unidad = 'U';
          }
        }else{
          $unidad = '';
        }

        $costo = round($deta['precioVendido']*$cantidad,2);
        $preto = $preto + $costo;
        $tabla .='<tr>
          <td width="25" align="left" style="padding: 8px; border-top: 1px solid #000; font-size:80%;">'.$swra.'</td>
          <td width="70" align="left" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.$deta['barras'].'</td>
          <td width="200" align="left" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.$deta['nombreComercial'].'</td>
          <td width="70" align="left" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.$deta['tienda'].'</td>
          <td width="45" align="center" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.$cantidad.' '.$unidad.'</td>
          <td width="40" align="center" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.$deta['presentacion'].'</td>
          <td width="45" align="center" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.round($deta['precioVendido'],2).'</td>
          <td width="50" align="center" style="padding: 8px; border-left-width: 1px solid #000; border-top: 1px solid #000; font-size:80%;">'.round($costo,2).'</td>
        </tr>';
          $cantidad_total += $cantidad;
          $swra += 1;
      }
  }
  $tabla .= '<tr>
              <td width="25"></td>
              <td width="70"></td>
              <td width="200"></td>
              <td width="70" style="font-size:80%;">Cantidad Total</td>
              <td width="45" align="center" style="font-size:80%;">'.$cantidad_total.'</td>
              <td width="40"></td>
              <td width="45"></td>
              <td width="50"></td>
            </tr>';
  $tabla .='</table>';
  $tabla .='<table border="0" cellpadding="1">';
  // $tabla .='<tr>
  //             <td width="375" align="right">'.$cantidad_total.'</td>
  //             <td width="40" align="right"></td>
  //             <td width="65" align="right"></td>
  //             <td width="45" ></td>
  //           </tr>';
            
  $precioEnvio = $precioTotal - $preto;
  if ($precioEnvio > 0) {
    $tabla .='<tr>
                <td width="395" align="right"></td>
                <td width="5" align="right"></td>
                <td width="65" align="right">Subtotal.- </td>
                <td width="75" align="right">'.number_format($preto,2).'</td>
              </tr>';
    $tabla .='<tr>
                <td width="395" align="right"></td>
                <td width="5" align="right"></td>
                <td width="65" align="right">Costo Envio.- </td>
                <td width="75" align="right">'.number_format($precioEnvio,2).'</td>
              </tr>';
  }
            $tabla .='<tr>
              <td width="395" align="right"></td>
              <td width="5" align="right"></td>
              <td width="65" align="right" style="border-bottom: 1px solid #000;">Total.- </td>
              <td width="75" align="right" style="border-bottom: 1px solid #000;">'.number_format($precioTotal,2).'</td>
            </tr>';

  $tabla .='
  <tr>
    <td width="530" style="text-align: center;"></td>
  </tr>
    <tr>
      <td width="330"></td>
      <td width="200" style="text-align: center;">Dirección:</td>
    </tr>
    <tr>
      <td width="330"></td>
      <td width="200">'.$dir_desti.'</td>
    </tr>
    <tr>
      <td width="530" style="text-align: center;"></td>
    </tr>
    <tr>
      <td width="530" style="text-align: center;"></td>
    </tr>
    <tr>
      <td width="530" style="text-align: center;"></td>
    </tr>
    <tr>
      <td width="90"></td>
      <td width="115" style="text-align: center; border-top: 1px solid #000;">Recibido Conforme:</td>
      <td width="90"></td>
      <td width="115" style="text-align: center; border-top: 1px solid #000;">Entregado Por:</td>
      <td width="100"></td>
    </tr>
    <tr>
      <td width="106" style="text-align: right;">Nombre:</td>
      <td width="106" style="text-align: center; border-bottom: 1px dashed #000;"></td>
      <td width="106" style="text-align: right;">Nombre:</td>
      <td width="106" style="text-align: center; border-bottom: 1px dashed #000;"></td>
      <td width="106"></td>
    </tr>';

  $tabla .='</tbody></table>';
  // $pdf->WriteHTMLCell(0,0,'','',$tabla,0,0);
  $pdf->writeHTML($tabla, true, 0, true, 0);

  // $pdf->SetFont('times', 'B', 12);
  // $pdf->MultiCell(44, 1, 'Dirección: ', 0, 'L', 0, 1, 153, 32, true);
  // $pdf->SetFont('times', '', 12);
  // $pdf->MultiCell(44, 1, $dir_desti, 0, 'L', 0, 1, 153, 37, true);
}

$update_tabla = '';
if($estado == 'CREDITO'){
  $update_tabla .= "UPDATE tblCreditoVenta SET monto = $preto WHERE idVenta = $idventa; ";
}
$update_tabla .= "UPDATE tblVentasMaestro SET billete = $preto, montoTotal = $preto WHERE idVenta = $idventa;";
$que = sqlsrv_query($con, $update_tabla);

    $vec[]=array();
    $vec = explode(" ", $clie);
    $pdf->Ln(4);
    $pdf->lastPage();
    $nom = "Reporte-".$vec[0]."-".$fech."-".$dato['hora'].".pdf";
    // ob_end_clean();
    $pdf->output($nom, 'I');
?>