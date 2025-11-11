<?php 


include("conexion.php");

$obj_conexion = new conexion();


if($_SERVER["REQUEST_METHOD"] == "POST"){ //Obtener los datos del formulario
    
    //Validación para confirmar que se han introducido todos los datos
    if(empty($_POST['username_alumno']) || empty($_POST['nombre_alumno']) || empty($_POST['telefono_alumno'])  ||empty($_POST['nacimiento_alumno']) || empty($_POST['Correo_alumno']) || empty($_POST['password']) )
    {
        echo "<script>alert('ERROR: no se han introducido todos los datos necesarios')</script>";

    }
    else {
        // Obtener los datos del formulario
        $user = $_POST['username_alumno'];
        $nombre_completo = $_POST['nombre_alumno'];
        $telefono = $_POST['telefono_alumno'];
        $fecha_N = $_POST['nacimiento_alumno'];
        $correo = $_POST['Correo_alumno'];
        $contrasena = $_POST['password'];

        //Hacer una opción por si no se ingresa el id_grupo, ya que no es un campo obligatorio
        if(!empty($_POST['id_grupo']))
        {
            $id_G = $_POST['id_grupo'];

            $obj_conexion->sentencia = "INSERT INTO alumno (Nombre_usuario, Nombre_Completo, Telefono, Fecha_nacimiento, Correo, Contrasena, Id_Grupo) VALUES ('$user', '$nombre_completo', '$telefono', '$fecha_N', '$correo', '$contrasena', '$id_G');";
            $bandera = $obj_conexion->ejecutar_sentencia();
            echo "<script>alert('Alumno dado de alta con exito')</script>";
           
        }
        else
        {
            $obj_conexion->sentencia = "INSERT INTO alumno (Nombre_usuario, Nombre_Completo, Telefono, Fecha_nacimiento, Correo, Contrasena) VALUES ('$user', '$nombre_completo', '$telefono', '$fecha_N', '$correo', '$contrasena');";
            $bandera = $obj_conexion->ejecutar_sentencia();
            echo "<script>alert('Alumno sin grupo, dado de alta con exito')</script>";
        }
        
        
    }
}













?>