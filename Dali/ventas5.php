<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<p>  <br>
  <?
  echo "$Id_Cliente";
  echo "$Id_Receta";
  ?>
<?php require_once('Connections/dali.php'); 
$result = mysql_query("SELECT * FROM TRecetas Where Id_Receta='$Id_Receta'", $dali);
$result2 = mysql_query("SELECT * FROM TClientes Where Id_Cliente='$Id_Cliente'", $dali);
if ($row = mysql_fetch_array($result))
{
 echo "".$row["Nombre_Receta"]."";
}
if ($row2 = mysql_fetch_array($result2))
{
 echo "".$row2["Razon_Social"]."";
}

?>

</body>
</html>
