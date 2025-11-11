<?php

include("conexion_login.php");
class acceder extends conexion
{
    public function validar($u_Ser,$p_ass)
    {   
        $valido = true;

        $itera = 0; //Contador de iteraciones
        
       

        do{
            if($itera == 0)
            {
                $this->sentencia = "SELECT * FROM alumno WHERE  Contrasena= '".$p_ass."' AND (Nombre_usuario = '".$u_Ser."' OR Numero_Cuenta = '".$u_Ser."'); ";
                $resultado = $this->ejecutar_sentencia();
                if ($resultado->num_rows > 0)
                {
                    echo "Acceso consedido redirigiendo";                    

                    session_start(); //Funcion para crear una seción donde se almacenen datos

                    //Almacenar datos del usuario encontrado, en variables globales de $_SESSION
                    while ($fila = $resultado->fetch_assoc()) {
                        $_SESSION['nombre_completo'] = $fila["Nombre_Completo"];
                        $_SESSION['cuenta'] = $fila["Numero_Cuenta"];
                        $_SESSION['correo'] = $fila["Correo"];
                        $_SESSION['telefono'] = $fila["Telefono"];
                        $_SESSION['nombre_usuario'] = $fila["Nombre_usuario"];
                        $_SESSION['fecha_nacimiento'] = $fila["Fecha_nacimiento"];

                        $id_grupo = $fila["Id_Grupo"];
                    }
                        //Localizar el grado y grupo corresppondientes, por medio del id_grupo
                        $this->sentencia = "SELECT Grado, Grupo FROM grupos WHERE Id_Grupos = '".$id_grupo."';";
                        $resultado2 = $this->ejecutar_sentencia();

                        while ($corresponde = $resultado2->fetch_assoc()) {
                            $_SESSION['grupo'] = "".$corresponde["Grado"]."°"."".$corresponde["Grupo"].""  ;
                        }
                    

                    header("Location: Alumno_Padre.php");
                    break;
                }
                    
        
            }else if($itera == 1)
             {
                $this->sentencia = "SELECT * FROM profesor WHERE (Nombre_usuario = '".$u_Ser."' OR Numero_Cuenta = '".$u_Ser."') AND Contrasena = '".$p_ass."'  ; ";
                $resultado = $this->ejecutar_sentencia();
                if ($resultado->num_rows > 0)
                {   
                    echo "Acceso consedido redirigiendo";

                    session_start(); //Funcion para crear una seción donde se almacenen datos

                    //Almacenar datos del usuario encontrado, en variables globales de $_SESSION
                    while ($fila = $resultado->fetch_assoc()) {
                        $_SESSION['nombre_completo'] = $fila["Nombre_Completo"];
                        $_SESSION['cuenta'] = $fila["Numero_Cuenta"];
                        $_SESSION['correo'] = $fila["Correo"];
                        $_SESSION['telefono'] = $fila["Telefono"];
                        $_SESSION['nombre_usuario'] = $fila["Nombre_usuario"];
                        $_SESSION['fecha_nacimiento'] = $fila["Fecha_nacimiento"];

                        
                    }

                    header("Location: Profesor.php");
                    break;
                }
               
             }else if($itera == 2)
              {
                $this->sentencia = "SELECT * FROM administrador WHERE (Nombre_usuario = '".$u_Ser."' OR Numero_Cuenta = '".$u_Ser."') AND Contrasena = '".$p_ass."'  ; ";
                $resultado = $this->ejecutar_sentencia();
                if ($resultado->num_rows > 0)
                {
                    echo "Acceso consedido redirigiendo";

                    session_start(); //Funcion para crear una seción donde se almacenen datos

                    //Almacenar datos del usuario encontrado, en variables globales de $_SESSION
                    while ($fila = $resultado->fetch_assoc()) {
                        $_SESSION['nombre_completo'] = $fila["Nombre_Completo"];
                        $_SESSION['cuenta'] = $fila["Numero_Cuenta"];
                        $_SESSION['correo'] = $fila["Correo"];
                        $_SESSION['telefono'] = $fila["Telefono"];
                        $_SESSION['nombre_usuario'] = $fila["Nombre_usuario"];
                        $_SESSION['fecha_nacimiento'] = $fila["Fecha_nacimiento"];

                        
                    }

                    header("Location: Administrador.php");
                    break;
                }
                
               
             }

            $itera = $itera + 1; 

           

        }while($itera < 3);

         
        if($itera >= 3)
        {
         $valido = false;
        }
       
        return $valido;
        

        
    }
}

?>
