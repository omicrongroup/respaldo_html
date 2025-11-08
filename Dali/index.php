<html>
<head>
<script language="JavaScript" type="text/JavaScript">
function foco(){ 
document.form1.Usuario.focus();
document.execCommand("ClearAuthenticationCache");
} 
</script>
<title>Bienvenido al Sistema de Ventas de Comercial Dali Limitada.</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}
//-->
</script>
<script language="JavaScript">
<!--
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
	if (document.form1.Usuario.value == "")
		{
			Mensaje +="\r - Usuario";
		}
	if (document.form1.Contrasena.value == "")
			{
				Mensaje +="\r - Contrase�a ";
			} 

return Mensaje;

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
<style type="text/css">
<!--
body {
	background-color: #000000;
}
-->
</style></head>
<body onload="foco()">
<body onLoad="MM_preloadImages('Imagenes/Htmls/Ingresar_r1_c2_f2.gif')">
<table width="600" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
  <tr> 
    <td class="titulo1"><div align="center"><img src="Imagenes/Fuentes/Titulo.png" width="344" height="157"><br>
        <span class="Estilos2">Bienvenido al Sistema de Ventas</span><span class="Estilos1"><br>
      Comercial Dalí Limitada.</span></div></td>
  </tr>
  <tr>
    
  <tr> 
          <td height="23"><span class="Estilos2">Ingrese los datos solicitados.</span> 
            <br>
            <table width="580" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
          <tr> 
            <td class="pagina1">
		<form action="comprueba.php" method="POST" name="form1">
                     <input name="Direccion" type="hidden" value="main.php"> 
                     <br>
                     <table width="400" align="center" bordercolor="#DA0000" border="1" cellspacing="0">
                      <tr> 
                        <td class="Estilos2">Usuario</td>
                        <td><input name="Usuario" type="text" id="Usuario" size="12" maxlength="12" tabindex="1"></td>
                      </tr>
                      <tr> 
                        <td class="Estilos2">Contraseña</td>
                        <td><input name="Contrasena" type="password" id="Contrasena" tabindex="0" size="12" maxlength="12"></td>
                      </tr>
                      <tr> 
                        <td colspan="2" align="center"><a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image2','','Imagenes/Htmls/Ingresar_r1_c2_f2.gif',1)"><img src="Imagenes/Htmls/Ingresar_r1_c2.gif" name="Image2" width="135" height="36" border="0"></a> 
                        </td>
                      </tr>
                    </table>
                      <br>
              </form>
              <br>
            </td>
          </tr>
        </table>
    <br></td>
  </tr>
</table>
</body>
</html>
<body onload="foco()">
</head>
