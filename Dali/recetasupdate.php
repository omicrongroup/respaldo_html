<?php
session_start(); 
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
    $Tipo = $_GET['Tipo'];
    $Nombre_Receta = $_POST['Nombre_Receta'];
    $Valor = $_POST['Valor'];
    ?> 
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
    <body bgcolor="#000000" onLoad="MM_preloadImages('Imagenes/Htmls/Volver_r1_c2_f2.gif')">
    <table width="100%" border="1" align="center" cellspacing="0" bordercolor="#DA0000">
        <tr>
            <table width="500" border="1" align="center" cellspacing="1" bordercolor="#DA0000">
                <tr> 
                    <td>
                        <div align="center" class="Estilos2">Creación - Modificacion de Usuarios </div>
                    </td>
                </tr>
            </table>
        <?php
        require_once('Connections/dali.php');
        // Funcion para modificar usuario desde formulario.
        if ($Tipo == 'Modificado')
        {
            $sql = "UPDATE TRecetas SET Nombre_Receta='$Nombre_Receta', Valor='$Valor' WHERE Id_Receta=$Id_Receta";
            $result = mysqli_query($conn,$sql);
            if(mysqli_affected_rows($conn))
            {
                echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
                echo "<tr>";
                echo "   <td class='Estilos4'><div align='center' class='titulo3'>Receta Actualizada Correctamente</div></td>";
                echo " </tr>";
                echo " <tr>";
                echo "   <td class='Estilos4'><div align='center'><a href='recetas.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
                echo " </tr>";
                echo "</table>";
            }
            else 
            {
                echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
                echo "<tr>";
                echo "   <td class='Estilos4'><div align='center' class='titulo3'>Error Actualizando la Receta</div></td>";
                echo " </tr>";
                echo " <tr>";
                echo "   <td class='Estilos4'><div align='center'><a href='recetas.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
                echo " </tr>";
                echo "</table>";
            }
        }
        // Funcion para incorporar usuario desde formulario.
        if ($Tipo == 'Nuevo')
        {
            $sql="INSERT INTO TRecetas (Nombre_Receta, Valor) VALUES ('$Nombre_Receta', '$Valor')"; 
            $result=mysqli_query($conn,$sql); 
            if(mysqli_affected_rows($conn))
            {
                //echo $sql;
                echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
                echo "<tr>";
                echo "   <td class='Estilos4'><div align='center' class='titulo3'>Receta Creada Correctamente</div></td>";
                echo " </tr>";
                echo " <tr>";
                echo "   <td class='Estilos4'><div align='center'><a href='recetas.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
                echo " </tr>";
                echo "</table>";
            }
            else 
            {
                //echo $sql;
                echo "<table width='500' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
                echo "<tr>";
                echo "   <td class='Estilos4'><div align='center' class='titulo3'>Error al Crear la Receta</div></td>";
                echo " </tr>";
                echo " <tr>";
                echo "   <td class='Estilos4'><div align='center'><a href='recetas.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
                echo " </tr>";
                echo "</table>";
            }
        }
        // Funcion para eliminar usuario desde formulario.
        if ($Tipo == 'Borra')
        {
            $Id_Receta = $_GET['Id_Receta'];
            $sql="DELETE FROM TRecetas WHERE Id_Receta=$Id_Receta"; 
            $result=mysqli_query($conn,$sql); 
            if(mysqli_affected_rows($conn))
            {
                $sql2="DELETE FROM TGramajes WHERE Receta=$Id_Receta"; 
                $result2=mysqli_query($conn,$sql2); 	
                echo "<table width='600' border='1' align='center' cellspacing='1' bordercolor='#DA0000'>";
                echo "<tr>";
                echo "<td class='Estilos4'><div align='center' class='titulo3'>Receta Eliminada Correctamente</div></td>";
                echo "</tr>";
                echo "<tr>";
                echo "<td class='Estilos4'><div align='center'><a href='recetas.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
                echo "</tr>";
                echo "</table>";
            }
            else 
            {
                echo "<table width='600' align='center' border='1' cellspacing='1' bordercolor='#DA0000'>";
                echo "<tr>";
                echo "<td class='Estilos4'><div align='center' class='titulo3'>Error Eliminando la Receta</div></td>";
                echo "</tr>";
                echo "<tr>";
                echo "<td class='Estilos4'><div align='center'><a href='recetas.php' target='_self' onMouseOver='MM_swapImage('Image2','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)' onMouseOut='MM_swapImgRestore()'><img src='Imagenes/Htmls/Volver_r1_c2.gif' name='Image2' width='135' height='36' border='0'></a></div></td>";
                echo "</tr>";
                echo "</table>";
            }
        }
        ?>
        </tr>
    </table>
    <?php
}
?>
