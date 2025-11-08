<?php
  ini_set('display_errors', 0);
  ini_set('display_startup_errors', 0);
  error_reporting(E_ALL);
require_once('pdf/class.ezpdf.php');
$pdf = new Cezpdf('letter');
$pdf->selectFont('pdf/fonts/courier.afm');
$pdf->ezSetCmMargins(1,1,1.5,1.5);
$conexion = mysqli_connect('192.168.1.80:3306','pb','pb#2021','PB');
 $queEmp = "SELECT R.pbrider_rut, R.pbrider_nombres, R.pbrider_apellidos, R.pbrider_fnac, R.pbrider_mail, 
            R.pbrider_direccion, C.pbcomuna_descripcion, RG.pbregion_descripcion, R.pbrider_telefono,
            S.pbsangre_descripcion, R.pbrider_contacto_telefono_1, R.pbrider_contacto_nombre_1, 
            R.pbrider_contacto_telefono_2, R.pbrider_contacto_nombre_2, 
            R.pbrider_alergia, R.pbrider_medicamento, 
            R.pbrider_documento_rider, R.pbrider_documento_bike  
            FROM PBRIDER R
            INNER JOIN PBCOMUNA AS C ON R.pbrider_comuna_id = C.pbcomuna_id
            INNER JOIN PBREGION AS RG ON C.pbregion_id = RG.pbregion_id 
            INNER JOIN PBSANGRE AS S ON R.pbrider_gruposanguineo = S.pbsangre_id";
//$queEmp = "SELECT * FROM PBRIDER";
$resEmp = mysqli_query($conexion,$queEmp) or die(mysqli_error());
$totEmp = mysqli_num_rows($resEmp);

$ixx = 0;
while($datatmp = mysqli_fetch_assoc($resEmp)) { 
	$ixx = $ixx+1;
	$data[] = array_merge($datatmp, array('num'=>$ixx));
}
$titles = array(
				'R.pbrider_rut'=>'<b>Rut</b>',
				'R.pbrider_nombres'=>'<b>Nombres</b>',
				'R.pbrider_apellidos'=>'<b>Apellidos</b>',
				'R.pbrider_telefono'=>'<b>Teléfono</b>'
				);
$options = array(
				'shadeCol'=>array(0.9,0.9,0.9),
				'xOrientation'=>'center',
				'width'=>500
			);
/*
$txttit = "<b>INFORME DE CLIENTES</b>\n";
$txttit.= "PARA EL PROFE DUQUE \n";
 * /
 */
/*
$pdf->ezText($txttit, 12);
$pdf->ezTable($data, $titles, '', $options);
$pdf->ezText("\n\n\n", 10);
$pdf->ezText("<b>Fecha:</b> ".date("d/m/Y"), 10);
$pdf->ezText("<b>Hora:</b> ".date("H:i:s")."\n\n", 10);
$pdf->ezStream();*/
?>