<?php
        $sms = array();
        $formatos_permitidos = array('jpg','png','jpeg');
        if(isset($_POST) && intval($_POST['idventa'])>0){
                $idventa = intval($_POST['idventa']);
                $carpeta = 'recibo/'.$idventa.'/';
                if (!file_exists($carpeta)) { mkdir($carpeta, 0777, true);}
                set_time_limit(25);

                $imagen_no_subida = ''; $comas = '';
               //  echo $cantidad.'<br>';
                        $img = $_POST['base64'];
                        $extension = 'png';
                        // echo $img.'<br>';
                        $image_parts = explode(";base64,", $img);
                        // print_r($image_parts);
                        $image_type_aux = explode("image/", $image_parts[0]); 
                        // print_r($image_type_aux);
                        $image_type = $image_type_aux[1]; 
                        // echo '<br>'.$image_type.'<br>';   
                        $image_base64 = base64_decode($image_parts[1]); 
                                 
                        $nombrearchivo = $idventa.'.'.$image_type; 
                        // echo $nombrearchivo.'<br>';
                        if ($_POST['base64'] == !NULL && in_array($extension, $formatos_permitidos)){
                                if(file_exists($carpeta.$nombrearchivo)){
                                        unlink($carpeta.$nombrearchivo);
                                }else{}
                                if (in_array($extension, $formatos_permitidos)){
                                        // $NomImagenR=$carpeta.$nombrearchivo;
                                        $file = $carpeta.$nombrearchivo; 
                                       //  echo $file.'<br>';
                                        file_put_contents($file,$image_base64);
                                }
                        }
                $valor = 1;
                $sms[] = 'Hay datos';
        }else{
                $valor = 0;
                $sms[] = 'No hay datos';
        }
        echo json_encode(array('status'=>$valor,'aviso'=> $sms));   
?>