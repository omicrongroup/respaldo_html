<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
$Usuario = $_POST['Usuario'];
$Contrasena = $_POST['Contrasena'];
$Direccion = $_POST['Direccion'];
require_once('Connections/dali.php');
#$sql = "SELECT * FROM TUsuarios WHERE Usuario = '$Usuario' AND Contrasena = '$Contrasena'";
$sql = "SELECT * FROM TUSUARIOS WHERE usuario = 'aosorio' AND contrasena = '1234'";
echo $sql;
$rs=mysqli_query($conn,$sql);
if(mysqli_num_rows($rs)!=0)
{
    if($row=mysqli_fetch_array($rs))
    {
        $_SESSION['$usu'] = $row['Usuario'];
        $_SESSION['$con'] = $row['Contrasena'];
        $_SESSION['$nom'] = $row['Nombre'];
        $_SESSION['$ape'] = $row['Apellido'];
        $_SESSION['$niv'] = $row['Nivel'];
        echo $row['apellido'];
    }
}
else
{
    echo "usuario incorrecto";
}
?>