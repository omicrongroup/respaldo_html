<?php 
session_start(); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
$Id_Cliente = $_GET['Id_Cliente'];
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
</style><body onLoad="MM_preloadImages('Imagenes/Htmls/Aceptar_r1_c2_f2.gif','Imagenes/Htmls/Volver_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><br>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
        <tr> 
          <td><div align="center" class="Estilos2">Creación - Modificación de Clientes</div></td>
        </tr>
      </table>
    <?php
    require_once('Connections/dali.php');
    $sql = "SELECT * FROM TClientes Where Id_Cliente='$Id_Cliente'";
    $result = mysqli_query($conn,$sql);
    if ($row = mysqli_fetch_array($result))
    {
	echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
        ?>
        <form action="clientesupdate.php?Tipo=Modificado" method="POST" name="form1">
        <?php	
	echo "<tr class='Estilos4'> <td>Razon Social</td> <td>
        <input type='text' name='Razon_Social' size='50' value='".$row["Razon_Social"]."'></td></tr>";
	echo "<input name='Id_Cliente' type='hidden' value='".$row["Id_Cliente"]."'>";
	echo "<tr class='Estilos4'> <td>Direccion</td> <td>
        <input type='text' name='Direccion' size='50' value='".$row["Direccion"]."'></td></tr>";	
//	echo "<tr class='Estilos4'> <td>Ciudad</td> <td>
//        <input type='text' name='Ciudad' size='30' value='".$row["Ciudad"]."'></td></tr>";			
// Prueba de SELECT
        $sql10 = "SELECT TCiudades.Id_Ciudad, TCiudades.Nombre_Ciudad, TClientes.Ciudad FROM TCiudades INNER JOIN TClientes ON TCiudades.Id_Ciudad = TClientes.Ciudad Where TCiudades.Id_Ciudad = ".$row["Ciudad"]."";
        $result10 = mysqli_query($conn,$sql10);
        $sql20 = "SELECT * FROM TCiudades WHERE Id_Ciudad <> ".$row["Ciudad"]."";
        $result20 = mysqli_query($conn,$sql20);
        if ($row10 = mysqli_fetch_array($result10))
        {
            echo "<tr class='Estilos4'> <td>Ciudad</td> <td>";
            echo "<select name='Ciudad' size='1'>";
            echo " <option value=\"".$row10['Id_Ciudad']."\" selected> ".$row10['Nombre_Ciudad']." </option>";
            while ($row20=mysqli_fetch_array($result20))
            {
                echo " <option value=\"".$row20['Id_Ciudad']."\"> ".$row20['Nombre_Ciudad']." </option> ";
            }
            echo "</select></td></tr>";
        }
        else
        {
            echo "<tr class='Estilos4'> <td>Ciudad</td> <td>";
            echo "<select name='Ciudad' size='1'>";
            echo " <option value='9' selected>Seleccione Ciudad........</option>";	
            while ($row20=mysqli_fetch_array($result20))
            {
                echo " <option value=\"".$row20['Id_Ciudad']."\"> ".$row20['Nombre_Ciudad']." </option> ";
            }
            echo "</select></td></tr>";
        }	
        // FIN DE SELECT
	echo "<tr class='Estilos4'> <td>R.U.N. / Referencia</td> <td>
        <input type='text' name='Rut' size='50' value='".$row["Rut"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Telefono</td> <td>
        <input type='text' name='Telefono' value='".$row["Telefono"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>E Mail</td> <td>
        <input type='text' name='E_Mail' value='".$row["E_Mail"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Ultima Compra</td> <td>".$row["Compra_Dia"]."</td></tr>";
	echo "<tr class='Estilos4'> <td>Item 1</td> <td>
	<input type='text' name='Item1' size='50' value='".$row["Item1"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Item 2</td> <td>
	<input type='text' name='Item2' size='50' value='".$row["Item2"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Item 3</td> <td>
	<input type='text' name='Item3' size='50' value='".$row["Item3"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Item 4</td> <td>
	<input type='text' name='Item4' size='50' value='".$row["Item4"]."'></td></tr>";
	echo "<tr class='Estilos4'> <td>Item 5</td> <td>
	<input type='text' name='Item5' size='50' value='".$row["Item5"]."'></td></tr>";
        // Prueba de SELECT
        $sql1 = "SELECT TGrupos.Id_Grupo, TGrupos.Descripcion, TClientes.Grupo FROM TGrupos INNER JOIN TClientes ON TGrupos.Id_Grupo = TClientes.Grupo Where TGrupos.Id_Grupo = ".$row["Grupo"]."";
        $result1 = mysqli_query($conn,$sql1);
        $sql2 = "SELECT * FROM TGrupos WHERE Id_Grupo <> ".$row["Grupo"]."";
        $result2 = mysqli_query($conn,$sql2);
        if ($row1 = mysqli_fetch_array($result1))
        {
            echo "<tr class='Estilos4'> <td>Grupo</td> <td>";
            echo "<select name='Grupo' size='1'>";
            echo " <option value=\"".$row1['Id_Grupo']."\" selected> ".$row1['Descripcion']." </option>";
            while ($row2=mysqli_fetch_array($result2))
            {
                echo " <option value=\"".$row2['Id_Grupo']."\"> ".$row2['Descripcion']." </option> ";
            }
            echo "</select></td></tr>";
        }
        else
        {
            echo "<tr class='Estilos4'> <td>Grupo</td> <td>";
            echo "<select name='Grupo' size='1'>";
            echo " <option value='0' selected>Seleccione Grupo........</option>";	
            while ($row2=mysqli_fetch_array($result2))
            {
                echo " <option value=\"".$row2['Id_Grupo']."\"> ".$row2['Descripcion']." </option> ";
            }
            echo "</select></td></tr>";
        }	
        echo "<td colspan='2'><div align='center' class='texto1'><b>"?>
        <p align="center">
        <a href="javascript:Enviar();" 
            onMouseOut="MM_swapImgRestore()" 
            onMouseOver="MM_swapImage('Image5','','Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)">
            <img src="Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image5" width="135" height="36" border="0">
        </a> 
        <a href="clientes.php" 
           onMouseOut="MM_swapImgRestore()" 
           onMouseOver="MM_swapImage('Image4','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> 
            <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image4" width="135" height="36" border="0">
        </a>
        </p> 
        <?php "</b></td> \n";	
	echo "</tr> \n";
        echo "</table style='margin-left: 50'" ?> </form> <?php "</table> ";
    }
    else
    {
        if ($Id_Cliente == 'Nuevo')
        {
            echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
            ?>
            <form action="clientesupdate.php?Tipo=Nuevo" method="POST" name="form1">
            <?php	
            echo "<tr> \n";
            echo "<tr class='Estilos4'> <td>Razon Social</td> <td>
            <input type='text' size='50' name='Razon_Social'></td></tr>";
            echo "<tr class='Estilos4'> <td>Direccion</td> <td>
            <input type='text' size='50' name='Direccion'></td></tr>";
            // Prueba de SELECT
            //$sql11 = "SELECT TCiudades.Id_Ciudad, TCiudades.Nombre_Ciudad, TClientes.Ciudad FROM TCiudades INNER JOIN TClientes ON TCiudades.Id_Ciudad = TClientes.Ciudad Where TCiudades.Id_Ciudad = ".$row["Ciudad"]."";
            //$result10 = mysqli_query($conn,$sql11);
            $sql21 = "SELECT * FROM TCiudades";
            $result21 = mysqli_query($conn,$sql21);
            echo "<tr class='Estilos4'> <td>Ciudad</td> <td>";
            echo "<select name='Ciudad' size='1'>";
            echo " <option value='9' selected>Seleccione Ciudad........</option>";	
            while ($row21=mysqli_fetch_array($result21))
            {
                echo " <option value=\"".$row21['Id_Ciudad']."\"> ".$row21['Nombre_Ciudad']." </option> ";
            }
            echo "</select></td></tr>";
            echo "<tr class='Estilos4'> <td>R.U.N. / Referencia</td> <td>
            <input type='text' size='50' name='Rut'></td></tr>";
            echo "<tr class='Estilos4'> <td>Telefono</td> <td>
            <input type='text' size='8' name='Telefono'></td></tr>";
            echo "<tr class='Estilos4'> <td>E Mail</td> <td>
            <input type='text' size='30' name='E_Mail'></td></tr>";	
            echo "<tr class='Estilos4'> <td>Item 1</td> <td>
            <input type='text' name='Item1' size='50'></td></tr>";
            echo "<tr class='Estilos4'> <td>Item 2</td> <td>
            <input type='text' name='Item2' size='50'></td></tr>";
            echo "<tr class='Estilos4'> <td>Item 3</td> <td>
            <input type='text' name='Item3' size='50'></td></tr>";
            echo "<tr class='Estilos4'> <td>Item 4</td> <td>
            <input type='text' name='Item4' size='50'></td></tr>";
            echo "<tr class='Estilos4'> <td>Item 5</td> <td>
            <input type='text' name='Item5' size='50'></td></tr>";
            $sql3 = "SELECT * FROM TGrupos";
            $result3 = mysqli_query($conn,$sql3);
            echo "<tr class='Estilos4'> <td>Grupo</td> <td>";
            echo "<select name='Grupo' size='1'>";
            echo " <option value=\"".$row3['Id_Grupo']."\" selected> ".$row3['Descripcion']." </option>";
            while ($row3=mysqli_fetch_array($result3))
            {
                echo " <option value=\"".$row3['Id_Grupo']."\"> ".$row3['Descripcion']." </option> ";
            }
            echo "</select></td></tr>";
            echo "<td colspan='2'><div align='center' class='texto1'><b>"
            ?>
            <p align="center">
            <a href="javascript:Enviar();" 
            onMouseOut="MM_swapImgRestore()" 
            onMouseOver="MM_swapImage('Image51','','Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)">
            <img src="Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image51" width="135" height="36" border="0" id="Image51">
            </a> 
            <a href="clientes.php" 
            onMouseOut="MM_swapImgRestore()" 
            onMouseOver="MM_swapImage('Image41','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> 
            <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image41" width="135" height="36" border="0" id="Image41">
            </a>
            </p> 
            <?php
            "</b></td> \n";	
            echo "</tr> \n";
            echo "</table style='margin-left: 50'" ?> </form> <?php "</table> ";
        }
        else
        {
        	echo "<div align='center'><span class='Estilos4'>¡ No Existen Clientes !</span>";
        }   
    }
    ?>
    <p>
    <br>
    </p>
    </td>
    </tr>
</table>
<p> 
<p>&nbsp;</p>
<p>&nbsp;</p>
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
	if (document.form1.Razon_Social.value == "")
		{
			Mensaje +="\r - Nombre Cliente";
		}
	if (document.form1.Direccion.value == "")
			{
				Mensaje +="\r - Direccion Cliente ";
			}	
	if (document.form1.Ciudad.value == "")
			{
				Mensaje +="\r - Ciudad Cliente ";
			}					
	if (document.form1.Telefono.value == "")
			{
				Mensaje +="\r - Telefono Cliente ";
			} 
return Mensaje;

}
</script>
<body bgcolor="#000099" link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF">