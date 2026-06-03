<?php
/**
 * NOTA RESPECTO AL CAMBIO DE ARCHIVO PFX
 * Eliminar el certificado PEM (BCPAPI_ASWAN.pem), para que de ese modo el script
 * cree un nuevo archivo PEM a partir del archivo PFX (BCPAPI_ASWAN.pfx) y realizar 
 * una conexion valida con el servidor del API del BANCO BCP
 */
include "BCPCore.php";
class BCPServices {
  var $certificatePEM = __DIR__ . "/BCPAPI_ASWAN.pem";
  var $certificatePFX = __DIR__ . "/BCPAPI_ASWAN.pfx";
  var $passwordPFX = 'AsW4n_!BcP_3412';
  //var $passwordPFX = 'ASWAN+2024';
  var $appUserId = "ASWANUser25012023";
  var $businessCode = "0205";
  var $publicToken = "637AC1FB-8C46-4EFB-9C15-16294F2E9304";
  var $usuario = "ASWAN_USER"; //colocar USUARIO enviado en las credneciales
  var $passwordUsuario = '8.y,u,9lg5Fp$8'; //colocar PASSWORD enviado en las credneciales
  var $qrV2 = 'https://apis.bcp.com.bo/OpenAPI_Qr/WebApi_Qr/api/v4/Qr';
  var $qrV3 = 'https://apis.bcp.com.bo/OpenAPI_Qr/WebApi_Qr/api/v4/Qr';
  var $qrV4 = 'https://sandbox.openbanking.bcp.com.bo/Web_ApiQr/api/v4/Qr';
  var $buttonPay = 'https://www99.bancred.com.bo/sandbox/api/v1/Payments';
  public function ConsultQr(int $id, string $correlationId) {
    $res = FilePfxToFilePem($this->certificatePFX, $this->passwordPFX, $this->certificatePEM);
    if($res){
      $body = array(
        "appUserId" => $this->appUserId,
        "id" => $id,
        "serviceCode" => "050",
        "businessCode" => $this->businessCode,
        "publicToken" => $this->publicToken,
      );
      return ConexionApiBCP($this->qrV3 . '/Consult', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
    }
    return ['mensaje' => 'Ocurrio un error al generar el certificado PEM'];
  }
  public function GeneratedQr(float $amount, string $currency, string $gloss, $collectors, string $expiration = "0/00:00", string $correlationId) {
    $res = FilePfxToFilePem($this->certificatePFX, $this->passwordPFX, $this->certificatePEM);
    if($res){
      $body = array(
        "appUserId" => $this->appUserId,
        "currency" => $currency,
        "amount" => $amount,
        "gloss" => $gloss,
        "serviceCode" => "050",
        "enableBank" => "ALL",  //Se debe definir el banco habilitados a pagar, valor por defecto ALL			
        "businessCode" => $this->businessCode,
        "collectors" => $collectors,
        "expiration" => $expiration, // formato dia/Hora:minuto campo obligatorio
        "publicToken" => $this->publicToken,
        "singleUse" => "true", // puede ser true segun manual
        "City" => "La Paz", // este valor puede cambiar segun lo requiera el usuario
        "BranchOffice" => "Sucursal 01", // este valor puede cambiar segun lo requiera el usuario
        "Teller" => "Caja 1", // este valor puede cambiar segun lo requiera el usuario
        "PhoneNumber" => "72525801" // este valor puede cambiar segun lo requiera el usuario
      );
      $respuesta = ConexionApiBCP($this->qrV2 . '/Generated', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
      return $respuesta;
    }
    return ['mensaje' => 'Ocurrio un problema al generar el certificado PEM'];
  }
}
