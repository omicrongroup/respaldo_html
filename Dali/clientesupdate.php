<?php 
session_start(); 
//ini_set('display_errors', 1);
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
$Tipo = $_GET['Tipo'];
$Razon_Social = $_POST['Razon_Social'];
$Id_Cliente = $_POST['Id_Cliente'];
$Direccion = $_POST['Direccion'];
$Ciudad = $_POST['Ciudad'];
$Rut = $_POST['Rut'];
$Telefono = $_POST['Telefono'];
$E_Mail = $_POST['E_Mail'];
$Item1 = $_POST['Item1'];
$Item2 = $_POST['Item2'];
$Item3 = $_POST['Item3'];
$Item4 = $_POST['Item4'];
$Item5 = $_POST['Item5'];
$Grupo = $_POST['Grupo'];
?> 
<link href="css/Estilos1.css" rel="stylesheet" type="text/css">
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
<body bgcolor="#000000" onLoad="MM_preloadImages('Imagenes/Htmls/Volver_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
<tr>
    <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
    <tr> 
        <td>
            <div align="center" class="Estilos2">Creacion - Modificación de Clientes </div>
        </td>
    </tr>
    </table>
<?php
require_once('Connections/dali.php');
// Funcion para modificar usuario desde formulario.
if ($Tipo == 'Modificado')
{
	$sql = "UPDATE TClientes SET Razon_Social='$Razon_Social', Direccion='$Direccion', Ciudad='$Ciudad', Rut='$Rut', Telefono='$Telefono', E_Mail='$E_Mail', Item1='$Item1', Item2='$Item2', Item3='$Item3', Item4='$Item4', Item5='$Item5', Grupo='$Grupo' WHERE Id_Cliente=$Id_Cliente";
	$result = mysqli_query($conn,$sql);
	if(mysqli_affected_rows($conn))
	{
	echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
	echo "<tr>";
	echo "   <td class='Estilos4'><div align='center' class='titulo3'>Cliente Actualizado Correctamente</div></td>";
	echo " </tr>";
	echo " <tr>";
	echo "   <td class='Estilos4'><div align='center'><a href='clientes.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
	echo " </tr>";
	echo "</table>";
	}
	else 
	{
        echo "<table width='500' align='center' border='1' cellspacing='1' bordercolor='#DA0000'>";
	echo "<tr>";
	echo "   <td class='Estilos4'><div align='center' class='titulo3'>Error Actualizando el Cliente</div></td>";
	echo " </tr>";
	echo " <tr>";
	echo "   <td class='Estilos4'><div align='center'><a href='clientes.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
	echo " </tr>";
	echo "</table>";
	}
}

// Funcion para incorporar usuario desde formulario.
if ($Tipo == 'Nuevo')
$Id_Cliente = $_GET['Id_Cliente'];
{
	$sql="INSERT INTO TClientes (Razon_Social, Direccion, Ciudad, Rut, Telefono, E_Mail, Item1, Item2, Item3, Item4, Item5, Grupo) VALUES ('$Razon_Social', '$Direccion', '$Ciudad', '$Rut', '$Telefono', '$E_Mail', '$Item1', '$Item2', '$Item3', '$Item4', '$Item5', '$Grupo')"; 
	$result=mysqli_query($conn,$sql); 
	if(mysqli_affected_rows($conn))
	{
            header("location:ventasbusca.php?Busca=".$Razon_Social."&Campo=Razon_Social");
	}
	else
	{
            header("location:ventasbusca.php?Busca=".$Razon_Social."&Campo=Razon_Social");
	}
}
// Funcion para eliminar usuario desde formulario.
if ($_SESSION["Nivel"] == 1)
{
    if ($Tipo == 'Borra')
    {
        $Id_Cliente = $_GET['Id_Cliente'];
	$sql="DELETE FROM TClientes WHERE Id_Cliente=$Id_Cliente"; 
	$result=mysqli_query($conn,$sql); 
	if(mysqli_affected_rows($conn))
	{
            echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
            echo "<tr>";
            echo "   <td class='Estilos4'><div align='center' class='titulo3'>Cliente Eliminado Correctamente</div></td>";
            echo " </tr>";
            echo " <tr>";
            echo "   <td class='Estilos4'><div align='center'><a href='clientes.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
            echo " </tr>";
            echo "</table>";
	}
	else 
	{
            echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
            echo "<tr>";
            echo "   <td class='Estilos4'><div align='center' class='titulo3'>Error Eliminando al Cliente</div></td>";
            echo " </tr>";
            echo " <tr>";
            echo "   <td class='Estilos4'><div align='center'><a href='clientes.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
            echo " </tr>";
            echo "</table>";
	}
    }
}
?>


