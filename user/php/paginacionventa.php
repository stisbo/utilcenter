<?php
    include_once "../../conexion2.php";
    $pagLink = ''; $contenido = null;
    if(isset($_POST['texto']) && isset($_POST['idcliente']) && intval($_POST['idcliente'])>0){
        $texto = trim($_POST['texto']);
        $pagina = intval($_POST['pagina']);
        $idcliente = intval($_POST['idcliente']);
        $limit = 12;
        $start = ($pagina - 1) * $limit;

        $sentencia = $base_de_datos->query("SELECT COUNT(tvem.idVenta) as total FROM tblVentasMaestro tvem, tblClientes tblcl WHERE tvem.idCliente = tblcl.idCliente AND tvem.idCliente = $idcliente AND tvem.cliente LIKE '%$texto%';");
        $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);

        $pagLink = '<div class="padre">';
                $vista = 10;
                foreach ($contenido as $row){
                    $total_records = $row->total;
                }
                $total_pages = ceil($total_records / $limit);
                $anterior = $pagina-1;
                $siguient = $pagina+1;

                $pagLink .= "<nav><ul class='pagination'>";

                if ($pagina >1){
                        $habilitad1 = 'active';
                        $pagLink .= "<button class='btn btn-sm btn-main' onclick='listar_ventas(1)'>Inicio</button>&nbsp;<button class='btn btn-sm btn-main' onclick='listar_ventas(".$anterior.")'>Antes</button>&nbsp;";
                }else{
                        $habilitad1 = 'disabled';
                        $pagLink .= "<button class='btn btn-sm btn-main' onclick='listar_ventas(1)' $habilitad1>Inicio</button>&nbsp;<button class='btn btn-sm btn-main' $habilitad1>Antes</button>&nbsp;";
                }

                if ($pagina < $vista) {
                        $pibo = 1; $top = $total_pages;
                        if ($total_pages < $vista) {
                                $top = $total_pages;
                        }else{
                                $top = $vista;
                        }
                }elseif ($pagina+$vista > $total_pages) {
                        $pibo = $total_pages-$vista;
                        $top = $total_pages;
                }else{
                        $pibo = $pagina-$vista/2; $top = $pagina+$vista/2;
                }
                $sw_boton = true;
                for ($i = $pibo; $i <= $top; $i++) {
                    if($sw_boton && $total_pages == $i){
                        $sw_boton = false;
                    }
                        if ($i == $pagina) {
                                $pagLink .= "<button class='btn btn-sm selectpagi' onclick='listar_ventas(".$i.")'>".$i."</button>&nbsp;";
                        } else{
                                $pagLink .= "<button class='btn btn-sm btn-default' onclick='listar_ventas(".$i.")'>".$i."</button>&nbsp;";
                        }   
                }
                if($total_pages > $vista && $sw_boton){
                        $pagLink .= "...<button class='btn btn-sm btn-default' onclick='listar_ventas(".$total_pages.")'>".$total_pages."</button>&nbsp;";
                }
                if ($pagina < $total_pages) {
                        $habilitad2 = 'active';
                        $pagLink .= "<button class='btn btn-sm btn-main' onclick='listar_ventas(".$siguient.")' >Siguiente</button>&nbsp;<button class='btn btn-sm btn-main' onclick='listar_ventas(".$total_pages.")'>Ultimo</button>";
                }else{
                        $habilitad2 = 'disabled';
                        $pagLink .= "<button class='btn btn-sm btn-main' $habilitad2>Siguiente</button>&nbsp;<button class='btn btn-sm btn-main' onclick='listar_ventas(".$total_pages.")' $habilitad2>Ultimo</button>";
                }                
                $pagLink .="</ul></nav>";

        $statu = 1;
    }else{
        $pagLink = '';
        $statu = 0;
    }
    echo json_encode(array('status'=>$statu,'contehtml'=>$pagLink,'data'=>$contenido),true);
?>