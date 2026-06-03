<?php
    include "BCPCore.php";
    class BCPServices {
        var $certificatePEM = __DIR__."\CertificateSandBoxApi2.pem"; //Direccion de una ruta con permiso de escritura y lectura para el certificado este certificado, tampoco tiene que ser publico
        var $certificatePFX = __DIR__."\BCPAPI_ASWAN.pfx"; //Se recomienda que no este en un link compartido al publico
        var $passwordPFX = 'ASWAN+2024'; //colocar PASSWORD del Certificado
        var $appUserId = "ASWANBOUser10112022"; //colocar appUserId enviado en las credneciales
        var $businessCode = "0234"; //colocar BussinesCode enviado en las credneciales
        var $publicToken = "0A90CF54-853A-40EC-B864-903980EF6C6C"; //colocar Publictoken enviado en las credneciales
        var $usuario = "ASWANBO_USER"; //colocar USUARIO enviado en las credneciales
        var $passwordUsuario = 'Pa$$Bcp2021'; //colocar PASSWORD enviado en las credneciales
        var $qrV2 = 'https://apis.bcp.com.bo/OpenAPI_Qr/WebApi_Qr/api/v4/Qr';
		var $qrV3 = 'https://apis.bcp.com.bo/OpenAPI_Qr/WebApi_Qr/api/v4/Qr';
        var $buttonPay = 'https://www99.bancred.com.bo/sandbox/api/v1/Payments';
        public function ConsultQr(int $id, string $correlationId) {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "id" => $id,
                "serviceCode" => "050",
                "businessCode" => $this->businessCode,
                "publicToken" => $this->publicToken,
            );
            return ConexionApiBCP($this->qrV3.'/Consult', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
        public function GeneratedQr(float $amount, string $currency, string $gloss, $collectors, string $expiration = "0/00:00", string $correlationId) {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "currency" => $currency,
                "amount" => $amount,
                "gloss" => $gloss,
                "serviceCode" => "050",
                "enableBank" => "ALL",	//Se debe definir el banco habilitados a pagar, valor por defecto ALL			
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
            $respuesta = ConexionApiBCP($this->qrV2.'/Generated', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
            print_r($respuesta);
            // return $respuesta;
            // return ConexionApiBCP($this->qrV2.'/Generated', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
        public function ReportQrDetallado(string $begin, string $end, string $currency, string $correlationId) {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "currency" => $currency,
                "startDate" => $begin,
                "finDate" => $end,
                "serviceCode" => "050",
                "businessCode" => $this->businessCode,
                "publicToken" => $this->publicToken,
            );
            return ConexionApiBCP($this->qrV2.'/Report/Detail', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
        function ReportQrGeneral(string $begin, string $end, string $currency, string $correlationId) {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "currency" => $currency,
                "startDate" => $begin,
                "finDate" => $end,
                "serviceCode" => "050",
                "businessCode" => $this->businessCode,
                "publicToken" => $this->publicToken,
            );
            return ConexionApiBCP($this->qrV2.'/Report/General', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
        function EnlistPayment(string $idc, string $extension, float $amount, string $currency, string $gloss, string $serviceCode, string $correlationId, string $expirationDate = "", string $soliNumber = "", string $complement = "00") {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "currency" => $currency,
                "amount" => $amount,
                "gloss" => $gloss,
                "idc" => $idc,
                "complement" => $complement,
                "extension" => $extension,
                "serviceCode" => $serviceCode, // 001 Tarjeta de Debito, 002 Tarjeta de Credito y 003 Soli
                "date" => date("Ymd"),
                "hour" => date("his"),
                "businessCode" => $this->businessCode,
                "solinumber" => $soliNumber,
                "expirationDate" => $expirationDate, // Fecha de Expiracion de la tarjeta debito o credito
                "publicToken" => $this->publicToken
            );
            return ConexionApiBCP($this->buttonPay.'/Enlist', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
        public function ConfirmPayment(string $authorizationNumber, string $otp, string $correlationIdEnlist, string $serviceCode, string $correlationId) {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "authorizationNumber" => $authorizationNumber,
                "otp" => $otp,
                "correlationId" => $correlationIdEnlist,
                "date" => date("Ymd"),
                "hour" => date("his"),
                "businessCode" => $this->businessCode,
                "publicToken" => $this->publicToken
            );
            return ConexionApiBCP($this->buttonPay.'/Confirm', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
        public function ConsultPayment(string $authorizationNumber, string $opt, string $correlationIdEnlist, string $serviceCode,string $correlationId) {
            verificate($this->certificatePEM, $this->certificatePFX, $this->passwordPFX);
            $body = array(
                "appUserId" => $this->appUserId,
                "authorizationNumber" => $authorizationNumber,
                "correlationId" => $correlationIdEnlist,
                "serviceCode" => $serviceCode, // 001 Tarjeta de Debito, 002 Tarjeta de Credito y 003 Soli
                "businessCode" => $this->businessCode,
                "publicToken" => $this->publicToken
            );
            return ConexionApiBCP($this->buttonPay.'/Consult', 'POST', array(), $body, $correlationId, $this->usuario, $this->passwordUsuario, $this->certificatePEM);
        }
    }