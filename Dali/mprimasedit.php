<?php 
session_start(); 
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
        $Id_Mprima = $_GET['Id_Mprima'];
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
<link href="css/Estilos1.css" rel="stylesheet" type="text/css">
<style type="text/css">
    <!--
body {
	background-color: #000000;
}
-->
</style>
<body onLoad="MM_preloadImages('Imagenes/Htmls/Aceptar_r1_c2_f2.gif','Imagenes/Htmls/Volver_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><br>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
        <tr> 
          <td><div align="center" class="Estilos2">Creación - Modificación de Materias Primas </div></td>
        </tr>
      </table>
	  <p>&nbsp;</p>
      <?php
require_once('Connections/dali.php');
$sql="SELECT * FROM TMprimas Where Id_Mprima='$Id_Mprima'";
$result = mysqli_query($conn,$sql);
if ($row = mysqli_fetch_array($result))
{
	echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
		?>
		<form action="mprimasupdate.php?Tipo=Modificado" method="POST" name="form1">
		<?php	
	echo "<tr class='Estilos4'> <td>Nombre</td> <td>
        <input type='text' name='Nombre_Mprima' value='".$row["Nombre_Mprima"]."'></td></tr>";
	echo "<input name='Id_Mprima' type='hidden' value='".$row["Id_Mprima"]."'>";
$sql1="SELECT TUnidades.Id_Unidad, TUnidades.Nombre_Unidad, TMprimas.Unidad FROM TUnidades INNER JOIN TMprimas ON TUnidades.Id_Unidad = TMprimas.Unidad Where TUnidades.Id_Unidad = ".$row["Unidad"]."";
$result1 = mysqli_query($conn,$sql1);
if ($row1 = mysqli_fetch_array($result1))
{
	echo "<tr class='Estilos4'> <td>Unidad</td> <td>";
	echo "<select name='Id_Unidad' size='1'>";
	echo " <option value=\"".$row1['Id_Unidad']."\" selected> ".$row1['Nombre_Unidad']." </option>";
        $sql2 = "SELECT * FROM TUnidades Where Id_Unidad <> ".$row["Unidad"]."";
        $result2 = mysqli_query($conn,$sql2);
        while ($row2=mysqli_fetch_array($result2))
        {
            echo " <option value=\"".$row2['Id_Unidad']."\"> ".$row2['Nombre_Unidad']." </option> ";
        }
            echo "</select></td></tr>";
        }
        echo $sql2;
	echo "<tr class='Estilos4'> <td>Stock</td> <td>
        <input type='text' name='Stock' value='".$row["Stock"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Venta</td> <td>
        <input type='text' name='Venta' value='".$row["Venta"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Saldo</td> <td>
        <input type='text' name='Saldo' value='".$row["Saldo"]."'></td></tr>";	
	echo "<tr class='Estilos4'> <td>Valor</td> <td>
        <input type='text' name='Valor' value='".$row["Valor"]."'></td></tr>";			
	echo "<td colspan='2'><div align='center' class='texto1'><b>"?>
		<p align="center"><a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image5','','Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)"><img src="Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image5" width="135" height="36" border="0"></a> <a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image4','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image4" width="135" height="36" border="0"></a></p> 
		<?php "</b></td> \n";	
	echo "</tr> \n";
			echo "</table style='margin-left: 50'" ?> </form> <?php "</table> ";
}
else
{
if ($Id_Mprima == 'Nuevo')
{
	echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
        ?>
        <form action="mprimasupdate.php?Tipo=Nuevo" method="POST" name="form1">
        <?php	
	echo "<tr> \n";
	echo "<tr class='Estilos4'> <td>Nombre Materia Prima</td> <td>
        <input type='text' name='Nombre_Mprima'></td></tr>";
	echo "<tr class='Estilos4'> <td>Unidad</td> <td>";
	echo "<select name='Id_Unidad' size='1'>";
	echo " <option value='0' selected>Seleccione Unidad........</option>";
        $sql3= ("SELECT * FROM TUnidades");
        $result3 = mysqli_query($conn,$sql3);
	while ($row3=mysqli_fetch_array($result3))
        {
            echo " <option value=\"".$row3['Id_Unidad']."\"> ".$row3['Nombre_Unidad']." </option> ";
	}
	echo "</select></td></tr>";	
	echo "<tr class='Estilos4'> <td>Stock</td> <td>
        <input type='text' name='Stock'></td></tr>";
	echo "<tr class='Estilos4'> <td>Venta</td> <td>
        <input type='text' name='Venta'></td></tr>";
	echo "<tr class='Estilos4'> <td>Saldo</td> <td>
        <input type='text' name='Saldo'></td></tr>";
	echo "<tr class='Estilos4'> <td>Valor</td> <td>
        <input type='text' name='Valor'></td></tr>";		
	echo "<td colspan='2'><div align='center' class='texto1'><b>"?><p align="center"><a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image51','','Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)"><img src="Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image51" width="135" height="36" border="0" id="Image51"></a> <a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image41','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image41" width="135" height="36" border="0" id="Image41"></a></p> 
		<?php "</b></td> \n";	
	echo "</tr> \n";
			echo "</table style='margin-left: 50'" ?> </form> <?php "</table> ";
}
else
{
	echo "<div align='center'><span class='textoAlert'>¡ No Existen Materias Primas !</span>";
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
<?php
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
	if (document.form1.Nombre_Mprima.value == "")
		{
			Mensaje +="\r - Nombre Materia Prima";
		}
	if (document.form1.Stock.value == "")
			{
				Mensaje +="\r - Stock Materia Prima ";
			}		
	if (document.form1.Venta.value == "")
			{
				Mensaje +="\r - Venta Materia Prima ";
			}		
	if (document.form1.Saldo.value == "")
			{
				Mensaje +="\r - Saldo Materia Prima ";
			} 
	if (document.form1.Valor.value == "")
			{
				Mensaje +="\r - Valor Materia Prima ";
			} 			
return Mensaje;

}
</script>
