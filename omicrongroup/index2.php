<!DOCTYPE html>
<html>
<head>
<link rel="icon" type="image/png" href="/images/favicon.png" />
<style type="text/css"></style>
<meta charset="utf-8"> 
	<title>... OMICRONGROUP.CL ...</title>
<script src="css/js/jquery-3.2.1.min.js"></script>
<script src="cuerpo.js"></script>
<script src="css/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<link href="css/bootstrap/css/bootstrap.min.css" rel="stylesheet" > 
<!-- Mi estilo -->
<link href="css/bootstrap/css/estilo03.css" rel="stylesheet" type="text/css">
</head>
<body style="text-color:#FF0000;">
<div id=logo_top align="center">
  <br>
  <span class="logo_top"></span>
  <a href="http://www.omicrongroup.cl"><img src="images/logo_grande.png" height="80" width="80"></a>

</div>  
  <br>
<nav class="navbar navbar-default" align="center">
  <div class="container-fluid">
    <ul class="nav navbar-nav">
      <li class="dropdown">
        <button class="btn-lg btn btnizquierdo btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Nosotros
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="" onclick="cargaContenido();">Misión</a></li>
          <li><a href="#">Visión</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <button class="btn-lg btn btncentro btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Servicios
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="#">Mantenimiento</a></li>
          <li><a href="#">Consultorías</a></li>
          <li><a href="#">Desarrollo</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <button class="btn-lg btn btncentro btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Noticias
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="Novedades">Novedades</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <button class="btn-lg btn btnderecho btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Contacto
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="#">Redes Sociales</a></li>
          <li><a href="#">Boletines</a></li>
          <li><a href="#">Contáctenos</a></li>
        </ul>

      </li>      

    </ul>
    <hr size="8px" color="black" />
  </div>
</nav>
	<div id="div1"></div>
<table>
	<tr>
		<td>

		</td>
	</tr>
	<nav class="navbar navbar-default  navbar-fixed-bottom" role="navigation" style="background-color: #1F8914; box-shadow: -2px -4px 14px #0c2f09;" >
    <div>
         <h1 class=""><a href="https://www.facebook.com/Omicrongroup_cl-767775460071004/" class="navbar-brand">
		<img src="images/facebook_icon.png" style="margin-top:-25px;"></a></h1>
    </div>
    <div>
		<a href="https://twitter.com/OmicronGroup_CL" class="navbar-brand">
		<img src="images/twitter_icon.png" style="margin-top:-25px;"></a>    	
    </div>
    <div>
		<a href="mailto:contactos@omicrongroup.cl" class="navbar-brand">
		<img src="images/email_icon.png" style="margin-top:-25px;"></a>    	
    </div>
        <div class="container text-center">
        <p>&copy; Omicrongroup.cl</p>
    </div>
 	</nav>
</table>

<script>
function cargaContenido() {
    $('#div1').load('empresa.html');
  }
</script>

</body>
</html>