<?php
session_start();
error_reporting(E_ALL);
if(!isset($_SESSION))
{ 
	header("location: index.php"); 
}
else
{ 
?>
<html>
<head>
<title>Comercial Dalí Limitada.</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
body {
	background-color: #000000;
}
-->
</style>
<link href="css/Estilos1.css" rel="stylesheet" type="text/css">
</head>

<body onLoad="MM_preloadImages('Imagenes/Htmls/Usuarios_r1_c2_f2.gif','Imagenes/Htmls/Clientes_r1_c2_f2.gif','Imagenes/Htmls/Recetas_r1_c2_f2.gif','Imagenes/Htmls/Volver_r1_c2_f2.gif','Imagenes/Htmls/Grupos_r1_c2_f2.gif','Imagenes/Htmls/Desconectar_r1_c2_f2.gif','Imagenes/Htmls/Ventas_r1_c2_f2.gif','Imagenes/Htmls/Medidas_r1_c2_f2.gif','Imagenes/Htmls/Comunas_r1_c2_f2.gif','Imagenes/Htmls/Mprimas_r1_c2_f2.gif','Imagenes/Htmls/Informess_r1_c2_f2.gif')">
<span class="Estilos3">Sesión Activa:</span><br>
<span class="Estilos4"><? echo $_SESSION["Nombre"];?> <? echo $_SESSION["Apellido"];?><br>
<br></span>
<table width="110" border="1" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><div align="center"><a href="right.php" target="mainFrame"><img src="Imagenes/Fuentes/Inicio.png" width="60" height="35" border="0"></a></div></td>
  </tr>
  <tr>
    <td><p><br>
        <?php if ($_SESSION["Nivel"] == 1){ ?>	
        <a href="usuarios.php" target="mainFrame" 
           onMouseOver="MM_swapImage('Image2','','Imagenes/Htmls/Usuarios_r1_c2_f2.gif',1)" 
           onMouseOut="MM_swapImgRestore()">
            <img src="Imagenes/Htmls/Usuarios_r1_c2.gif" name="Image2" width="135" height="36" border="0">
        <?php } ?>
        </a>
        <a href="clientes.php" target="mainFrame" 
           onMouseOver="MM_swapImage('Image3','','Imagenes/Htmls/Clientes_r1_c2_f2.gif',1)" 
           onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Clientes_r1_c2.gif" name="Image3" width="135" height="36" border="0">
        <?php if ($SESSION["Nivel"] == 1){ ?>	
        </a>
        <a href="grupos.php" target="mainFrame" 
           onMouseOver="MM_swapImage('Image8','','Imagenes/Htmls/Grupos_r1_c2_f2.gif',1)" 
           onMouseOut="MM_swapImgRestore()">
            <img src="Imagenes/Htmls/Grupos_r1_c2.gif" name="Image8" width="135" height="36" border="0">
        <?php } ?>	
        <?php if ($SESSION["Nivel"] == 1){ ?>	
        </a>
        <a href="ciudades.php" target="mainFrame" onMouseOver="MM_swapImage('Image11','','Imagenes/Htmls/Comunas_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Comunas_r1_c2.gif" name="Image11" width="135" height="36" border="0"></a>	
        <?php } ?>
        <a href="informes.php" target="mainFrame" onMouseOver="MM_swapImage('Image13','','Imagenes/Htmls/Informess_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Informess_r1_c2.gif" name="Image13" width="135" height="36" border="0"></a>        
        <?php if ($_SESSION["Nivel"] == 1){ ?>		
        </a><a href="articulos.php" target="mainFrame" onMouseOver="MM_swapImage('Image7','','Imagenes/Htmls/Articulos_r1_c2_f2.gif',0)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Articulos_r1_c2.gif" name="Image7" width="135" height="36" border="0">
        <?php if ($SESSION["Nivel"] == 1){ ?>		
        </a><a href="mprimas.php" target="mainFrame" onMouseOver="MM_swapImage('Image12','','Imagenes/Htmls/Mprimas_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Mprimas_r1_c2.gif" name="Image12" width="135" height="36" border="0">
		<?php } ?>	
		</a><a href="/articulos.php" target="mainFrame" onMouseOver="MM_swapImage('Image7','','Imagenes/Htmls/Articulos_r1_c2_f2.gif',0)" onMouseOut="MM_swapImgRestore()">        <? } ?>
        <?php if ($SESSION["Nivel"] == 1){ ?>			  
        </a><a href="unidades.php" target="mainFrame" onMouseOver="MM_swapImage('Image10','','Imagenes/Htmls/Medidas_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Medidas_r1_c2.gif" name="Image10" width="135" height="36" border="0">
        <?php } ?>	
	    <? if ($SESSION["Nivel"] == 1){ ?>    
        <a href="recetas.php" target="mainFrame" onMouseOver="MM_swapImage('Image5','','Imagenes/Htmls/Recetas_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Recetas_r1_c2.gif" name="Image5" width="135" height="36" border="0">
        <?php } ?>		
        </a><a href="ventas.php" target="mainFrame" onMouseOver="MM_swapImage('Image6','','Imagenes/Htmls/Ventas_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Ventas_r1_c2.gif" name="Image6" width="135" height="36" border="0">
                    <br>
        </a></p>
    </td>
<?php //} ?>	
  </tr>
</table>
<div align="center"><a href="logout.php" target="_parent" onMouseOver="MM_swapImage('Image9','','Imagenes/Htmls/Desconectar_r1_c2_f2.gif',1)" onMouseOut="MM_swapImgRestore()"><img src="Imagenes/Htmls/Desconectar_r1_c2.gif" name="Image9" width="135" height="36" border="0"></a><br>
<span class="Estilos3"></span></div>
</body>
</html>
<?php
}
?>