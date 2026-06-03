<?php 
include_once "../../conexion2.php";
if(isset($_POST['id'])){
    $id = intval($_POST['id']);

    $sentencia = $base_de_datos->query("SELECT * FROM tblProductos WHERE idProducto = $id;");
    $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
    $fotos = '';
    foreach ($contenido as $row){
      $fotos = $row->fotosExistentes;
    }
    $carrusel = "";
    $time = time();
    $vec = explode('|', $fotos);
    $longitud = sizeof($vec);
    $carrusel .= '<div class="item">
            <div class="row">';
        $no = 0;

                    $carrusel .= ' <div id="carouselExampleSlidesOnly" class="col-sm-12 text-center carousel slide" data-bs-ride="carousel">
                                            <ol class="carousel-indicators">';
                                        $estados_ol = 'class="active"'; 
                                        // <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                        for ($i=0; $i < $longitud; $i++) {
                                                $carrusel .= '<button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="'.$i.'" '.$estados_ol.' aria-current="true" aria-label="Slide '.$i.'"></button>';
                                                $estados_ol = '';
                                        }
                                $carrusel .= ' </ol>
                                    <div class="carousel-inner">';
                                        $estados = 'active';
                                        for ($i=0; $i < sizeof($vec); $i++) {
                                            $img = trim($vec[$i]);
                                            $carrusel .= ' <div class="carousel-item '.$estados.'">
                                                            <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/'.$img.'?r='.$time.'" onerror="this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\'" class="d-block w-100 img-fluid imagen-prod" alt="Responsive image" style="display:block; margin:auto;" tittle="'.$img.'">
                                                        </div>';
                                            $estados = '';
                                        }
                        $carrusel .= ' </div>
                                    <button class="carousel-control-prev" type="button" style="border-color: transparent;" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Ant.</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" style="border-color: transparent;" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Sig.</span>
                                    </button>
                                </div>
            </div>
    </div>';
}else{
    $carrusel .= '<div class="item">
    <div class="row">
                            <div class="col-lg-12">
                              <div class="listing-item">
                                <div class="left-image" id="logo-contenedor">
                                  <a href="#"><img src="../assets/images/no-record.png" class="img-fluid" style="width: 80%; display:block; margin:auto;" alt=""></a>
                                </div>
                                <div class="right-content align-self-center">
                                  <a href="#"><h4>NO EXISTEN REGISTROS</h4></a>
                                </div>
                              </div>
                            </div>
    </div>
</div>';
}
echo json_encode(array('confirma'=>1,'carrusel'=>$carrusel,'fotos'=>$fotos,'vector'=>$vec),true);
?>