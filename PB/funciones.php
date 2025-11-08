<?php
function Conectar()
{
	if(!($conn = mysqli_connect('192.168.1.80:3306','pb','Pbiker2021#','PB')))
	{
		exit();
	}
	return $conn;
}

function Fechas()
{
	date_default_timezone_set('America/Santiago');
	$varFechas=date('d-m-Y');
	return $varFechas;
}

function verifica($caja_rut){
	$cont=2;
	$suma=0;
	$largo=strlen($caja_rut);
	for($i=$largo;$i>0;$i--){
		$suma=$suma + (substr($caja_rut,$i-1,1)*$cont);
		$cont=$cont+1;
		if($cont==8){$cont=2;}
	}
	$Digito=11-($suma%11);
	if ($Digito==10) { $Digito="K"; }
	if ($Digito==11) { $Digito="0"; }
	return $Digito;
}
?>
