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
body {
	background-color: #000000;
}
-->
</style>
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
</head>
<body onLoad="MM_preloadImages('Imagenes/Htmls/Informes_cero_f2.gif','Imagenes/Htmls/Informes_fecha_f2.gif','Imagenes/Htmls/Informes_orden_fecha_f2.gif')">
<div align="center" class="Estilos1">
  <p><a href="clientesventacero.php" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image1','','Imagenes/Htmls/Informes_cero_f2.gif',1)"><img src="Imagenes/Htmls/Informes_cero.gif" name="Image1" width="509" height="41" border="0"></a></p>
  <p><a href="informeventas.php" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image2','','Imagenes/Htmls/Informes_fecha_f2.gif',1)"><img src="Imagenes/Htmls/Informes_fecha.gif" name="Image2" width="509" height="41" border="0"></a></p>
  <p><a href="clientesventaorden.php" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image3','','Imagenes/Htmls/Informes_orden_fecha_f2.gif',1)"><img src="Imagenes/Htmls/Informes_orden_fecha.gif" name="Image3" width="509" height="41" border="0"></a></p>
</div>
</body>
</html>
<?php
}
?>