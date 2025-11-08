<?php
session_start(); 
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
else
{ 
?> 
<html>
<head>
<title>Comercial Dalí Limitada.</title>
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
<div align="center">
  <table width="400" border="1" cellpadding="0" cellspacing="0" bordercolor="#DA0000">
    <tr>
      <td class="Estilos2"><div align="center">Bienvenido <?php echo $_SESSION["Nombre"];?> 
              <?php echo $_SESSION["Apellido"];?><br>
              Por favor, selecciona una opción del menú;.</div></td>
    </tr>
  </table>
</div>
</body>
</html>
<?php
}
?>