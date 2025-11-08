<? 
session_start(); 
if(!isset($SESSION))
{ 
	header("location: index.php"); 
}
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
function foco(){ 
document.form2.Busca.focus();
} 
</script>
<style type="text/css">
<!--
body {
	background-color: #000000;
}
-->
</style>
<link href="/css/Estilos1.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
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
<body onload="foco()">
<body link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF" onLoad="MM_preloadImages('/Imagenes/Htmls/Crear_r1_c2_f2.gif')">
<table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr>
    <td><br>
      <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
          <td><div align="center" class="Estilos2">Sistema de Ventas </div></td>
        </tr>
      </table>
      <br>
      <table width="500" border="1" align="center" cellspacing="0" bordercolor="#FFFFFF">
        <tr class="texto2"> 
          <form name="form2" method="POST" action="ventasbusca.php">
            <td><div align="right" class="Estilos4">Buscar Cliente</div></td>
            <td> <input name="Busca" type="text" id="Busca" tabindex="1">
            <span class="Estilos4">por </span>            
            <td><select name="Campo" tabindex="2">
                <option value="Telefono">Telefono</option>
                <option value="Razon_Social">Nombre</option>
                <option value="Direccion">Direccion</option>
              </select> <input type="submit" name="Submit" value="Buscar" tabindex="3"></td>
          </form>
        </tr>
      </table> 
       <br>
    </table> 




