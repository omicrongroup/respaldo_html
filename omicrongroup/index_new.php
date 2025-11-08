<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Cache-Control" content="no-cache"> 
<meta HTTP-EQUIV="Expires" CONTENT="Tue, 01 Jan 1980 1:00:00 GMT"> 
<meta HTTP-EQUIV="Pragma" CONTENT="no-cache">  
<meta charset="utf-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1"> <!–Con esto garantizamos que se vea bien en dispositivos móviles–> 
<title>... OMICRONGROUP.CL ...</title> 
<script src="css/js/jquery-3.2.1.min.js"></script>
<script src="css/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<link href="css/bootstrap/css/bootstrap.min.css" rel="stylesheet" > 
<!-- Mi estilo -->
<link href="css/bootstrap/css/estilo03.css" rel="stylesheet" type="text/css">
</head>
<link rel="icon" type="image/png" href="/images/favicon.png" />
<body>
  <body style="text-color:#FF0000;">
<div id=logo_top align="center">
  <br>
  <span class="logo_top"></span>
  <a href="http://www.omicrongroup.cl"><img src="images/logo_grande.png" height="80" width="80"></a>
</div>  
  <br>
<nav class="navbar navbar-default" align="center">
  <div class="container-fluid">


    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">NAVegaCION</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
    </div>
    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
    <ul class="nav navbar-nav">
      <li class="dropdown">
        <!--  <a href="#" class="btnizquierdo dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Nosotros <span class="caret"></span></a>      -->
        <button class="btn-group btn-group-justified btn-lg btn btnizquierdo btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Nosotros
        <span class="caret"></span></button>
        <ul class="dropdown-menu" class="text-warning">
          <li><a href="empresa.html">Empresa</a></li>
          <li><a href="mision.html">Misión</a></li>
          <li><a href="vision.html">Visión</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <button class="btn-group btn-group-justified btn-lg btn btncentro btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Servicios
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="mantenimiento.html">Mantenimiento</a></li>
          <li><a href="consultorias.html">Consultorías</a></li>
          <li><a href="desarrollo.html">Desarrollo</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <button class="btn-group btn-group-justified btn-lg btn btncentro btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Noticias
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="Novedades">Novedades</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <button class="btn-group btn-group-justified btn-lg btn btnderecho btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
        Contacto
        <span class="caret"></span></button>
        <ul class="dropdown-menu">
          <li><a href="sociales.html">Redes Sociales</a></li>
          <li><a href="#">Boletines</a></li>
          <li><a href="#contactModal" role="button" data-toggle="modal">Contáctenos</a></li>
        </ul>
      </li>      
    </ul>
    </div>
  </div>
</nav>

<div id="div1"></div>

<nav class="navbar navbar-default navbar-fixed-bottom" style="background-color: #1F8914;">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href=""><img style="max-width:150px; margin-top: -7px;" alt="Brand" src="images/Omicron_cl.png"></a>
    </div>
  </div>
</nav>
<br><br><br><br><br>

<script>
function cargaContenido() {
    $('#div1').load('div_galeria.html');
  }
function cargaMision() {
    $('#div1').load('mision.html');
  }  
</script>
<script>
function cargaInicio() {
    $('#div1').load('bienvenida.html');
  }
</script>
<script>cargaInicio();</script>

<script type="text/javascript">
   
    $(document).ready(function()
    {
        $("a").on("click", function(event)
        {
            //Cancela el evento del href, por defecto al pinchar en un link
            // te envia a este, con esto evitamos que ejecute el link
            event.preventDefault();            

           //Cargamos el contenido del enlace
            $('#div1').load(this.href);
        });
    });

</script>

       <div id="contactModal" class="modal fade texto_verde" tabindex="-1" role="dialog" aria-labelledby="contactModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h4 class="modal-title">Contáctenos</h4>
                    </div>
                    <div class="modal-body">
                        <div class="containter">
                            <div class="row">
                                <form class="form-horizontal" name="commentform" method="post" action="correo.php">
                                    <div class="col-xs-8">
                                        <div class="form-group">
                                            <label for="InputName" class="col-lg-4 control-label">Nombre</label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" name="first_name" id="first_name"  required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="InputEmail" class="col-lg-4 control-label">Email</label>
                                            <div class="col-lg-8">
                                                <input type="email" class="form-control" id="email" name="email"  required  >
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="InputMessage" class="col-lg-4 control-label">Mensaje</label>
                                            <div class="col-lg-8">
                                                <textarea name="comments" id="comments" class="form-control" rows="5" required></textarea>
                                            </div>
                                        </div>
                                        
                                        <input type="submit" name="submit" id="submit" value="Enviar" class="btn btn-success pull-right">
                                    </div>
                                </form>
                                <hr class="featurette-divider hidden-lg">
                            </div>

                        </div>
                    </div><!-- End of Modal body -->
                </div><!-- End of Modal content -->
            </div><!-- End of Modal dialog -->
        </div><!-- End of Modal -->
        
 