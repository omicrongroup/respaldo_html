<?php
session_start();
?>
<html>
<head>
<title>Documento sin </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
body {
	background-color: #000000;
}
-->
</style>
<link href="css/Estilos1.css" rel="stylesheet" type="text/css">
</head>
<body>
<? require_once('Connections/dali.php');
	echo '<table width="100%"  border="1" cellspacing="0" bordercolor="#DA0000">
  	<tr>
    <td class="Estilos2"><div align="center">Sistema de Ventas</div></td>
	</tr>
	<tr>
    <td>';
	?>
	<form name=form1 action='ventas5.php'>
    <br>
	<?php 
		$Fecha_Compra = (date("d-m-Y"));
		$result2 = mysql_db_query($database_dali, "SELECT * FROM TClientes Where Id_Cliente='$Id_Cliente'", $dali);
		if ($row2 = mysql_fetch_array($result2))
		{		  		  
			echo '<table width="100%"  border="1" cellspacing="1" bordercolor="#DA0000"> <tr>';
	echo "<td>
		  <div align='left' class='Estilos4'>Cliente....: ".$row2["Razon_Social"]." \n";
	echo "<div align='left' class='Estilos4'>Direccion..: ".$row2["Direccion"]." \n";
	echo "<div align='left' class='Estilos4'>Telefono...: ".$row2["Telefono"]." \n";
	echo "<div align='left' class='Estilos4'>Ult.Compra.: ".$row2["Compra_Dia"]."/".$row2["Compra_Mes"]."/".$row2["Compra_Ano"]."</td> \n";
		}
		?>
</form>
		</td>
		</tr>
		<? 

if ($Id_Cliente <> "")
{
	//Se Inicia Segunda Parte..... 
	?>
	<form name=form1 action="ventas6.php" method="post">
	<input name="Id_Cliente" type="hidden" value="<?="$Id_Cliente"?>">
	<?
	$result1 = mysql_db_query($database_dali, "SELECT * FROM TRecetas", $dali); 
	echo '<table width="100%"  border="0" cellpadding="0" cellspacing="0">
	<tr>
    <td><p><br>
    </p>      
    <table width="90%"  border="1" align="center" cellspacing="0" bordercolor="#DA0000">
	<tr>
    <td width="50%" class="Estilos4" align="center">Seleccione Receta : </td> 
	</tr>';
	echo "
	<tr>
	<td class='titulo3' align='center'>
	<select name='item'>";
	echo "<option value='9'selected>Seleccione Receta....</option>";
	while ($row1=mysql_fetch_array($result1))
	{
		echo " <option value=\"".$row1['Id_Receta']."\">".$row1['Nombre_Receta']." </option> ";
	}
	echo "</select>";
	echo'
	<input type="submit" name="Submit2" value="Aceptar">
	</tr>'; 

	echo' </td>
	</tr>
	</table>'; 
	?>
	<p></p>
<? } //Cliente Distindo de Cero
else
{ 
	header("location: ventas.php"); 
}
?> </form>
</body>
</html>
