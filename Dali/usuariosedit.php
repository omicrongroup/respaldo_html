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
        $Usuario = $_GET['Usuario'];
        ?> 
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
        <link href="css/Estilos1.css" rel="stylesheet" type="text/css">
        <style type="text/css">
            <!--
            body {
                    background-color: #000000;
                }
            -->
        </style><body onLoad="MM_preloadImages('Imagenes/Htmls/Aceptar_r1_c2_f2.gif','Imagenes/Htmls/Volver_r1_c2_f2.gif')">
        <table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
            <tr>
                <td>
                    <br>
                    <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
                </td>
            </tr>                        
            <tr> 
                <td>
                    <div align="center" class="Estilos2">Creacion - Modificacion de Usuarios</div>
                </td>
            </tr>
        </table>
	<p>&nbsp;</p>
        <?php
        require_once('Connections/dali.php');
        $sql = ("SELECT TUsuarios.Id_Usuario, TUsuarios.Usuario, TUsuarios.Contrasena, TUsuarios.Nombre, TUsuarios.Apellido, TUsuarios.Nivel, TNiveles.Nivel, TNiveles.Texto_Niveles FROM TUsuarios INNER JOIN TNiveles ON TUsuarios.Nivel = TNiveles.Nivel Where Usuario='$Usuario'");
        //$result = mysql_query("SELECT * FROM Tusuarios Where Usuario='$Usuario'", $dali);
        $result = mysqli_query($conn,$sql);
        //$result1 = mysql_query("SELECT * FROM TNiveles", $dali);
        if ($row = mysqli_fetch_array($result))
        {
            echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
            ?>
            <form action="usuariosupdate.php?Tipo=Modificado" method="POST" name="form1">
            <?php	
            echo "<tr class='Estilos4'> <td>Usuario</td> <td>
            <input type='text' name='Usuario' value='".$row["Usuario"]."'></td></tr>";
            echo "<input name='Id_Usuario' type='hidden' value='".$row["Id_Usuario"]."'>";
            echo "<tr class='Estilos4'> <td>Contraseña</td> <td>
            <input type='password' name='Contrasena' value='".$row["Contrasena"]."'></td></tr>";	
            echo "<tr class='Estilos4'> <td>Nombre</td> <td>
            <input type='text' name='Nombre' value='".$row["Nombre"]."'></td></tr>";
            echo "<tr class='Estilos4'> <td>Apellido</td> <td>
            <input type='text' name='Apellido' value='".$row["Apellido"]."'></td></tr>";
            $sql1 = ("SELECT TNiveles.Nivel, TNiveles.Texto_Niveles, TUsuarios.Nivel FROM TNiveles INNER JOIN TUsuarios ON TNiveles.Nivel = TUsuarios.Nivel Where TNiveles.Nivel = ".$row["Nivel"]."");
            //$result1 = mysql_query("SELECT TNiveles.Nivel, TNiveles.Texto_Niveles, TUsuarios.Nivel FROM TNiveles INNER JOIN TUsuarios ON TNiveles.Nivel = TUsuarios.Nivel Where TNiveles.Nivel = ".$row["Nivel"]."", $dali);
            $result1 = mysqli_query($conn,$sql1);
            if ($row1 = mysqli_fetch_array($result1))
            {
                echo "<tr class='Estilos4'> <td>Nivel ".$row["Nivel"]."</td> <td>";
                echo "<select name='Nivel' size='1'>";
                echo " <option value=\"".$row1['Nivel']."\" selected> ".$row1['Texto_Niveles']." </option>";
                $sql2 = ("SELECT * FROM TNiveles WHERE Nivel <> ".$row["Nivel"]."");
                #$result2 = mysql_query("SELECT * FROM TNiveles", $dali);
                $result2 = mysqli_query($conn,$sql2);
                while ($row2=mysqli_fetch_array($result2))
                {
                    echo " <option value=\"".$row2['Nivel']."\"> ".$row2['Texto_Niveles']." </option> ";
                }
                echo "</select></td></tr>";
            }
            echo "<td colspan='2'><div align='center' class='texto1'><b>"?>
            <p align="center">
                <a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image5','','Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)"><img src="Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image5" width="135" height="36" border="0"></a> 
                <a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image4','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image4" width="135" height="36" border="0"></a></p> 
            <?php "</b></td> \n";	
            echo "</tr> \n";
            echo "</table style='margin-left: 50'" 
            ?> 
            </form> 
            <?php echo "</table> ";
        }
        else
        {
            if ($Usuario == 'Nuevo')
            {
                echo "<table width='500' border = '1' align='center' cellspacing='0' bordercolor='#DA0000'> \n";
                ?>
    		<form action="usuariosupdate.php?Tipo=Nuevo" method="POST" name="form1">
		<?php	
                echo "<tr> \n";
                echo "<tr class='Estilos4'> <td>Usuario</td> <td>
                <input type='text' name='Usuario'></td></tr>";
                echo "<tr class='Estilos4'> <td>Contraseña</td> <td>
                <input type='password' name='Contrasena'></td></tr>";			
                echo "<tr class='Estilos4'> <td>Nombre</td> <td>
                <input type='text' name='Nombre'></td></tr>";
                echo "<tr class='Estilos4'> <td>Apellido</td> <td>
                <input type='text' name='Apellido'></td></tr>";
                echo "<tr class='Estilos4'> <td>Nivel</td> <td>";
                #
                echo "<select name='Nivel' size='1'>";
                echo "<option value='0' selected>Seleccione un tipo de Usuario...</option>";
                $sql3 = ("SELECT * FROM TNiveles");
                #$result3 = mysql_query("SELECT * FROM TNiveles", $dali);
                $result3 = mysqli_query($conn,$sql3);
                while ($row3=mysqli_fetch_array($result3))
                {
                    echo " <option value=\"".$row3['Nivel']."\"> ".$row3['Texto_Niveles']." </option> ";
                }
                echo "</select>";
		
                #
                #echo"<select name='Nivel'>
		#<option value='0' selected>Seleccione un tipo de Usuario...</option>
		#<option value='2'>Usuario</option>
		#<option value='1'>Administrador</option>
		#</select>
                echo"</td></tr>";
        	echo "<td colspan='2'><div align='center' class='texto1'><b>"
                ?>
                <p align="center">
                    <a href="javascript:Enviar();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image51','','Imagenes/Htmls/Aceptar_r1_c2_f2.gif',1)"><img src="Imagenes/Htmls/Aceptar_r1_c2.gif" name="Image51" width="135" height="36" border="0" id="Image51"></a> 
                    <a href="javascript:history.back();" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image41','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image41" width="135" height="36" border="0" id="Image41"></a></p> 
		<?php "</b></td> \n";	
                echo "</tr> \n";
                echo "</table style='margin-left: 50'" ?> </form> <?php "</table> ";
            }
            else
            {
                echo "<div align='center'><span class='Estilos2'>¡ No Existen Usuarios !</span>";
            }
        }
        ?>
         <p><br>
        </p></td>
        </tr>
        </table>
        <p> 
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <?php
    }
    ?>
    <script language="JavaScript">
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
				Mensaje +="\r - Contraseña ";
			}		
	if (document.form1.Nombre.value == "")
			{
				Mensaje +="\r - Nombre ";
			}		
	if (document.form1.Apellido.value == "")
			{
				Mensaje +="\r - Apellido ";
			} 
	if (document.form1.Nivel.value == "")
			{
				Mensaje +="\r - Nivel ";
			}
	if (document.form1.Nivel.options[0].selected == true)
			{
				Mensaje  +="\r - Nivel" ;
			}			
return Mensaje;

}
</script>
<body bgcolor="#000099" link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF">