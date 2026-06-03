<?php
    include_once "../../conexion2.php";
    $pagLink = ''; $contenido = null; $total_records = 0;
    if(isset($_POST['pag']) && isset($_POST['num'])){
        $pagina = intval($_POST['pag']);
        $limit = intval($_POST['num']);
        $start = ($pagina - 1) * $limit;

        $sqlT = $base_de_datos->prepare("SELECT * FROM tblVariablesMaestro;");
	$sqlT->execute();
	$rowT = $sqlT->fetchAll(PDO::FETCH_OBJ);
	$tieT = $rowT[0]->{'idTiendaEcommerce'};

        $sentencia = $base_de_datos->query("SELECT COUNT(tbp.idProducto) as total FROM tblProductos tbp WHERE tbp.visibleEnCatalogo = 'SI' AND tbp.conFoto = 'SI' AND tbp.existenciaT$tieT > 0 ;");
        $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);

        $pagLink = '<div class="padre">';
                $vista = 10;
                foreach ($contenido as $row){
                    $total_records = $row->total;
                }
                $total_pages = ceil($total_records / $limit);
                $anterior = $pagina-1;
                $siguient = $pagina+1;

                // $pagLink .= "<nav><ul class='pagination'>";
                $pagLink .= "<nav><ul class='pagination' style='display: block !important;'>";

                if ($pagina >1){
                        $habilitad1 = 'active';
                        $pagLink .= "<button class='btn btn-sm btn-main' onclick='listar_productos($limit,1,0)'>Inicio</button>&nbsp;<button class='btn btn-sm btn-main' onclick='listar_productos($limit,".$anterior.",0)'>Antes</button>&nbsp;";
                }else{
                        $habilitad1 = 'disabled';
                        $pagLink .= "<button class='btn btn-sm btn-main' onclick='listar_productos($limit,1,0)' $habilitad1>Inicio</button>&nbsp;<button class='btn btn-sm btn-main' $habilitad1>Antes</button>&nbsp;";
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
                                $pagLink .= "<button class='btn btn-sm selectpagi' onclick='listar_productos($limit,".$i.",0)'>".$i."</button>&nbsp;";
                        } else{
                                $pagLink .= "<button class='btn btn-sm btn-default' onclick='listar_productos($limit,".$i.",0)'>".$i."</button>&nbsp;";
                        }   
                }
                if($total_pages > $vista && $sw_boton){
                        $pagLink .= "...<button class='btn btn-sm btn-default' onclick='listar_productos($limit,".$total_pages.",0)'>".$total_pages."</button>&nbsp;";
                }
                if ($pagina < $total_pages) {
                        $habilitad2 = 'active';
                        $pagLink .= "<button class='btn btn-sm btn-main' onclick='listar_productos($limit,".$siguient.",0)' >Siguiente</button>&nbsp;<button class='btn btn-sm btn-main' onclick='listar_productos($limit,".$total_pages.",0)'>Ultimo</button>";
                }else{
                        $habilitad2 = 'disabled';
                        $pagLink .= "<button class='btn btn-sm btn-main' $habilitad2>Siguiente</button>&nbsp;<button class='btn btn-sm btn-main' onclick='listar_productos($limit,".$total_pages.",0)' $habilitad2>Ultimo</button>";
                }                
                $pagLink .="</ul></nav>";

        $statu = 1;
    }else{
        $pagLink = '';
        $statu = 0;
    }
    echo json_encode(array('status'=>$statu,'contehtml'=>$pagLink,'data'=>$contenido),true);
?>