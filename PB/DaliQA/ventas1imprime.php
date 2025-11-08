<? 
session_start(); 
$Total = '0';
$TotalF = '0';
$TotalP = '0';
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
?> 
<script> 
function window.onbeforeprint(){ 
noImprimir.style.visibility = 'hidden'; 
noImprimir.style.position = 'absolute'; 
} 
function window.onafterprint(){ 
noImprimir.style.visibility = 'visible'; 
noImprimir.style.position = 'relative'; 
}</script>
<link href="/css/Estilos1.css" rel="stylesheet" type="text/css">
 


<table width="100%" border="0" align="center" cellspacing="0" >
  <tr>
    <td><br>
      <table width="500" border="0" align="center" cellspacing="0">
          <td><div align="center">Emision de Tickets
            </div></td>
        </tr>
      </table>
      <?php
require_once('Connections/dali.php');
$result = mysql_db_query($database_dali, "SELECT TPaso.Cliente, TPaso.Cantidad, TPaso.Valor, TPaso.Tipo, TPaso.Pedido, TClientes.Razon_Social, TClientes.Direccion, TClientes.Ciudad, TClientes.Telefono  FROM TPaso INNER JOIN TClientes ON TPaso.Cliente = TClientes.Id_Cliente", $dali);
if ($row = mysql_fetch_array($result))
{
?>
	<form name=form1 action='pizzasedit.php'>
	<?
	$Custom = $row["Cliente"];
echo "<b><p class='Estilos4GrandeNegro'> Cliente  : </b>".$row["Razon_Social"]." <br></p>"; 
echo " <b> Dirección: </b>".$row["Direccion"]." - ".$row["Ciudad"]." <br>";
echo " <b> Telefono : </b>".$row["Telefono"]." <br>";
$Fecha_Compra = (date("d-m-Y"));
$Hora =  (date("H:i"));
echo " <b> Fecha : </b>".$Fecha_Compra." <br>";
echo " <b> Hora  : </b>".$Hora." <br> <br>";
//echo " <b> Lugar de Entrega  : </b>".$Lugar_Entrega." <br> <br>";
//echo " <b> Cond. de Venta  : </b>".$Cond_Venta." <br> <br>";
	
	echo "<table width='90%' border = '0' align='center' cellspacing='0'> \n";
	echo "<tr> \n";
	echo "<td><div align='center'>Orden</td> \n";		
	echo "<td><div align='center'>Articulo</td> \n";	
	echo "<td><div align='center'>Cantidad</td> \n";
	echo "<td><div align='center'>Valor</td> \n";
	echo "</tr> \n";
	do
		{
			if($row["Cantidad"] < '0')
			{
				 $Total = $Total + '0';
				 $Precio = '0';
				 $Texto = 'Sin';
			}
			else
			{
				$Total = $Total + $row["Valor"];
				$TotalP = $row["Cantidad"] * $row["Valor"];
				$TotalF = $TotalP + $TotalF;
				$Precio = $row["Valor"];
				$Texto = '';
			}
			echo "<tr> \n";
			echo "<td><div align='center'><a href='ventas6.php?Id_Cliente=".$Custom."&Pedido=".$row["Pedido"]."'>".$row["Pedido"]."</a></td> \n";						
			echo "<td><div align='center'>".$Texto." ".$row["Tipo"]."</td> \n";			
			echo "<td><div align='center'>".$row["Cantidad"]."</td> \n";
			echo "<td><div align='center'>$ ".$Precio."</td>\n";
			echo "</tr> \n";
		}
	while ($row = mysql_fetch_array($result));
			echo "</table style='margin-left: 50' </table> ";
			 ?> </form> <?
		}
else
{
	echo "<div align='center'><span class='textoAlert'>¡ No Existen PEDIDOS !</span>";
//	echo "<a href='ventas3.php?Id_Cliente=".$Id_Cliente."'>HOLA</a>";
	header("location:limpia2.php?Id_Cliente=$Id_Cliente");
}
?>
      <table width="500" border="0" align="center" cellspacing="0">
        <tr> 

         <? echo ' <td height="26"><div align="center" class="titulo1">TOTAL : $ '.$TotalF.'  <p id="noImprimir"><a href="/ventas2graba.php?Id_Cliente='.$Custom.'&Fecha_Compra='.$Fecha_Compra.'&Lugar_Entrega='.$Lugar_Entrega.'&Cond_Venta='.$Cond_Venta.'">Graba</a>  -  <a href="/limpia2.php?Id_Cliente='.$Custom.'"> Vuelve</a>  -  <a href="javascript:window.print();"> Imprimir </a></p>'  ; ?>
          </div></td>
        </tr>
      </table>
</td>
  </tr>
</table>
