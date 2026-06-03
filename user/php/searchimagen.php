<?php 
if(isset($_POST['idventa'])){
    $idventa = intval($_POST['idventa']);
    $htmlimag = '';
    $directorio = "recibo/".$idventa.'/';
    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }else{
    }
    $directorio_foto=dir($directorio);
    $lista_archivos = array();
    while ($archivo = $directorio_foto->read()) {
        if(strlen($archivo)>2){
            $lista_archivos[] = 'php/'.$directorio.$archivo;
        }
    }
    $time=time();
    foreach ($lista_archivos as $key) {
        $htmlimag = '<img src="'.$key.'?r='.$time.'" class="d-block w-100 img-fluid imagen-prod" alt="Responsive image" style="display:block; margin:auto;" tittle="'.$key.'">';
    }
}else{
    $htmlimag = '';
}
echo json_encode(array('confirma'=>1,'htmlimag'=>$htmlimag),true);
?>