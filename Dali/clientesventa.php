<? 
session_start(); 
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
?> 

<script language="JavaScript" type="text/JavaScript">
<!--
function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->
</script>
<link href="/css/Estilos1.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
body {
	background-color: #000000;
}
-->
</style><body onLoad="MM_preloadImages('/Imagenes/Htmls/Aceptar_r1_c2_f2.gif','/Imagenes/Htmls/Volver_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><br>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
        <tr> 
          <td><div align="center" class="Estilos2">Hist&oacute;rico de Ventas  de Clientes</div></td>
        </tr>
      </table>

      <?php
require_once('Connections/dali.php');
$result = mysql_query("SELECT * FROM TClientes Where Id_Cliente='$Id_Cliente'", $dali);
if ($row = mysql_fetch_array($result))
{
	echo "<table width='600' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
		?>
		<form action="clientesupdate.php" method="POST" name="form1">
				  <input name="Tipo" type="hidden" value="Modificado">
		<?	
	echo "<p class='Estilos4Grande'>Razon Social: ".$row["Razon_Social"]."";
	echo "<p class='Estilos4'>Direccion: ".$row["Direccion"]." ; ".$row["Ciudad"]."<br>";
	echo "Telefono: ".$row["Telefono"]."<br>";
	echo "E Mail: ".$row["E_Mail"]."<br>";
	echo "Ultima Compra: ".$row["Compra_Dia"]."<br>";
	echo "Item 1: ".$row["Item1"]."<br>";
	echo "Item 2: ".$row["Item2"]."<br>";
	echo "Item 3: ".$row["Item3"]."<br>";
	echo "Item 4: ".$row["Item4"]."<br>";
	echo "Item 5: ".$row["Item5"]."<br></p>";	
	echo "<td colspan='1'><div align='center' class='texto1'><b>"?>
		<p align="center" class="Estilos2">Ventas Cliente</p> 
		<? "</b></td> \n";	
	echo "</tr> \n";
			echo "</table style='margin-left: 50'" ?> </form> <? "</table> ";

$result1 = mysql_db_query($database_dali, "SELECT * FROM THist Where Cliente='$Id_Cliente'", $dali);
if ($row1 = mysql_fetch_array($result1))
{
?>
	<form name=form1 action='clientes.php'>
	<?
	echo "<table width='90%' border = '1' align='center' cellspacing='1' bordercolor='#DA0000'> \n";
	echo "<tr> \n";
	echo "<td><div align='center' class='Estilos3'>Fecha</td> \n";
	echo "<td><div align='center' class='Estilos3'>Hora</td> \n";
	echo "<td><div align='center' class='Estilos3'>Atendido por</td> \n";
	echo "<td><div align='center' class='Estilos3'>Servicio</td> \n";
	echo "<td><div align='center' class='Estilos3'>Valor</td> \n";		
	echo "<td><div align='center' class='Estilos3'>Boleta</td> \n";	
	echo "</tr> \n";
	do
		{
			echo "<tr> \n";
			echo "<td><div align='center' class='Estilos4'>".$row1["Fecha"]."</td> \n";			
			echo "<td><div align='center' class='Estilos4'>".$row1["Hora"]."</td> \n";
			echo "<td><div align='center' class='Estilos4'>".$row1["Atendidox"]."</td> \n";			
			echo "<td><div align='center' class='Estilos4'>".$row1["Servicio"]."</td>\n";
			echo "<td><div align='center' class='Estilos4'>".$row1["Valor"]."</td>\n";
			echo "<td><div align='center' class='Estilos4'>".$row1["Pedido"]."</td>\n";			
			echo "</tr> \n";
		}
	while ($row1 = mysql_fetch_array($result1));
			echo "</table style='margin-left: 50' </table> ";
			 ?> </form> <?
		}
else
{
	echo "<div align='center'><span class='Estilos4'>¡ CLIENTE NO REGISTRA VENTAS !</span>";
}
			
}
	echo "<tr><td><div align='center' class='texto1'><b>"?>
		<p align="center"><a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image4','','/Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="/Imagenes/Htmls/Volver_r1_c2.gif" name="Image4" width="135" height="36" border="0"></a></p> 
		<? "</b></td></tr>";	
?>
</td>
  </tr>
</table>
<p> 
<p>&nbsp;</p>

<p>&nbsp;</p>

<script language="JavaScript">

</script>
<body bgcolor="#000099" link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF">