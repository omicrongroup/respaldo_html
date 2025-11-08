<?php 
session_start(); 
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Clientes_Cero_Compras.xls");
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
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}
function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}
function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->
</script>
<body link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF" onLoad="MM_preloadImages('Imagenes/Htmls/Informes_r1_c2_f2.gif','Imagenes/Htmls/Volver_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><br>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
          <td><div align="center" class="Estilos2">Informe de Ventas Clientes sin Compras 
            </div></td>
        </tr>
      </table>
      <br>
<?php
require_once('Connections/dali.php');
$sql = "SELECT * FROM TClientes WHERE Compra_Dia='0000-00-00'";

$result = mysqli_query($conn,$sql);
//$result = mysql_db_query($database_dali, "SELECT TUsuarios.Id_Usuario, TUsuarios.Usuario, TUsuarios.Contrasena, TUsuarios.Nombre, TUsuarios.Apellido, TUsuarios.Nivel, TNiveles.Texto_Niveles FROM TUsuarios INNER JOIN TNiveles ON TUsuarios.Nivel = TNiveles.Nivel", $dali);
if ($row = mysqli_fetch_array($result))
{
?>
	<form name=form1 action='clientes.php'>
	<?php
	echo "<table width='90%' border = '1' align='center' cellspacing='1' bordercolor='#DA0000'> \n";
	echo "<tr> \n";
	echo "<td><div align='center' class='Estilos3'>Razón Social</td> \n";
	echo "<td><div align='center' class='Estilos3'>Direccion</td> \n";
	echo "<td><div align='center' class='Estilos3'>Telefono</td> \n";
	echo "<td><div align='center' class='Estilos3'>Ult.Compra</td> \n";
	echo "</tr> \n";
	do
		{
			echo "<tr> \n";
			echo "<td><div align='center' class='Estilos4'>".$row["Razon_Social"]."</td> \n";			
			echo "<td><div align='center' class='Estilos4'>".$row["Direccion"]."</td> \n";
			echo "<td><div align='center' class='Estilos4'>".$row["Telefono"]."</td>\n";
			echo "<td><div align='center' class='Estilos4'>".$row["Compra_Dia"]."</td>\n";
			echo "</tr> \n";
		}
	while ($row = mysqli_fetch_array($result));
			echo "</table style='margin-left: 50' </table> ";
			 ?> </form> <?php
		}
else
{
	echo "<div align='center'><span class='Estilos4'>¡ No Existen Clientes sin Compras!</span>";
}
?>
</td>
  </tr>
</table>
