<?php 
session_start(); 
error_reporting(E_ALL);
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
	if ($_SESSION["Nivel"] == 2)
	{
	header("location: noautorizado.php");
	}
	else
	{
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Resumen_Diario_$Fecha_Informe.xls"); 
?> 
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}
//-->
</script>
<body link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><br>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
          <td><div align="center"><strong>Resumen de Ventas del dia</strong> <?php echo "$Fecha_Informe"; ?> </div></td>
        </tr>
      </table>
      <?php
require_once('Connections/dali.php');
$sql="SELECT Servicio, Count(*) as numero_pizas FROM Thist WHERE Fecha='$Fecha_Informe' GROUP BY Servicio";
$result = mysqli_query($conn,$sql);
if ($row = mysqli_fetch_array($result))
{
	echo "<table width='90%' border = '1' align='center' cellspacing='1' bordercolor='#DA0000'> \n";
	echo "<tr> \n";
	echo "<td><div align='center'>Servicio</td> \n";
	echo "<td><div align='center'>Cantidad</td> \n";
	echo "</tr> \n";
	do
		{
			echo "<tr> \n";
			echo "<td><div align='center'>".$row["Servicio"]."</td> \n";			
			echo "<td><div align='center'>".$row["numero_pizas"]."</td>\n";
			echo "</tr> \n";
		}
	while ($row = mysqli_fetch_array($result));
			echo "</table style='margin-left: 50' </table> ";
			 ?> </form> <?php
		}
else
{
	echo "<div align='center'>¡ No Existen Ventas !";
}
?>
<?php
//
?>
      <p>&nbsp;</p>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
          <td><div align="center"><strong>Tipos de Pago del dia </strong><?php echo "$Fecha_Informe"; ?> </div></td>
        </tr>
      </table>
<?php
$sql2="SELECT Cond_Venta, Sum(Valor) as suma_pedidos FROM THist WHERE Fecha='$Fecha_Informe' GROUP BY Cond_Venta";
$result2 = mysqli_query($conn,$sql2);
if ($row2 = mysqli_fetch_array($result2))
{
	echo "<table width='90%' border = '1' align='center' cellspacing='1' bordercolor='#DA0000'> \n";
	echo "<tr> \n";
	echo "<td><div align='center'>Cheque</td> \n";
	echo "<td><div align='center'>Efectivo</td> \n";
	echo "<td><div align='center'>Tarjeta</td> \n";
	echo "</tr> \n";
	echo "<tr> \n";
	do
		{
			echo "<td><div align='center'>".$row2["suma_pedidos"]."</td> \n";			
		}
	while ($row2 = mysql_fetch_array($result2));
			echo "</table style='margin-left: 50' </table> ";
			 ?> </form> <?php			echo "</tr> \n";
		}
else
{
	echo "<div align='center'>¡ No Existen Ventas !</span>";
}
//
}
?>
</head>