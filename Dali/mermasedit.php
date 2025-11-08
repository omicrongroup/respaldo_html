<? 
session_start(); 
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
	if ($SESSION["Nivel"] == 2)
	{
	header("location: noautorizado.php");
	}
	else
	{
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
          <td><div align="center" class="Estilos2">Creacion - Modificacion de Mermas de Articulos </div></td>
        </tr>
      </table>
	  <p>&nbsp;</p>
      <?php
require_once('Connections/dali.php');
$result = mysql_query("SELECT TMermas.Cantidad, TMermas.Fecha, TMermas.Observacion, TMprimas.Nombre_Mprima FROM TMermas INNER JOIN TMprimas ON TMermas.Id_Merma = TMprimas.Id_Mprima Where Id_Merma='$Id_Merma'", $dali);
$result2 = mysql_query("SELECT * FROM TMprimas ORDER BY Nombre_Mprima", $dali);
if ($row = mysql_fetch_array($result))
{
	echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
		?>
		<form action="mermasupdate.php" method="POST" name="form1">
				  <input name="Tipo" type="hidden" value="Modificado">
		<?	
	echo "<tr class='Estilos4'> <td>Materia Prima</td> <td>
        ".$row["Nombre_Mprima"]."</td></tr>";	
	echo "<tr class='Estilos4'> <td>Cantidad</td> <td>
        <input type='text' name='Cantidad' value='".$row["Cantidad"]."'></td></tr>";	
	echo "<tr class='Estilos4'> <td>Fecha</td> <td>
        <input type='text' name='Fecha' value='".$row["Fecha"]."'></td></tr>";	
	echo "<tr class='Estilos4'> <td>Observacion</td> <td>
        <input type='text' name='Observacion' value='".$row["Observacion"]."'></td></tr>";			
	echo "<input name='Id_Merma' type='hidden' value='".$row["Id_Merma"]."'>";
	echo "<td colspan='2'><div align='center' class='texto1'><b>"?>
		<p align="center"><a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image5','','/Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)"><img src="/Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image5" width="135" height="36" border="0"></a> <a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image4','','/Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="/Imagenes/Htmls/Volver_r1_c2.gif" name="Image4" width="135" height="36" border="0"></a></p> 
		<? "</b></td> \n";	
	echo "</tr> \n";
			echo "</table style='margin-left: 50'" ?> </form> <? "</table> ";
}
else
{
if ($Tipo == 'Nuevo')
{
//$result = mysql_db_query($database_dali, "SELECT * FROM TMprimas WHERE Id_Mprima='$Id_Merma'");
$result4 = mysql_query("SELECT TMermas.Cantidad, TMermas.Fecha, TMermas.Observacion, TMprimas.Nombre_Mprima FROM TMermas INNER JOIN TMprimas ON TMermas.Id_Merma = TMprimas.Id_Mprima Where Id_Merma='$Id_Merma'", $dali);
//$result = mysql_db_query($database_dali, "SELECT TMermas.Id_Merma, TMprimas.Nombre_Mprima FROM TMermas INNER JOIN TMprimas ON TMermas.Id_Merma = TMprimas.Id_Mprima Where TMermas.Id_Merma='$Id_Merma'", $dali);
if ($row4 = mysql_fetch_array($result4))
{	
	echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
		?>
		<form action="mermasupdate.php" method="POST" name="form1">
				  <input name="Tipo" type="hidden" value="Nuevo">
		<?	
	echo "<tr> \n";
	echo "<tr class='Estilos4'> <td>Materia Prima</td> <td>";

        echo "".$row4["Nombre_Mprima"]."</td></tr>";
	echo "<tr class='Estilos4'> <td>Cantidad</td> <td>
        <input type='text' name='Cantidad' value='".$row["Cantidad"]."'></td></tr>";	
	echo "<tr class='Estilos4'> <td>Fecha</td> <td>
        <input type='text' name='Fecha' value='".$row["Fecha"]."'></td></tr>";	
	echo "<tr class='Estilos4'> <td>Observacion</td> <td>
        <textarea size='50' name='Observacion' value='".$row["Observacion"]."'></textarea></td></tr>";	
	echo "<input name='Id_Merma' type='hidden' value='".$Id_Merma."'>";		
	echo "<td colspan='2'><div align='center' class='texto1'><b>"?><p align="center"><a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image51','','/Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)"><img src="/Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image51" width="135" height="36" border="0" id="Image51"></a> <a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image41','','/Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="/Imagenes/Htmls/Volver_r1_c2.gif" name="Image41" width="135" height="36" border="0" id="Image41"></a></p> 
		<? "</b></td> \n";	
	echo "</tr> \n";
			echo "</table style='margin-left: 50'" ?> </form> <? "</table> ";
			}
			else
			{
			echo "todo mal";}
}
else
{
	echo "<div align='center'><span class='textoAlert'>¡ No Existen Mermas !</span>";
}
}
?>
      <p><br>
    </p></td>
  </tr>
</table>
<p> 
<p>&nbsp;</p>

<p>&nbsp;</p>
<?
}
?>
<script language="JavaScript">

function Enviar()
{
	msgResto = ValidaResto();
	if (msgResto != "")
	{
		alert("Faltan los siguiente datos :  " + msgResto);
	}
	else 
	{
		document.form1.submit();
	}
}

function ValidaResto()
{
	Mensaje = new String ("");

return Mensaje;

}
</script>
<body bgcolor="#000099" link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF">