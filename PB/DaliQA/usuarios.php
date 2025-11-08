<?php
session_start(); 
error_reporting(E_ALL);
if(!isset($_SESSION))
{ 
    header("location: index.php"); 
}
if ($_SESSION["Nivel"] == 2)
{
    header("location: noautorizado.php");
}
    else
{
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
    <title>Sistema de Ventas Comercial Dalí Ltda.</title>
    <body link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF" onLoad="MM_preloadImages('/Imagenes/Htmls/Crear_r1_c2_f2.gif')">
    <table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
        <tr>
            <td><br>
                <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
            <td><div align="center" class="Estilos2">Creacion - Modificacion de Usuarios </div></td>
        </tr>
    </table>
    <?php
    require_once('Connections/dali.php');
    $sql ="SELECT TUsuarios.Id_Usuario, TUsuarios.Usuario, TUsuarios.Contrasena, TUsuarios.Nombre, TUsuarios.Apellido, TUsuarios.Nivel, TNiveles.Texto_Niveles FROM TUsuarios INNER JOIN TNiveles ON TUsuarios.Nivel = TNiveles.Nivel";
    $result=mysqli_query($conn,$sql);
    if ($row = mysqli_fetch_array($result))
    {
        ?>
	<form name=form1 action='usuariosedit.php'>
	<?php
	echo "<table width='90%' border = '1' align='center' cellspacing='1' bordercolor='#DA0000'> \n";
	echo "<tr> \n";
	echo "<td><div align='center' class='Estilos3'>ID Usuario</td> \n";	
	echo "<td><div align='center' class='Estilos3'>Nombre</td> \n";
	echo "<td><div align='center' class='Estilos3'>Apellido</td> \n";
	echo "<td><div align='center' class='Estilos3'>Nivel</td> \n";
	echo "<td><div align='center' class='Estilos3'>Acción</td> \n";	
	echo "</tr> \n";
	do
            {
                echo "<tr> \n";
                echo "<td><div align='center' class='Estilos4'>".$row["Usuario"]."</td> \n";			
                echo "<td><div align='center' class='Estilos4'>".$row["Nombre"]."</td> \n";
                echo "<td><div align='center' class='Estilos4'>".$row["Apellido"]."</td>\n";
                echo "<td><div align='center' class='Estilos4'>".$row["Texto_Niveles"]."</td>\n";
                echo "<td><div align='center' class='Estilos4'><a href='usuariosedit.php?Usuario=".$row["Usuario"]."'>Modificar </a>- <a href='usuariosupdate.php?Id_Usuario=".$row["Id_Usuario"]."&Tipo=Borra'>Eliminar </a></td>\n";			
                echo "</tr> \n";
            }
	while ($row = mysqli_fetch_array($result));
            echo "</table style='margin-left: 50' </table> ";
            ?> 
        </form> 
        <?php
    }
    else
    {
	echo "<div align='center'><span class='Estilos4Grande'>¡ No Existen Usuarios !</span>";
    }
    ?>
    <table width="500" border="1" align="center" cellspacing="1" bordercolor="#da0000">
        <tr> 
            <td height="26">
                <div align="center" class="titulo1">
                <p>
                <a href="usuariosedit.php?Usuario=Nuevo" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image1','','Imagenes/Htmls/Crear_r1_c2_f2.gif',1)"><img src="Imagenes/Htmls/Crear_r1_c2.gif" name="Image1" width="135" height="36" border="0">
                </a>
                </p>
                </div>
            </td>
        </tr>
    </table>
</td>

</table>
<?php
}
?>
