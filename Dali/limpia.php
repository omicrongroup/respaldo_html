<?
require_once('Connections/dali.php');
$sqlx = "TRUNCATE TABLE TPaso"; 
$resultx = mysql_query($sqlx, $dali);
session_start(); 
session_unregister('itemsEnCesta');
session_unregister('itemsEnCesta1');
session_unregister('itemsEnCesta2');
header("location:ventas.php");
?>
