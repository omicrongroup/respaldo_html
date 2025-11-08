<?
session_start();
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
else
{ 	
require_once('Connections/dali.php');
$resultI = mysql_db_query($database_dali, "SELECT Orden FROM TOrdenes", $dali);
	if ($rowI = mysql_fetch_array($resultI))
	{
	}
foreach($itemsEnCesta as $k => $v)
{
	$result2 = mysql_db_query($database_dali, "SELECT * FROM TRecetas WHERE Id_Receta='$k'", $dali);
	if ($row2 = mysql_fetch_array($result2))
	{
		$sql="INSERT INTO TPaso (Cliente, Cantidad, Valor, Tipo, Pedido) VALUES ('$Id_Cliente', '$v', '".$row2["Valor"]."', '".$row2["Nombre_Receta"]."', '".$rowI["Orden"]."')"; 
		$result=mysql_db_query($database_dali, $sql, $dali); 
		if(mysql_affected_rows($dali))
		{
			echo 'a';
		}
		else 
		{
			echo 'Mal Grabado';
		}
	}
}
foreach($itemsEnCesta1 as $q => $v)
{
	$result3 = mysql_db_query($database_dali, "SELECT * FROM TMprimas WHERE Id_Mprima='$q'", $dali);
	if ($row3 = mysql_fetch_array($result3))
	{ 	
		if ($v < '0')
		{
			$Precio =  '0';
		}
		else
		{
			$Precio =  ''.$row3["Valor"].'';
		}
		$sql="INSERT INTO TPaso (Cliente, Cantidad, Valor, Tipo, Pedido) VALUES ('$Id_Cliente', '$v',  '".$row3["Valor"]."', 'Agregado ".$row3["Nombre_Mprima"]."', '".$rowI["Orden"]."')"; 
		$result=mysql_db_query($database_dali, $sql, $dali); 
		if(mysql_affected_rows($dali))
		{
			echo 'b';
		}
		else 
		{
			echo 'Mal Grabado';
		}
	}
}

foreach($itemsEnCesta2 as $c => $v)
{
	$result7 = mysql_db_query($database_dali, "SELECT * FROM TArticulos WHERE Id_Articulo='$c'", $dali);
	if ($row7 = mysql_fetch_array($result7))
	{ 	
		if ($v < '0')
		{
			$Precio =  '0';
		}
		else
		{
			$Precio =  ''.$row7["Valor"].'';
		}
		$sql="INSERT INTO TPaso (Cliente, Cantidad, Valor, Tipo, Pedido) VALUES ('$Id_Cliente', '$v',  '".$row7["Valor"]."', '".$row7["Descripcion"]."', '".$rowI["Orden"]."')"; 
		$result=mysql_db_query($database_dali, $sql, $dali); 
		if(mysql_affected_rows($dali))
		{
			echo 'b';
		}
		else 
		{
			echo 'Mal Grabado';
		}
	}
}



session_start(); 
$Ordenes = $rowI["Orden"] + 1;
$sql2 = "UPDATE TOrdenes SET Orden='$Ordenes'";
$result2 = mysql_db_query($database_dali, $sql2, $dali);
//echo'<a href="ventas1imprime.php?Id_Cliente='.$Id_Cliente.'&Cond_Venta='.$Cond_Venta.'&Lugar_Entrega='.$Lugar_Entrega.'">Imprime</a>';
header("location:ventas1imprime.php?Id_Cliente='$Id_Cliente'&Cond_Venta=$Cond_Venta&Lugar_Entrega=$Lugar_Entrega");
}
?>