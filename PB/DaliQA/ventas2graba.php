<?
session_start();
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
else
{
require_once('Connections/dali.php');
$resultIn = mysql_db_query($database_dali, "SELECT * FROM TIndices", $dali);
if ($rowIn = mysql_fetch_array($resultIn))
{
	$Pedido = $rowIn["Indice"];
}
//************************************************************************
//INICIO Ingreso de Registro al Historico y Actualizacion de Saldos.
//Recetas
//************************************************************************
foreach($itemsEnCesta as $k => $v)
{
	$Hora =  (date("H:i"));
	$Fecha = (date("Y-m-d"));				
	$result2 = mysql_db_query($database_dali, "SELECT * FROM TRecetas WHERE Id_Receta='$k'", $dali);
	if ($row2 = mysql_fetch_array($result2))
	{
//		$sql="INSERT INTO THist (Cliente, Cantidad, Valor, Servicio, Fecha, Hora, Atendidox, Pedido) VALUES ('$Id_Cliente', '$v', '".$row2["Valor"]."', '".$row2["Nombre_Receta"]."', '$Fecha', '$Hora', '".$SESSION["Usuario"]."', $Pedido)"; 
		$sql="INSERT INTO THist (Cliente, Cantidad, Valor, Servicio, Fecha, Hora, Atendidox, Pedido, Cond_Venta, Lugar_Entrega) VALUES ('$Id_Cliente', '$v', '".$row2["Valor"]."', '".$row2["Nombre_Receta"]."', '$Fecha', '$Hora', '".$SESSION["Usuario"]."', $Pedido, '$Cond_Venta', '$Lugar_Entrega')"; 
		$result=mysql_db_query($database_dali, $sql, $dali); 
		if(mysql_affected_rows($dali))
		{

			// Actualización de Saldos
			$result4 = mysql_db_query($database_dali, "SELECT * FROM TGramajes WHERE Receta='$k'", $dali);
			if ($row4 = mysql_fetch_array($result4))
			{
				do
				{
					$result5 = mysql_db_query($database_dali, "SELECT * FROM TMprimas WHERE Id_Mprima='".$row4["Mprima"]."'", $dali);
					if ($row5 = mysql_fetch_array($result5))
					{
						$Stock_Final = '0';
						$Saldo_Inicial= $row5["Saldo"];
						$Inicial = $row5["Stock"];
						$Vendido = $v;
						$Acumulado = $v + $row5["Venta"];						
						$Stock_Final = $Saldo_Inicial - $Vendido;
						echo ' MateriaPrima: '.$row4["Mprima"].''; 
						echo ' Stock: '.$row5["Stock"].'';
						echo ' Venta: '.$row5["Venta"].'';
						echo ' Venta_Actual: '.$Vendido.'';
						echo ' Saldo: '.$row5["Saldo"].'';
						echo ' Saldo_Actual: '.$Stock_Final.'<br>';
						$sqlx="UPDATE TMprimas SET Venta='$Acumulado', Saldo='$Stock_Final' WHERE Id_Mprima='".$row4["Mprima"]."'";
						$result3=mysql_db_query($database_dali, $sqlx, $dali);
					}
				}
			while ($row4 = mysql_fetch_array($result4));
			}
		// Fin de Actualización de Saldos
		$sql3="UPDATE TClientes SET Compra_Dia='$Fecha' WHERE Id_Cliente=$Id_Cliente";	
		$result3=mysql_db_query($database_dali, $sql3, $dali); 
		}
		else 
		{
			echo 'Mal Grabado';
		}
	}
}
//FIN Ingreso de Registro al Historico y Actualizacion de Saldos.
//Recetas

//************************************************************************
//INICIO Ingreso de Registro al Historico y Actualizacion de Saldos.
//Materias Primas
//************************************************************************
foreach($itemsEnCesta1 as $q => $v)
{
$Hora =  (date("H:i"));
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
//		$sql="INSERT INTO THist (Cliente, Cantidad, Valor, Servicio, Fecha, Hora, Atendidox, Pedido) VALUES ('$Id_Cliente', '$v', '".$row3["Valor"]."', '".$row3["Nombre_Mprima"]."', '$Fecha', '$Hora', '".$SESSION["Usuario"]."', $Pedido)"; 
		$sql="INSERT INTO THist (Cliente, Cantidad, Valor, Servicio, Fecha, Hora, Atendidox, Pedido, Cond_Venta, Lugar_Entrega) VALUES ('$Id_Cliente', '$v', '".$row3["Valor"]."', 'Agregado ".$row3["Nombre_Mprima"]."', '$Fecha', '$Hora', '".$SESSION["Usuario"]."', $Pedido, '$Cond_Venta', '$Lugar_Entrega')"; 
		$result=mysql_db_query($database_dali, $sql, $dali); 
		if(mysql_affected_rows($dali))
		{
			echo 'b';
		// Actualización de Saldos

						$Stock_Finalq = '0';
						$Inicialq = $row3["Stock"];
						$Vendidoq = $v;
						$Acumuladoq = $v + $row3["Venta"];						
						$Stock_Finalq = $Inicialq - $Acumuladoq;
						$sqly="UPDATE TMprimas SET Venta='$Acumuladoq', Saldo='$Stock_Finalq' WHERE Id_Mprima='$q'";
						$result3=mysql_db_query($database_dali, $sqly, $dali);

		// Fin de Actualización de Saldos
			
		}
		else 
		{
			echo 'Mal Grabado';
		}
	}
}
//FIN Ingreso de Registro al Historico y Actualizacion de Saldos.
//Recetas

//************************************************************************
//INICIO Ingreso de Registro al Historico y Actualizacion de Saldos.
//Articulos
//************************************************************************
foreach($itemsEnCesta2 as $c => $v)
{
$Hora =  (date("H:i"));
	$result4 = mysql_db_query($database_dali, "SELECT * FROM TArticulos WHERE Id_Articulo='$c'", $dali);
	if ($row4 = mysql_fetch_array($result4))
	{ 	
		if ($v < '0')
		{
			$Precio =  '0';
		}
		else
		{
			$Precio =  ''.$row4["Valor"].'';
		}
//		$sql="INSERT INTO THist (Cliente, Cantidad, Valor, Servicio, Fecha, Hora, Atendidox, Pedido) VALUES ('$Id_Cliente', '$v', '".$row4["Valor"]."', '".$row4["Descripcion"]."', '$Fecha', '$Hora', '".$SESSION["Usuario"]."', $Pedido)"; 
		$sql="INSERT INTO THist (Cliente, Cantidad, Valor, Servicio, Fecha, Hora, Atendidox, Pedido, Cond_Venta, Lugar_Entrega) VALUES ('$Id_Cliente', '$v', '".$row4["Valor"]."', '".$row4["Descripcion"]."', '$Fecha', '$Hora', '".$SESSION["Usuario"]."', $Pedido, '$Cond_Venta', '$Lugar_Entrega')"; 
		$result=mysql_db_query($database_dali, $sql, $dali); 
		if(mysql_affected_rows($dali))
		{
		// Actualización de Saldos
						$Stock_Finalc = '0';
						$Inicialc = $row4["Saldo"];
						$Vendidoc = $v;
						$Stock_Finalc = $Inicialc - $Vendidoc;
						$sqly="UPDATE TArticulos SET Saldo='$Stock_Finalc' WHERE Id_Articulo='$c'";
						$result3=mysql_db_query($database_dali, $sqly, $dali);
		// Fin de Actualización de Saldos
		}
		else 
		{
			echo 'Mal Grabado';
		}
	}
}
//FIN Ingreso de Registro al Historico y Actualizacion de Saldos.
//Articulos

//************************************************************************
// ACTUALIZACION DE TABLA INDICE Y LIMPIA TABLA DE PASO DE PEDIDOS
//************************************************************************

$resultI = mysql_db_query($database_dali, "SELECT * FROM TIndices", $dali);
if ($rowI = mysql_fetch_array($resultI))
{
$Indicador = $rowI["Indice"] + 1;
}
$sql2 = "UPDATE TIndices SET Indice='$Indicador'";
$result2 = mysql_db_query($database_dali, $sql2, $dali);
session_start(); 
session_unregister('itemsEnCesta');
session_unregister('itemsEnCesta1');
session_unregister('itemsEnCesta2');
$sql8 = "TRUNCATE TABLE TPaso";
$result8 = mysql_query($sql8, $dali);
header("location:right.php");
}
?>