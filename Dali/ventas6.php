<?php
session_start();
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
require_once('Connections/dali.php');
	$sql="DELETE FROM TPaso WHERE Pedido='$Pedido'"; 
	$result=mysql_db_query($database_dali, $sql, $dali); 
	if(mysql_affected_rows($dali))
	{
header("location:ventas1imprime.php?Id_Cliente=$Id_Cliente");
	}
?>