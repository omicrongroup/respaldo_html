<?php
session_start(); 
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
body {
	background-color: #000000;
}
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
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
</head>

<body onLoad="MM_preloadImages('Imagenes/Htmls/Usuarios_r1_c2_f2.gif','Imagenes/Htmls/Clientes_r1_c2_f2.gif','Imagenes/Htmls/Recetas_r1_c2_f2.gif','Imagenes/Htmls/Volver_r1_c2_f2.gif','Imagenes/Htmls/Grupos_r1_c2_f2.gif','Imagenes/Htmls/Desconectar_r1_c2_f2.gif','Imagenes/Htmls/Ventas_r1_c2_f2.gif','Imagenes/Htmls/Medidas_r1_c2_f2.gif','Imagenes/Htmls/Comunas_r1_c2_f2.gif','Imagenes/Htmls/Mprimas_r1_c2_f2.gif','Imagenes/Htmls/Informess_r1_c2_f2.gif')">
<span class="Estilos3">Sesión Activa:</span><br>
<span class="Estilos4"><?php echo $_SESSION["Nombre"];?> <?php echo $_SESSION["Apellido"];?><br>
<br></span>
<table width="110" border="1" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td>
        <div align="center">
            <a href="right.php" target="mainFrame">
                <img src="Imagenes/Fuentes/Inicio.png" width="60" height="35" border="0">
            </a>
        </div>
    </td>
  </tr>
  <tr>
    <td>
        <p>
            <br>
        <?php if ($_SESSION["Nivel"] == 1){ ?>	
            <a href="usuarios.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image2','','Imagenes/Htmls/Usuarios_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Usuarios_r1_c2.gif" name="Image2" width="135" height="36" border="0">
        <?php } ?>
            </a>
            <BR>
            <a href="clientes.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image3','','Imagenes/Htmls/Clientes_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Clientes_r1_c2.gif" name="Image3" width="135" height="36" border="0">
        <?php if ($_SESSION["Nivel"] == 1){ ?>	
	    </a>
            <BR>
            <a href="grupos.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image8','','Imagenes/Htmls/Grupos_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Grupos_r1_c2.gif" name="Image8" width="135" height="36" border="0">
        <?php } ?>	
        <?php if ($_SESSION["Nivel"] == 1){ ?>	
	    </a>
            <BR>
	    <a href="ciudades.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image11','','Imagenes/Htmls/Comunas_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Comunas_r1_c2.gif" name="Image11" width="135" height="36" border="0">
            </a>
            <BR>
        <?php } ?>
            <a href="informes.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image13','','Imagenes/Htmls/Informess_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Informess_r1_c2.gif" name="Image13" width="135" height="36" border="0">
            </a>
        <?php if ($_SESSION["Nivel"] == 1){ ?>		
            </a>
            <BR>
            <a href="articulos.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image7','','Imagenes/Htmls/Articulos_r1_c2_f2.gif',0)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Articulos_r1_c2.gif" name="Image7" width="135" height="36" border="0">
        <?php } ?>
        <?php if ($_SESSION["Nivel"] == 1){ ?>		
            </a>
            <BR>
            <a href="mprimas.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image12','','Imagenes/Htmls/Mprimas_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Mprimas_r1_c2.gif" name="Image12" width="135" height="36" border="0">
        <?php } ?>
        <?php if ($_SESSION["Nivel"] == 1){ ?>			  
            </a>
            <BR>
            <a href="unidades.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image10','','Imagenes/Htmls/Medidas_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Medidas_r1_c2.gif" name="Image10" width="135" height="36" border="0">
        <?php } ?>	
	    <?php if ($_SESSION["Nivel"] == 1){ ?>    
            <a href="recetas.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image5','','Imagenes/Htmls/Recetas_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
                <img src="Imagenes/Htmls/Recetas_r1_c2.gif" name="Image5" width="135" height="36" border="0">
        <?php } ?>		
            </a>
            <BR>
            <a href="ventas.php" target="mainFrame" 
               onMouseOver="MM_swapImage('Image6','','Imagenes/Htmls/Ventas_r1_c2_f2.gif',1)" 
               onMouseOut="MM_swapImgRestore()">
               <img src="Imagenes/Htmls/Ventas_r1_c2.gif" name="Image6" width="135" height="36" border="0">
               <br>
               <br>
            </a>
        </p>
    </td>
<?php //} ?>	
    </tr>
</table>
<div align="center">
    <br>
    <a href="logout.php" target="_parent" 
       onMouseOver="MM_swapImage('Image9','','Imagenes/Htmls/Desconectar_r1_c2_f2.gif',1)" 
       onMouseOut="MM_swapImgRestore()">
        <img src="Imagenes/Htmls/Desconectar_r1_c2.gif" name="Image9" width="135" height="36" border="0">
    </a><br>
<span class="Estilos3"></span></div>
</body>
</html>
<?php
}
?>