<?php
    include_once "../../conexion2.php";
    $contehtml = ''; $contenido = null;
    if(isset($_POST['texto']) && isset($_POST['idcliente']) && intval($_POST['idcliente'])>0){
        $texto = trim($_POST['texto']);
        $pagina = intval($_POST['pagina']);
        $idcliente = intval($_POST['idcliente']);
        $limit = 12;
        $start = ($pagina - 1) * $limit;

        $sentencia = $base_de_datos->query("SELECT tvem.*,tblcl.domicilio,tblcl.celular,tblcl.razonSocial FROM tblVentasMaestro tvem, tblClientes tblcl WHERE tvem.idCliente = tblcl.idCliente AND tvem.idCliente = $idcliente AND tvem.cliente LIKE '%$texto%' ORDER BY tvem.idRedundante DESC offset $start ROWS FETCH NEXT $limit ROWS ONLY;");
        $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
        $contehtml .= '<div class="table-responsive margenes">
            <table class="table table-striped-user table-hover-user">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Razon social</th>
                        <th>NIT</th>
                        <th>Domicilio</th>
                        <th>Celular</th>
                        <th>Fecha Venta</th>
                        <th>Estado</th>
                        <th>Monto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>';
                $no = $pagina + ($pagina - 1) * $limit;;
                foreach ($contenido as $row) {
                    $fechaHora = date('d/m/Y', strtotime($row->fecha)) . ' ' . $row->hora;
                    $idRedundante = $row->idRedundante;
                    $estado = $row->estado;
                    $consolidado = $row->consolidado;

                    if(trim($estado) == 'ANULADO'){
                        $btn_actividad_trash = 'disabled';
                    }else{
                        $btn_actividad_trash = '';
                    }

                    if(trim($estado) == 'PAGADO'){
                        $btn_actividad = 'disabled';
                        $btn_actividad_trash = 'style="pointer-events: none; opacity: 0.5;"';
                    }else{
                        $btn_actividad = '';
                    }
                    
                    $contehtml .= '<tr>
                        <td>'.$no.'</td>
                        <td>'.$idRedundante.'</td>
                        <td><a href="edit.php?nik='.$row->idCliente.'"><span class="glyphicon glyphicon-user" aria-hidden="true"></span> '.$row->cliente.'</a></td> ';
                    $contehtml .= '<td>'.$row->cliente.'</td>';
                    $contehtml .= '<td>'.$row->NIT.'</td>';
                    $contehtml .= '<td>'.$row->domicilio.'</td>';
                    $contehtml .= '<td>'.$row->celular.'</td>';
                    $contehtml .= '<td>'.$fechaHora.'</td>';
                    $contehtml .= '<td style="font-size:120%; font-weight: bold; color: #000000;">'.$row->estado.'</td>';
                    $contehtml .= '<td>'.number_format($row->montoTotal, 2).'</td>';
                    $contehtml .= '<td>';

                    if(trim($estado) == 'PENDIENTE' || trim($estado) == 'ANULADO'){
                        $btn_echo = '<a type="button" class="dropdown-item" data-toggle="modal" data-target="#modalConfirmacionQr" data-id="'.$row->idVenta.'" data-estado="'.$row->estado.'" data-operacion="'.$row->nroOperacion.'" data-monto="'.$row->montoTotal.'" '.$btn_actividad.' '.$btn_actividad_trash.' data-uuid="'.$row->idVentaUnica.'"><i class="fa fa-usd"></i> Pagar</a>';
                    }elseif(trim($estado) == 'EN PROCESO'){
                        $btn_echo = '<a type="button" class="dropdown-item" data-toggle="modal" data-target="#modalConfirmacionQr" data-id="'.$row->idVenta.'" data-estado="'.$row->estado.'" data-operacion="'.$row->nroOperacion.'" data-monto="'.$row->montoTotal.'" '.$btn_actividad.' '.$btn_actividad_trash.' data-uuid="'.$row->idVentaUnica.'"><i class="fa fa-usd"></i> Verificar Pago</a>';
                    }else{
                        $btn_echo = '<a type="button" class="dropdown-item disabled"><i class="fa fa-check text-primary"></i> Pagado</a>';
                    }

                    $contehtml .= '                   
                    <div class="btn-group">
                        <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Men&uacute;
                        </button>
                        <div class="dropdown-menu">
                            '.$btn_echo.'
                            <a type="button" class="dropdown-item" title="Ver Orden de Salida" onclick="reporte_proforma('.$row->idVenta.')"><i class="fa fa-list"></i> Detalle</a>
                            <a type="button" class="dropdown-item" type="button" data-toggle="modal" data-target="#modal_anular" data-id="'.$row->idVenta.'" data-pagina="'.$pagina.'" '.$btn_actividad_trash.' '.$btn_actividad.'><i class="fa fa-trash"> </i> Eliminar</a>
                            <a type="button" class="dropdown-item" data-toggle="modal" data-target="#modalvoucher" data-id="'.$row->idVenta.'" data-pagina="'.$pagina.'"  data-estado="'.$consolidado.'" title="Subir voucher"><i class="fa fa-picture-o"></i> Subir voucher</a>
                        </div>
                    </div>';
                    
                    // $contehtml .= '&nbsp;<button type="button" class="btn site-btn" title="Ver Orden de Salida" onclick="reporte_proforma('.$row->idVenta.')"><i class="fa fa-list"></i> Detalle</button>
                    //             &nbsp;<button class="btn btn-lg btn-danger" type="button" data-toggle="modal" data-target="#modal_anular" data-id="'.$row->idVenta.'" data-pagina="'.$pagina.'" '.$btn_actividad_trash.'><i class="fa fa-trash"> </i></button>
                    //             &nbsp;<button class="btn btn-lg btn-info" type="button" data-toggle="modal" data-target="#modalvoucher" data-id="'.$row->idVenta.'" data-pagina="'.$pagina.'"  data-estado="'.$consolidado.'" title="Subir voucher"><i class="fa fa-picture-o"></i> Subir voucher</button>';
                    $contehtml .= '</td>
                    </tr>
                      ';
                    $no++;
                }
        $statu = 1;
    }else{
        $contehtml = '';
        $statu = 0;
    }
    echo json_encode(array('status'=>$statu,'contehtml'=>$contehtml,'data'=>$contenido),true);
?>