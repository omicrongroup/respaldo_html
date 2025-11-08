<?php
//set it to writable location, a place for temp generated PNG files
$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
//echo $PNG_TEMP_DIR;
//html PNG location prefix
$PNG_WEB_DIR = 'temp/';

include "phpqrcode/qrlib.php";    
include("funciones.php");
$conn = Conectar();
//ofcourse we need rights to create temp dir
if (!file_exists($PNG_TEMP_DIR))
    mkdir($PNG_TEMP_DIR);
//Inicio de Consulta
$sql= 'SELECT pbrider_rut, pbrider_nombres, pbrider_apellidos FROM PBRIDER ORDER BY 2,3';
                        $rs = mysqli_query($conn,$sql);   
                          while($row=mysqli_fetch_array($rs))
                          {
                            $pbrider_rut = $row["pbrider_rut"];
                            $pbrider_nombres = $row["pbrider_nombres"];
                            $pbrider_apellidos = $row["pbrider_apellidos"];
                        
$filename1 = $PNG_TEMP_DIR.$pbrider_rut.'.png';

echo 'Rider :'.$pbrider_rut.' - '.$pbrider_nombres.' '.$pbrider_apellidos;
echo"<BR>";

$matrixPointSize = 3.5;
$errorCorrectionLevel = 'L';

//$filename1 = $PNG_TEMP_DIR.'test'.md5($_REQUEST['data'].'|'.$errorCorrectionLevel.'|'.$matrixPointSize).'.png';

QRcode::png('http://omicrongroup.ddns.net/PB/ficharider.php?id_rider='.$pbrider_rut, $filename1, $errorCorrectionLevel, $matrixPointSize, 2); 
echo '<img src="images/PB_logo.png" />'; 
echo '<img src="'.$PNG_WEB_DIR.basename($filename1).'" /><hr/>'; 
}
?>