<?php

$serverName_server = 'localhost';

if(!isset($_COOKIE['user_id'])){
    header('Location:../login/logout.php');
  }else{
    $connectionInfo = array("Database"=>"webinventario_aswan", "Uid"=>"sa2", "PWD"=>"123", "CharacterSet"=>"UTF-8");
    // $connectionInfo = array("Database"=>"webinventario_aswan", "Uid"=>"saenglish", "PWD"=>"matematica123---", "CharacterSet"=>"UTF-8");
    $conectar_con=sqlsrv_connect($serverName_server,$connectionInfo);
    if ($conectar_con){
      
    }else {
      
    }
    
  }

?>