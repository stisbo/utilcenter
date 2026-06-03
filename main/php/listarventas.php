<?php
    include_once "../../conexion2.php";
    $contehtml = '';
    if(isset($_POST['texto'])){
        $texto = trim($_POST['texto']);
        $pagina = intval($_POST['pagina']);
        $limit = 12;
        $start = ($pagina - 1) * $limit;

        $sentencia = $base_de_datos->query("SELECT tvem.*,tblcl.domicilio,tblcl.celular,tblcl.razonSocial FROM tblVentasMaestro tvem, tblClientes tblcl WHERE tvem.idCliente = tblcl.idCliente AND tvem.cliente LIKE '%$texto%' ORDER BY tvem.fecha DESC offset $start ROWS FETCH NEXT $limit ROWS ONLY;");
        $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
        $contehtml .= '<div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Razon social</th>
                        <th>NIT</th>
                        <th>Domicilio</th>
                        <th>Celular</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>';
                $no = $pagina + ($pagina - 1) * $limit;;
                foreach ($contenido as $row){
                    $idRedundante = $row->idRedundante;
                    $contehtml .= '<tr>
                        <td>' . $no . '</td>
                        <td>' . $idRedundante . '</td>
                        <td><a href="edit.php?nik=' . $row->idCliente . '"><span class="glyphicon glyphicon-user" aria-hidden="true"></span> ' . $row->cliente . '</a></td> ';
                    $contehtml .= '<td>' . $row->cliente . '</td>';
                    $contehtml .= '<td>' . $row->NIT . '</td>';
                    $contehtml .= '<td>' . $row->domicilio . '</td>';
                    $contehtml .= '<td>' . $row->celular . '</td>';
                    $contehtml .= '<td>';

                    $contehtml .= '<button type="button" class="btn selectpagi" data-toggle="modal" data-target="#dataDelete" data-id="' . $row->idCliente . '" data-nombre="' . $row->cliente . '" data-razon="' . $row->razonSocial . '"  ><i class="fa fa-image" style="color:white"></i> </button>';
                    $contehtml .= '
                           
                        </td>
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