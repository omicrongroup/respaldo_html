<?php
session_start();
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
$Total_Final = '0';
session_register('itemsEnCesta'); 
session_register('itemsEnCesta1'); 
session_register('itemsEnCesta2'); 
$item=$_POST['item'];
$item1=$_POST['item1'];
$item2=$_POST['item2'];
//$cantidad=$_POST['cantidad']; 
$cantidad='1'; 
$itemsEnCesta=$_SESSION['itemsEnCesta'];
$itemsEnCesta1=$_SESSION['itemsEnCesta1'];
$itemsEnCesta2=$_SESSION['itemsEnCesta2'];
if ($item){ 
   if (!isset($itemsEnCesta)){ 
      $itemsEnCesta[$item]=1; 
   }else{ 
      foreach($itemsEnCesta as $k => $v){ 
         if ($item==$k){ 
         $itemsEnCesta[$k]+=$cantidad; 
         $encontrado=1; 		 
         } 
      } 
      if (!$encontrado) $itemsEnCesta[$item]=1; 
   } 
} 
$_SESSION['itemsEnCesta']=$itemsEnCesta; 

if ($item1){ 
   if (!isset($itemsEnCesta1)){ 
      $itemsEnCesta1[$item1]=1; 
   }else{ 
      foreach($itemsEnCesta1 as $q => $v){ 
         if ($item1==$q){ 
         $itemsEnCesta1[$q]+=1; 
         $encontrado=1; 		 
         } 
      } 
      if (!$encontrado) $itemsEnCesta1[$item1]=1; 
   } 
} 
$_SESSION['itemsEnCesta1']=$itemsEnCesta1; 

if ($item2){ 
   if (!isset($itemsEnCesta2)){ 
      $itemsEnCesta2[$item2]=1; 
   }else{ 
      foreach($itemsEnCesta2 as $c => $v){ 
         if ($item2==$c){ 
         $itemsEnCesta2[$c]+=1; 
         $encontrado=1; 		 
         } 
      } 
      if (!$encontrado) $itemsEnCesta2[$item2]=1; 
   } 
} 
$_SESSION['itemsEnCesta2']=$itemsEnCesta2; 
?>
<html>
<head>
<script language="JavaScript" type="text/JavaScript">
function foco(){ 
document.Form2.item.focus();
}
</script>
<title>Documento sin </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
-->
</style>
<link href="css/estilos1.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
body {
	background-color: #000000;
}
a:link {
	color: #FFFFFF;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #FFFFFF;
}
a:hover {
	text-decoration: underline;
	color: #FFFFFF;
}
a:active {
	text-decoration: none;
	color: #FFFFFF;
}
-->
</style>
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
</head>
<body onload="foco()">
<body onLoad="MM_preloadImages('/Imagenes/Htmls/Finaliza_r1_c2_f2.gif','/Imagenes/Htmls/Limpia_r1_c2_f2.gif','/Imagenes/Htmls/Seleccion_r1_c2_f2.gif')">
<? require_once('Connections/dali.php');
//Boton Finaliza Pedido. Eliminado por seleccion con compra de Contado, Tarjeta, Cheque
//echo '<a href="ventas1graba.php?Id_Cliente='.$Id_Cliente.'" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage("Image1","","/Imagenes/Htmls/Finaliza_r1_c2_f2.gif",1)"><img src="/Imagenes/Htmls/Finaliza_r1_c2.gif" name="Image1" width="135" height="36" border="0"></a>';
//
$result5 = mysql_db_query($database_dali, "SELECT * FROM TIndices", $dali);
if ($row5 = mysql_fetch_array($result5))
{
	echo '
	<table width="100%"  border="1" cellspacing="0" bordercolor="#DA0000">
  	<tr>
	   	<td class="Estilos2"><div align="center">Sistema de Ventas - Boleta Número '.$row5['Indice'].'</div></td>
	</tr>
	<tr>
    	<td>';
//<form action="<?=$PHP_SELF."?ID=1&ID2=2"?> <? //"method="post">
//<?
	$Fecha_Compra = (date("d-m-Y"));
	$result4 = mysql_db_query($database_dali, "SELECT * FROM TClientes Where Id_Cliente='$Id_Cliente'", $dali);
	if ($row4 = mysql_fetch_array($result4))
		{
		?>
		<form name="formcliente" method="post" action="clientesupdate2.php">
		<?
		echo "<table width='100%'  border='1' cellspacing='1' bordercolor='#DA0000'> 
		<tr>
		<th scope='col'>";
		echo "<input name='Id_Cliente' type='hidden' value='".$row4["Id_Cliente"]."'>";
		echo "<div align='left' class='Estilos4'>Razon Social :
		<input type='text' name='Razon_Social' size='50' value='".$row4["Razon_Social"]."'> \n";
		//echo "<div align='left' class='Estilos4Grande'>Cliente....: ".$row4["Razon_Social"]." \n";
		echo "<div align='left' class='Estilos4'>Direccion :
		<input type='text' name='Direccion' size='50' value='".$row4["Direccion"]."'> \n";
		//echo "<div align='left' class='Estilos4'>Direccion.....: ".$row4["Direccion"]." \n";
		echo "<div align='left' class='Estilos4'>Telefono    :
		<input type='text' name='Telefono' size='9' value='".$row4["Telefono"]."'> <input type='submit' name='Submit' value='Enviar'>\n";
		//echo "<div align='left' class='Estilos4'>Telefono......: ".$row4["Telefono"]." <br> </td>";
		echo"</th>";
		echo"<th>";
		echo "<div align='left' class='Estilos4'>Fecha Ultima Compra:
		<div align='left' class='Estilos3'> ".$row4["Compra_Dia"]." \n";
		$result41 = mysql_db_query($database_dali, "SELECT THist.Cantidad, THist.Cliente, THist.Servicio, THist.Fecha, TClientes.Id_Cliente, TClientes.Compra_Dia FROM THist INNER JOIN TClientes ON THist.Fecha = TClientes.Compra_Dia Where THist.Cliente='$Id_Cliente'", $dali);
		if ($row41 = mysql_fetch_array($result41))
			{		
			echo "<div align='left' class='Estilos4'>Detalle: <br>";
			do
				{
				echo "<div align='left' class='Estilos3'>".$row41["Cantidad"]." ".$row41["Servicio"]."\n <br>";
				}
			while ($row41 = mysql_fetch_array($result41));
			}
		echo"</th>";
		echo '</table>';
		echo"<div align='center'><input type='text' name='Item1' size='20' value='".$row4["Item1"]."'> <input type='text' name='Item2' size='20' value='".$row4["Item2"]."'> <input type='text' name='Item3' size='20' value='".$row4["Item3"]."'> <input type='text' name='Item4' size='20' value='".$row4["Item4"]."'> <input type='text' name='Item5' size='20' value='".$row4["Item5"]."'>\n";
		}
		?>
	</form>
	</td>
	</tr>
	<? 
	if ($Id_Cliente <> "")
	{
	//Se Inicia Segunda Parte..... 
	?>
	<form action="<?=$PHP_SELF."?Id_Cliente=$Id_Cliente"?>" method="post" name="Form2" id="Form2">
	<?
	$result1 = mysql_db_query($database_dali, "SELECT * FROM TRecetas", $dali); 
	$result8 = mysql_db_query($database_dali, "SELECT * FROM TMprimas", $dali); 	
	$resulta = mysql_db_query($database_dali, "SELECT * FROM TArticulos", $dali); 	
	echo '<table width="100%"  border="0" cellpadding="0" cellspacing="0">
	<tr>
    <td><p><br>
    </p>      
    <table width="90%"  border="1" align="center" cellspacing="0" bordercolor="#DA0000">
	<tr>
	<td colspan="3"><span class="Estilos4">Lugar de Entrega</span>  
    <select name="Lugar_Entrega" tabindex="5">
		<option value="Domicilio" selected>Domicilio </option>
		<option value="Local">Local</option> 
	</select>
	</td>
	</tr>
	<tr>
    <td width="33%" class="Estilos4" align="center">Seleccione Receta : </td> 
	<td width="33%" class="Estilos4" align="center">Seleccione Mat.Prima : </td>
	<td width="33%" class="Estilos4" align="center">Seleccione Otros : </td>	
	</tr>';
	echo "
	<tr>
	<td class='titulo3' align='center'>
	<select name='item' size='5' tabindex='1'>";
	while ($row1=mysql_fetch_array($result1))
	{
		echo " <option value=\"".$row1['Id_Receta']."\">".$row1['Nombre_Receta']." </option> ";
	}
	echo "</select>";
	echo"</tr> </td>
	<td class='titulo3' align='center'>
	<select name='item1' size='5' tabindex='2'>";
	while ($row8=mysql_fetch_array($result8))
	{
		echo " <option value=\"".$row8['Id_Mprima']."\">".$row8['Nombre_Mprima']." </option> ";
	}
	echo "</select>";
	echo'</tr> </td>';
	echo"
	<td class='titulo3' align='center'>
	<select name='item2' size='5' tabindex='3'>";
	while ($rowa=mysql_fetch_array($resulta))
	{
		echo " <option value=\"".$rowa['Id_Articulo']."\">".$rowa['Descripcion']." </option> ";
	}
	echo "</select>";
	echo'</tr> </td>
	</tr>
	<tr>
	<td colspan="4" align="center">';
	echo ' <input type="submit" name="Submit2" value="Aceptar" tabindex="4">
	</td>
	</tr>
	</table>';
	?>
	<table width="90%"  border="1" align="center" cellpadding="1" cellspacing="1">
	<tr>
    	<td width="10%" class="Estilos4">Cantidad</td>
    	<td width="50%" class="Estilos4">Detalle del Servicio</td>
    	<td width="15%" class="Estilos4">Valor del Servicio</td>
    	<td width="15%" class="Estilos4">Sub Total por Servicio</td>
	</tr>
	</table>
	<?
	if (isset($itemsEnCesta))
	{
		foreach($itemsEnCesta as $k => $v)
		{
			$result2 = mysql_db_query($database_dali, "SELECT * FROM TRecetas WHERE Id_Receta='$k'", $dali);
			$result9 = mysql_db_query($database_dali, "SELECT TGramajes.Receta, TGramajes.Mprima, TMprimas.Nombre_Mprima FROM TGramajes INNER JOIN TMprimas ON TGramajes.Mprima = TMprimas.Id_Mprima WHERE TGramajes.Receta='$k'", $dali);
			if ($row2 = mysql_fetch_array($result2))
			{
				echo ' <table width="90%"  border="1" align="center" cellpadding="1" cellspacing="1">';
				$Precio =  ''.$row2["Valor"].'';
				$Unidades = ''.$v.'';
				$Total = $Precio * $Unidades ;
				echo'<tr>
			    <td width="10%" class="Estilos4"> '.$v.'</td>
			  	<td width="50%" class="Estilos4"> '.$row2["Nombre_Receta"].' </td>
				<td width="15%" class="Estilos4"> '.$row2["Valor"].' </td>
				<td width="15%" class="Estilos4"> '.$Total.' </td><tr><td colspan="4" align="center">';
				while ($row9=mysql_fetch_array($result9))
				{
					echo"<span class= 'Estilos4'> ".$row9['Nombre_Mprima']." - </span>  ";
				}
				echo'</tr> </td> </tr> </table> ';
				$Total_Final = $Total + $Total_Final;
				echo'</tr> </td></table>';
			}
		}
	}
// Visualizacion solo materias primas y/o Productos incluidos fuera de Receta

foreach($itemsEnCesta1 as $q => $v)
		{
			$result6 = mysql_db_query($database_dali, "SELECT * FROM TMprimas WHERE Id_Mprima='$q'", $dali);		
			if ($row6 = mysql_fetch_array($result6))
			{
				echo ' <table width="90%"  border="1" align="center" cellpadding="1" cellspacing="1">';
				if ($v < '0')
				{
					$Precio =  '0';
				}
				else
				{
					$Precio =  ''.$row6["Valor"].'';
				}
				$Unidades = ''.$v.'';
				$Total = $Precio * $Unidades ;
				echo'<tr>
			    <td width="10%" class="Estilos4"> '.$v.'</td>
			  	<td width="50%" class="Estilos4"> '.$row6["Nombre_Mprima"].' </td>
				<td width="15%" class="Estilos4"> '.$row6["Valor"].' </td>
				<td width="15%" class="Estilos4"> '.$Total.' </td>
				</table>';
				echo'</tr> </td> </tr> </table> ';
				$Total_Final = $Total + $Total_Final;
			}
		}
// FIN ..!! Visualizacion solo materias primas y/o Productos incluidos fuera de Receta
// Visualizacion solo materias primas y/o Productos incluidos fuera de Receta
foreach($itemsEnCesta2 as $c => $v)
		{
			$resultr = mysql_db_query($database_dali, "SELECT * FROM TArticulos WHERE Id_Articulo='$c'", $dali);
			if ($rowr = mysql_fetch_array($resultr))
			{
				echo ' <table width="90%"  border="1" align="center" cellpadding="1" cellspacing="1">';
				if ($v < '0')
				{
					$Precio =  '0';
				}
				else
				{
					$Precio =  ''.$rowr["Valor"].'';
				}
				$Unidades = ''.$v.'';
				$Total = $Precio * $Unidades ;
				echo'<tr>
			    <td width="10%" class="Estilos4"> '.$v.'</td>
			  	<td width="50%" class="Estilos4"> '.$rowr["Descripcion"].' </td>
				<td width="15%" class="Estilos4"> '.$rowr["Valor"].' </td>
				<td width="15%" class="Estilos4"> '.$Total.' </td>
				</table>';
				echo'</tr> </td> </tr> </table> ';
				$Total_Final = $Total + $Total_Final;
			}
		}
// FIN ..!! Visualizacion solo materias primas y/o Productos incluidos fuera de Receta
	echo ' <p></p> <table width="100%"  border="1" cellspacing="1" cellpadding="1" align="center">
	<tr>'; 
	echo '<td align="center" class="Estilos1">Total Parcial : $ '.$Total_Final.'. <a href="ventas1graba.php?Id_Cliente='.$Id_Cliente.'&Cond_Venta=Contado&Lugar_Entrega='.$Lugar_Entrega.'" class="Estilos4" tabindex="6">Contado</a> - <a href="ventas1graba.php?Id_Cliente='.$Id_Cliente.'&Cond_Venta=Cheque&Lugar_Entrega='.$Lugar_Entrega.'" class="Estilos4" tabindex="7">Cheque</a> - <a href="ventas1graba.php?Id_Cliente='.$Id_Cliente.'&Cond_Venta=Tarjeta&Lugar_Entrega='.$Lugar_Entrega.'" class="Estilos4" tabindex="8">Tarjeta</a></td>
	</tr>
	<tr>';
	echo '<td align="center" class="Estilos4"><a href="limpia.php" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage("Image3","","/Imagenes/Htmls/Seleccion_r1_c2_f2.gif",1)"><img src="/Imagenes/Htmls/Seleccion_r1_c2.gif" name="Image3" width="135" height="36" border="0"></a> <a href="limpia2.php?Id_Cliente='.$Id_Cliente.'" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage("Image2","","/Imagenes/Htmls/Limpia_r1_c2_f2.gif",1)"><img src="/Imagenes/Htmls/Limpia_r1_c2.gif" name="Image2" width="135" height="36" border="0"></a></td>
	</tr>
	</table>';
	//	} //items en cestas
} //Cliente Distindo de Cero
} //fin segunda parte
?> </form>
</body>
</html>
