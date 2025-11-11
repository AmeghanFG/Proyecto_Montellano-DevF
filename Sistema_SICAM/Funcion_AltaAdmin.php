<?php 
include("conexion.php");
//Objeto derivado de la clase conexion
$obj_conexion = new conexion();
if($_SERVER["REQUEST_METHOD"] == "POST"){ //Obtener los datos del formulario
    //Validación para confirmar que se han introducido todos los datos
    if(empty($_POST['username_admin']) || empty($_POST['password']) ||empty($_POST['Correo_admin']) || empty($_POST['nombre_admin']) || empty($_POST['telefono_admin']) || empty($_POST['nacimiento_admin']))
    {
        echo "<script>alert('ERROR: no se han introducido todos los datos necesarios')</script>";
    }
    else {
        // Obtener los datos del formulario
        $user = $_POST['username_admin'];
        $nombre_completo = $_POST['nombre_admin'];
        $correo = $_POST['Correo_admin'];
        $contrasena = $_POST['password'];
        $telefono = $_POST['telefono_admin'];
        $fecha_nacimiento = $_POST['nacimiento_admin'];
            $obj_conexion->sentencia = "INSERT INTO administrador (Nombre_usuario, Nombre_Completo, Correo, Contrasena, Telefono, Fecha_nacimiento) VALUES ('$user', '$nombre_completo', '$correo', '$contrasena', '$telefono', '$fecha_nacimiento');";
            $bandera = $obj_conexion->ejecutar_sentencia();
            echo "<script>Alert('Administrador dado de alta con exito')</script>";
    }
}
?>