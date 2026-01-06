<?php

//SCRUIPT PARA GENERAR EL CODIGO QR PARA LA PGINA WEB
require 'vendor/autoload.php';



use Endroid\QrCode\QrCode;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin; // Para bloques redondeados
use claviska\SimpleImage;

$urlDestino = "https://lallamagrill.com";

$rutaLogoOriginal = "./assets/img/Imagen1.png";

$rutaLogoCircularTemp = "./assets/img/logo_circular.png";

$rutaQRFinal = "./assets/img/qr_con_logo.png";

try {

    $logo = new SimpleImage();
    $logo->fromFile($rutaLogoOriginal)
        ->bestFit(150, 150)
        ->toFile($rutaLogoCircularTemp);

    // 2. Generar el código QR (Sintaxis para versiones antiguas v2/v3)
    $qrCode = new QrCode($urlDestino); // Se instancia directamente
    $qrCode->setSize(400);
    $qrCode->setMargin(10);
    $qrCode->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());
    $qrCode->setEncoding('UTF-8');
    $qrCode->setLogoPath($rutaLogoCircularTemp); // Se usa setLogoPath
    $qrCode->setLogoWidth(100); // Se define el tamaño del logo así
    $qrCode->setRoundBlockSizeMode(true, \Endroid\QrCode\QrCode::ROUND_BLOCK_SIZE_MODE_MARGIN); // Sintaxis antigua para bordes redondeados
    
    
    


    $writer = new PngWriter();
    $resultado = $writer->write($qrCode);
    $resultado->saveToFile($rutaQRFinal);


    echo "<h3>¡QR generado exitosamente con la versión antigua!</h3>";
    echo '<img src="' . $rutaQRFinal . '?t=' . time() . '" alt="Código QR con Logo">';

} catch (Exception $e) {
    echo 'Error generando el QR: ' . $e->getMessage();
}

?>