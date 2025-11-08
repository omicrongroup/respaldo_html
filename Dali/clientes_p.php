<?php
session_start(); 
error_reporting(E_ALL);
ini_set('display_errors', '2');
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
require_once('Connections/dali.php');
$pagina = $HTTP_GET_VARS["pagina"];
include("class.paginado.php");
$rs = new paginado($dali); // instanciamos un objeto
$rs->pagina($pagina); // Le indicamos en que p�gina estamos - 1 por defecto
$rs->porPagina(20); // Le decimos cuantos registros por p�gina queremos - 20 por defecto
$rs->propagar("forum"); // Le decimos las variables que queremos propagar en los links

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
<style type="text/css">
<!--
body {
	background-color: #000000;
}
-->
</style>
<link href="css/Estilos1.css" rel="stylesheet" type="text/css">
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
<body link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF" onLoad="MM_preloadImages('Imagenes/Htmls/Crear_r1_c2_f2.gif','Imagenes/Htmls/Informes_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
    <tr>
        <td><br>
            <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
                <td>
                    <div align="center" class="Estilos2">Creacion - Modificacion de Clientes </div>
                </td>
            </table>
            <br>
            <table width="500" border="1" align="center" cellspacing="0" bordercolor="#FFFFFF">
                <tr class="texto2"> 
                <form name="form2" method="post" action="clientesbusca.php?Campo=$Campo&Busca=$Busca">
                    <td>
                        <div align="right" class="Estilos4">Buscar Cliente</div>
                    </td>
                    <td> 
                        <input name="Busca" type="text" id="Busca" tabindex="1">
                        <span class="Estilos4">por </span>
                    </td>
                    <td>
                        <select name="Campo">
                            <option value="Telefono">Telefono</option>
                            <option value="Razon_Social">Nombre</option>
                            <option value="Direccion">Direccion</option>
                        </select>
                        <input type="submit" name="Submit" value="Buscar">
                    </td>
                </form>
                </tr>
            </table>  
            <?php
            if(!$rs->query("SELECT * FROM TClientes")) 
            {    
                die( $rs->error() ); // Si Query devolvi� falso, hubo un error y lo mostramos.
            }
            echo '<br><body class="Estilos3" align="center"> <div align="center">';
            echo "Mostrando ".$rs->desde()." - ".$rs->hasta()." de un total de ".$rs->total()."<br>";// Recorremos todos los resultados y los mostramos.
            echo '</div></body><br>';
            echo "<table width='90%' border = '1' align='center' cellspacing='1' bordercolor='#DA0000'> \n";
            echo "<tr> \n";
            echo "<td><div align='center' class='Estilos3'>Razón Social</td> \n";
            echo "<td><div align='center' class='Estilos3'>Direccion</td> \n";
            echo "<td><div align='center' class='Estilos3'>Telefono</td> \n";
            echo "<td><div align='center' class='Estilos3'>Ult.Compra</td> \n";
            if ($_SESSION["Nivel"] == 1)
            {
                echo "<td><div align='center' class='Estilos3'>Acción</td> \n";	
            }
            echo "</tr> \n";
            while($row = $rs->obtenerArray())
                {  
                    echo "<tr> \n";
                    echo "<td><div align='center' class='Estilos4'>".$row["Razon_Social"]."</td> \n";			
                    echo "<td><div align='center' class='Estilos4'>".$row["Direccion"]."</td> \n";
                    echo "<td><div align='center' class='Estilos4'>".$row["Telefono"]."</td>\n";
                    echo "<td><div align='center' class='Estilos4'>".$row["Compra_Dia"]."</td>\n";
                    if ($SESSION["Nivel"] == 1)
                    {
                        echo "<td><div align='center' class='Estilos4'><a href='clientesedit.php?Id_Cliente=".$row["Id_Cliente"]."'>Modificar </a>- <a href='clientesupdate.php?Id_Cliente=".$row["Id_Cliente"]."&Tipo=Borra'>Eliminar </a>- <a href='clientesventa.php?Id_Cliente=".$row["Id_Cliente"]."'>Ventas </a></td>\n";
                    }
                    echo "</tr> \n";
                } // while // Finalmente mostramos los medios para la navegaci�n entre los resultados.
                $sql = "SELECT * FROM TClientes";
                $result = mysqli_query($conn,$sql);
                //$result = mysql_db_query($database_dali, "SELECT TUsuarios.Id_Usuario, TUsuarios.Usuario, TUsuarios.Contrasena, TUsuarios.Nombre, TUsuarios.Apellido, TUsuarios.Nivel, TNiveles.Texto_Niveles FROM TUsuarios INNER JOIN TNiveles ON TUsuarios.Nivel = TNiveles.Nivel", $dali);
                if ($row = mysqli_fetch_array($result))
                {
            ?>
            <form name=form1 action='clientes.php'>
                <?php
                echo "</table style='margin-left: 50' </table> ";
                echo '<br><body class="Estilos3" align="center"> <div align="center">';
                echo $rs->anterior()." - ".$rs->nroPaginas()." - ".$rs->siguiente();					
                echo '</div></body>';
                ?> 
            </form> 
            <?php
            		}
            else
            {
            	echo "<div align='center'><span class='Estilos4'>� No Existen Clientes !</span>";
            }
            ?>
        </td>
    </tr>
</table>
<table width="500" border="1" align="center" cellspacing="1" bordercolor="#da0000">
    <tr> 
        <td height="26">
            <div align="center" class="titulo1">
                <p>
                <a href="clientesedit.php?Cliente=Nuevo" 
                    onMouseOut="MM_swapImgRestore()" 
                    onMouseOver="MM_swapImage('Image1','','Imagenes/Htmls/Crear_r1_c2_f2.gif',1)">
                    <img src="Imagenes/Htmls/Crear_r1_c2.gif" name="Image1" width="135" height="36" border="0">
                </a>
                <a href="informes.php" 
                    onMouseOut="MM_swapImgRestore()" 
                    onMouseOver="MM_swapImage('Image2','','Imagenes/Htmls/Informes_r1_c2_f2.gif',1)">
                    <img src="Imagenes/Htmls/Informes_r1_c2.gif" name="Image2" width="135" height="36" border="0">
                </a>
                </p>
            </div>
        </td>
    </tr>
</table>