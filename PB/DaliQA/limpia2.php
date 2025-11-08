<?
session_start(); 
session_unregister('itemsEnCesta');
session_unregister('itemsEnCesta1');
session_unregister('itemsEnCesta2');
header("location:ventas3.php?Id_Cliente=$Id_Cliente");
?>
