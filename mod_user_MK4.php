<?php

 //Pasar a variables los datos del usuario logiado
 session_start();
 $I_nombre_completo = $_SESSION['nombre_completo'];
 $I_correo = $_SESSION['correo'];
 $I_telefono = $_SESSION['telefono'];
 $I_numero_cuenta = $_SESSION['cuenta'];
 $I_nombre_usuario = $_SESSION['nombre_usuario'];
 $I_fecha_nacimiento = $_SESSION['fecha_nacimiento'];

?>

<!DOCTYPE html>
<html>
<head>
    <!-- Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Modificar datos de usuarios</title>

    <!-- Enlace de fuentes de Google Fonts: Gabarito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
    <script>
        function validarAlfanumerico(event) {
            var input = event.key;
            // Permitir letras, números y espacios (a-z, A-Z, 0-9, espacio)
            if (!/^[a-zA-Z0-9 ]+$/.test(input)) {
                // Evitar el ingreso de caracteres no permitidos
                event.preventDefault();
                alert("Solo se permiten letras, números y espacios en este campo.");
            }
        }
    </script>

<script>
    function validarTexto(event) {

        var charCode = event.charCode;
    	if (!(charCode >= 65 && charCode <= 90) && !(charCode >= 97 && charCode <= 122) && charCode !== 32) { // Espacio (opcional, si quieres permitir espacios)
        // Impedir el ingreso de caracteres que no sean letras
        	event.preventDefault();
        	alert("Solo se permiten letras en este campo.");
    	}
    }
</script>

    <script>
        function validarNumeros(event) {
            var charCode = event.charCode;
            if (charCode < 48 || charCode > 57) {
                // Impedir el ingreso de caracteres que no sean números
                event.preventDefault();
                alert("Solo se permiten números en este campo.");
            }
        }
    </script>
    <link rel="stylesheet" href="Styles_JS/Estilos_ModificarUsuarios.css">
</head>
<body>
    <header>
        <!-- Encabezado de la página, donde irá el logo de la página -->
        <!-- Logo del Colegio -->
        <div id="logo">
            <div id="Elementos_Logo">
                <img src="Imagenes/LogoCM.png" alt="Logo del Colegio Montellano">
                <p>Colegio<br>Montellano</p>
            </div>
        </div>
        <!-- Cierre del contenedor del logo y apertura del de menú -->
        <div id="Menu_navegacion">
            <nav>
            <ul>
			<!--Agregar las páginas a donde va-->
				<li><a href="index.php#instalaciones"><button>Instalaciones</button></a></li>
    			<li><a href="index.php#servicios"><button>Servicios</button></a></li>
    			<li><a href="index.php#informacion"><button>Información</button></a></li>
    			<li><a href="index.php#proyectos"><button>Proyectos de Escuela</button></a></li>
    			<li><a href="index.php#universitarios"><button>Universitarios</button></a></li>
			</ul>
            </nav>
        </div>
        <!-- Cierre del menú de navegación -->
    </header>

    <section class="seccion_principal">
        <!-- Menú Lateral de la sección principal -->
        <div id="menu_lateral">
            <!-- Icono de menú hamburguesa para celulares -->
            <div id="icono_hamburgesa">
                <div id="barras_icono">
                    <span class="linea1_menu"></span>
                    <span class="linea2_menu"></span>
                    <span class="linea3_menu"></span>
                </div>
            </div>
            <!-- Fin de creación del icono de menú hamburguesa para celulares -->
            <!-- Inicio del menú lateral -->
            <nav id="menu_hamburguesa">
                <h3>Menú</h3>
                <ul>
					<li><a href="Alta_Usuario_MK4.php"><button>Alta de un usuario</button></a></li>
					<li><a href="Alta_Asignatura_MK4.php"><button>Alta de asignatura</button></a></li>
					<li><a href="matricular_en_asignatura_MK4.php"><button>Matricular alumnos en asignatura</button></a></li>
					<li><a href="mod_user_MK4.php"><button>Modificar datos de usuario</button></a></li>
					<li><a href="mod_asignatura_MK3.php"><button>Modificar datos de asignatura</button></a></li>
					<li><a href="Baja_Usuario_MK6.php"><button>Baja de usuario</button></a></li>
					<li><a href="baja_asignatura_MK3.php"><button>Baja de asignatura</button></a></li>
					<li><a href="Clases_MK2.php"><button>Administrar clases</button></a></li>
					<li><a href="JustificarFaltaUAdmin_MK3.php"><button>Justificar faltas</button></a></li>
					<li><a href="Administrador.php"><button>Volver Atras</button></a></li>
					<li id="cerrar_sesion"><a href="Index.php"><button>Cerrar Sesión</button></a></li>
				</ul>
            </nav>
        </div>
        <!-- Fin del Menú Lateral de la sección principal -->
        <!-- Formulario para ingresar nuevo usuario -->
        <div id="formulario">

        <h3>Seleccione el tipo de usuario va a modificar:</h3>
            <div id="cambio_menu">
                <!-- Formulario de selección de opciones -->
                <form>
                    <!-- Botones de radio para seleccionar la opción -->
                    <div>
                    <label for="opcion1">Alumno</label>
                    <input type="radio" id="opcion1" name="opcion" value="opcion1" onchange="mostrarFormulario()" checked> 
                    </div>
                    
                    <div>
                    <label for="opcion2">Profesor</label>
                    <input type="radio" id="opcion2" name="opcion" value="opcion2" onchange="mostrarFormulario()">
                    </div>

                    <div>
                    <label for="opcion3">Administrador</label>
                    <input type="radio" id="opcion3" name="opcion" value="opcion3" onchange="mostrarFormulario()">
                    </div>
                    
                </form>
            </div>

            <h2>Modificación de datos de usuarios</h2>

            <div id="formulario1">
                <!-- Título del formulario 1 -->
                <!-- Formulario para la opción 1 -->
                <form method="post" class="formulario" action="">
                <h3>Cambiar información de alumno</h3>
                <!-- Campos del formulario 1 -->
                <label for="id_alumno">Seleccione el nombre de usuario del alumno del que se quiere modificar sus datos:</label>
                <select name="Id_alumno" id="Id_alumno">
                    <?php
                    // Establecer la conexión a la base de datos
            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

            // Comprobar la conexión
            if ($conexion->connect_error) {
                die("Error de conexión: " . $conexion->connect_error);
            }

            // Consulta SQL para obtener los datos
            $consulta = "SELECT Numero_Cuenta, Nombre_usuario FROM alumno";

            // Ejecutar la consulta
            $resultado = $conexion->query($consulta);

            // Verificar si se obtuvieron resultados
            if ($resultado->num_rows > 0) {
                // Iterar sobre los resultados y generar las opciones del select
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_usuario"] . "</option>";
                }
            } else {
                echo "<option value=''>No hay Grupos disponibles</option>";
            }
            // Cerrar la conexión
            $conexion->close();
                    ?>
                </select>
                <input type="submit" id="btn_modificar" class="per" value="Seleccionar" name="bus_alumn">
                </form>

                <form method="post" class="formulario" action="">
<?php
$alnc = null;
$alnu = "Seleccione un usuario";
$alnco = "Seleccione un usuario";
$alte = 000000;
$alf = null;
$alcm = "Seleccione un usuario";
$alc = null;

if (isset($_POST["bus_alumn"])){
    $id_alumno = $_POST['Id_alumno'];

    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consulta preparada con marcadores de posición
    $consulta = $conexion->prepare("SELECT * FROM alumno WHERE Numero_Cuenta = ?");

    // Verificar si la preparación de la consulta fue exitosa
    if ($consulta === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    // Vincular los parámetros
    $consulta->bind_param("i", $id_alumno);

    // Ejecutar la consulta
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $alnc = $fila["Numero_Cuenta"];
            $alnu = $fila["Nombre_usuario"];
            $alnco = $fila["Nombre_Completo"];
            $alte = $fila["Telefono"];
            $alf = $fila["Fecha_nacimiento"];
            $alcm = $fila["Correo"];
            $alc = $fila["Contrasena"];
        }
    } else {
        $alnc = null;
        $alnu = "Seleccione otro usuario";
        $alnco = "Seleccione otro usuario";
        $alte = 000000;
        $alf = null;
        $alcm = "Seleccione otro usuario";
        $alc = null;
        echo "Error el alumno que seleccionaste no existe";
    }

    $consulta->close();
    $conexion->close();
}
?>

<h4>Modificación de la información:</h4>
NOTA: solo ingrese la información en los campos que desea modificar

<label for="nombre_user">Nuevo Nombre de usuario:</label> 
<input type="text" id="nombre_user" class="per" name="Nombre_usuario" value="<?php echo $alnu;?>" placeholder="Ingrese un usuario" onkeypress="validarAlfanumerico(event)"><br>

<label for="nombre_alumno">Nombre completo del alumno:</label>
<input type="text" id="nombre_alumno" class="per" name="Nombre_Completo" value="<?php echo $alnco;?>" placeholder="Ingrese nombre y apellido" onkeypress="validarTexto(event)"><br>

<label for="password">Contraseña para usuario:</label>
<div id="generar_password">
    <input type="text" id="password" name="Contrasena" value="<?php echo $alc; ?>" placeholder="Ingrese manualmente o genere una" maxlength="12" minlength="12">
    <button type="button" id="btn_generarPassword" onclick="generarContraseña()">Generar Contraseña</button>
</div><br>  

<label for="correo">Nuevo Correo electrónico</label>
<input type="text" id="correo" class="per" name="Correo" value="<?php echo $alcm; ?>" placeholder="usuario@proveedor.tipo"><br>

<label for="telefono_alumno">Nuevo Teléfono</label>
<input type="text" id="telefono_alumno" name="Telefono" value="<?php echo $alte; ?>" pattern="[0-9]{10}" maxlength="10" placeholder="(Código de área) Número sin espacios" onkeypress="validarNumeros(event)"><br>

<label for="fecha">Nueva Fecha de nacimiento:</label>
<input type="date" id="fecha" class="per" name="Fecha_nacimiento" value="<?php echo $alf; ?>" min="1922-01-01" max="2020-01-01"><br>

<label for="grupo">Nuevo Grupo de alumno:</label>  
<select name="Id_Grup" id="grupo">
<option value=''>no modificar grupo</option>
<?php
// Establecer la conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "Base_SICAM");

// Comprobar la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta SQL para obtener los datos
$consulta = "SELECT Id_Grupos, Grado, Grupo FROM Grupos";

// Ejecutar la consulta
$resultado = $conexion->query($consulta);

// Verificar si se obtuvieron resultados
if ($resultado->num_rows > 0) {
    // Iterar sobre los resultados y generar las opciones del select
    while ($fila = $resultado->fetch_assoc()) {
        echo "<option value='" . $fila["Id_Grupos"] . "'>" . $fila["Grado"] . "-" . $fila["Grupo"] . "</option>";
    }
} else {
    echo "<option value=''>No hay Grupos disponibles</option>";
}
// Cerrar la conexión
$conexion->close();
?>
</select>
<input type="hidden" id="" name="idalum" value="<?php echo $alnc; ?>">
<!-- Botón de envío para el formulario 1 -->
<input type="submit" id="btn_modificar" class="per" value="Guardar cambios" name="mod_alumn">
</form>

                <?php
                if (isset($_POST["mod_alumn"])) {
                    // Obtener los datos del formulario
                    $id = $_POST['idalum'];
                    $user = $_POST['Nombre_usuario'];
                    $nombre = $_POST['Nombre_Completo'];
                    $contra = $_POST['Contrasena'];
                    $correo = $_POST['Correo'];
                    $tel = $_POST['Telefono'];
                    $fecha = $_POST['Fecha_nacimiento'];
                    $id_grupo = $_POST['Id_Grup'];

                    // Establecer la conexión a la base de datos
                    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                    // Comprobar la conexión
                    if ($conexion->connect_error) {
                        die("Error de conexión: " . $conexion->connect_error);
                    }

                    

                    
                $campos = 0;
        
        if (!empty($user)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Nombre_usuario=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $user, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el nombre de usuario: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($nombre)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Nombre_Completo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $nombre, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el nombre completo: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($contra)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Contrasena=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $contra, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar la contraseña: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($correo)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Correo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $correo, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el correo: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($tel)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Telefono=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $tel, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el número de teléfono: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($fecha)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Fecha_nacimiento=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $fecha, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar la fecha de nacimiento: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($id_grupo)) {
            $consulta = $conexion->prepare("UPDATE alumno SET Id_Grupo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("ii", $id_grupo, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el grupo: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if ($campos > 0) {
            echo "<h3>La información ha sido modificada con éxito</h3>";
        }
    

    // Cerrar la conexión
    $conexion->close();
}
?>

            </div>





            <!-- Formulario 2-->
            <div id="formulario2" style="display: none;">
                <!-- Formulario para la opción 2 -->
                <form method="post" class="formulario" action="">
                <!-- Título del formulario 2 -->
                <h3>Cambiar información de profesor</h3>
                <!-- Campos del formulario 2 -->
                <label for="id_prof">Seleccione el nombre de usuario del Profesor del que se quiere modificar sus datos:</label>
                <select name="id_prof" id="id_prof">
                    <?php
                    // Establecer la conexión a la base de datos
            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

            // Comprobar la conexión
            if ($conexion->connect_error) {
                die("Error de conexión: " . $conexion->connect_error);
            }

            // Consulta SQL para obtener los datos
            $consulta = "SELECT Numero_Cuenta, Nombre_usuario FROM profesor";

            // Ejecutar la consulta
            $resultado = $conexion->query($consulta);

            // Verificar si se obtuvieron resultados
            if ($resultado->num_rows > 0) {
                // Iterar sobre los resultados y generar las opciones del select
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_usuario"] . "</option>";
                }
            } else {
                echo "<option value=''>No hay Grupos disponibles</option>";
            }
            // Cerrar la conexión
            $conexion->close();
                    ?>
                </select>
                <input type="submit" id="btn_modificar" class="per" value="Seleccionar" name="bus_profe">
                </form>

                <form method="post" class="formulario" action="">
                <?php
$pnc = null;
$pnu = "Seleccione un usuario";
$pnco = "Seleccione un usuario";
$pte = 000000;
$pf = null;
$pcm = "Seleccione un usuario";
$pc = null;

if (isset($_POST["bus_profe"])){
    $id_profe = $_POST['id_prof'];

    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consulta preparada con marcadores de posición
    $consulta = $conexion->prepare("SELECT * FROM profesor WHERE Numero_Cuenta = ?");

    // Verificar si la preparación de la consulta fue exitosa
    if ($consulta === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    // Vincular los parámetros
    $consulta->bind_param("i", $id_profe);

    // Ejecutar la consulta
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $pnc = $fila["Numero_Cuenta"];
            $pnu = $fila["Nombre_usuario"];
            $pnco = $fila["Nombre_Completo"];
            $pc = $fila["Contrasena"];
            $pcm = $fila["Correo"];
            $pte = $fila["Telefono"];
            $pf = $fila["Fecha_nacimiento"];
        }
    } else {
        $pnc = null;
        $pnu = "Seleccione otro usuario";
        $pnco = "Seleccione otro usuario";
        $pte = 000000;
        $pf = null;
        $pcm = "Seleccione otro usuario";
        $pc = null;
        echo "Error el alumno que seleccionaste no existe";
    }

    $consulta->close();
    $conexion->close();
}
?>
                <h4>Modificación de la información:</h4>
                NOTA: solo ingrese la informacion en los campos que desea modificar

                <label for="user_prof">Nombre de usuario: </label>
                <input type="text" id="user_prof" name="username_profesor" value="<?php echo $pnu; ?>" placeholder="Ingrese usuario" onkeypress="validarAlfanumerico(event)"><br>

                <label for="nombre_prof">Nombre completo del profesor:</label>
                <input type="text" id="nombre_prof" name="nombre_profesor" value="<?php echo $pnco; ?>" placeholder="Ingrese nombre y apellido" onkeypress="validarTexto(event)"><br>

                <label for="password2">Contraseña para usuario:</label>
                    <div id="generar_password">
                        <input type="text" id="password2" name="Contra_prof" value="<?php echo $pc; ?>" placeholder="Ingrese manualmente o genere una" maxlength="12" minlength="12">
                     <button type="button" id="btn_generarPassword" onclick="generarContraseña2()">Generar Contraseña</button>

                </div><br> 

                <label for="Correo_profesor">Correo electrónico:</label>    
                <input type="text" id="Correo_profesor" name="Correo_profesor" value="<?php echo $pcm; ?>" placeholder="usuario@proveedor.tipo"><br>

                <label for="telefono_profesor">Teléfono:</label>
                <input type="text" id="telefono_profesor" name="telefono_profesor" value="<?php echo $pte; ?>" pattern="[0-9]{10}" maxlength="10" placeholder="(Código de área) Número sin espacios" onkeypress="validarNumeros(event)"><br>

                <label for="fecha_prof">Fecha de nacimiento: </label>
                <input type="date" id="fecha_prof" name="nacimiento_profesor" value="<?php echo $pf; ?>" min="1922-01-01" max="2020-01-01"><br>
                
                <input type="hidden" id="" name="id_p" value="<?php echo $pnc; ?>">
                <!-- Botón de envío para el formulario 2 -->
                <input type="submit" id="btn_modificar" class="per" value="Guardar cambios" name="mod_prof">
                </form>

                <?php
if (isset($_POST["mod_prof"])) {
    $id = $_POST['id_p'];
    $user = $_POST['username_profesor'];
    $nombre = $_POST['nombre_profesor'];
    $contra = $_POST['Contra_prof'];
    $correo = $_POST['Correo_profesor'];
    $tel = $_POST['telefono_profesor'];
    $fecha = $_POST['nacimiento_profesor'];
    $campos = 0;
    
    // Establecer la conexión a la base de datos
    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
    
    
        if (!empty($user)) {
            $consulta = $conexion->prepare("UPDATE profesor SET Nombre_usuario=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $user, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el nombre de usuario: " . $conexion->error ."</h3>";
            }
            $consulta->close();
        }

        if (!empty($nombre)) {
            $consulta = $conexion->prepare("UPDATE profesor SET Nombre_Completo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $nombre, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el nombre completo: " . $conexion->error ."</h3>";
            }
            $consulta->close();
        }

        if (!empty($contra)) {
            $consulta = $conexion->prepare("UPDATE profesor SET Contrasena=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $contra, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar la contraseña: " . $conexion->error ."</h3>";
            }
            $consulta->close();
        }

        if (!empty($correo)) {
            $consulta = $conexion->prepare("UPDATE profesor SET Correo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $correo, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el correo: " . $conexion->error ."</h3>";
            }
            $consulta->close();
        }

        if (!empty($tel)) {
            $consulta = $conexion->prepare("UPDATE profesor SET Telefono=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $tel, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el número de teléfono: " . $conexion->error ."</h3>";
            }
            $consulta->close();
        }

        if (!empty($fecha)) {
            $consulta = $conexion->prepare("UPDATE profesor SET Fecha_nacimiento=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $fecha, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar la fecha de nacimiento: " . $conexion->error ."</h3>";
            }
            $consulta->close();
        }

        if ($campos > 0) {
            echo "<h3>La información ha sido modificada con éxito</h3>";
        }
    

    // Cerrar la conexión
    $conexion->close();
}
?>
            </div>







            <!-- Formulario 3 -->
            <div id="formulario3" style="display: none;">
                <!-- Formulario para la opción 3 -->
                <form method="post" class="formulario" action="">
                <!-- Título del formulario 3 -->
                <h3>Cambiar información de administrador</h3>
                <!-- Campos del formulario 3 -->
                <label for="id_admin">Seleccione el nombre de usuario del administrador del que se quiere modificar sus datos:</label>
                <select name="id_admin" id="id_admin">
                    <?php
                    // Establecer la conexión a la base de datos
            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

            // Comprobar la conexión
            if ($conexion->connect_error) {
                die("Error de conexión: " . $conexion->connect_error);
            }

            // Consulta SQL para obtener los datos
            $consulta = "SELECT Numero_Cuenta, Nombre_usuario FROM administrador";

            // Ejecutar la consulta
            $resultado = $conexion->query($consulta);

            // Verificar si se obtuvieron resultados
            if ($resultado->num_rows > 0) {
                // Iterar sobre los resultados y generar las opciones del select
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_usuario"] . "</option>";
                }
            } else {
                echo "<option value=''>No hay Grupos disponibles</option>";
            }
            // Cerrar la conexión
            $conexion->close();
                    ?>
                </select>
                <input type="submit" id="btn_modificar" class="per" value="Seleccionar" name="bus_admin">

                </form>

                <form method="post" class="formulario" action="">
                <?php
$adnc = null;
$adnu = "Seleccione un usuario";
$adnco = "Seleccione un usuario";
$adte = 000000;
$adf = null;
$adcm = "Seleccione un usuario";
$adc = null;

if (isset($_POST["bus_admin"])){
    $id_admi = $_POST['id_admin'];

    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consulta preparada con marcadores de posición
    $consulta = $conexion->prepare("SELECT * FROM administrador WHERE Numero_Cuenta = ?");

    // Verificar si la preparación de la consulta fue exitosa
    if ($consulta === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    // Vincular los parámetros
    $consulta->bind_param("i", $id_admi );

    // Ejecutar la consulta
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $adnc = $fila["Numero_Cuenta"];
            $adnu = $fila["Nombre_usuario"];
            $adc = $fila["Contrasena"];
            $adcm = $fila["Correo"];
            $adnco = $fila["Nombre_Completo"];
            $adte = $fila["Telefono"];
            $adf = $fila["Fecha_nacimiento"];
        }
    } else {
        $adnc = null;
        $adnu = "Seleccione otro usuario";
        $adnco = "Seleccione otro usuario";
        $adte = 000000;
        $adf = null;
        $adcm = "Seleccione otro usuario";
        $adc = null;
        echo "Error el alumno que seleccionaste no existe";
    }

    $consulta->close();
    $conexion->close();
}
?>
                <h4>Modificación de la información:</h4>
                NOTA: solo ingrese la informacion en los campos que desea modificar
                
                <label for="user_admin">Nombre de usuario:</label>
                <input type="text" name="username_admin" value="<?php echo $adnu; ?>" id="user_admin" placeholder="Ingrese un usuario" onkeypress="validarAlfanumerico(event)"><br>

                <label for="nombre_admin">Nombre completo:</label>
                <input type="text" id="nombre_admin" name="nombre_admin" value="<?php echo $adnco; ?>" placeholder="Ingrese nombre y apellido" onkeypress="validarTexto(event)"><br>

                <label for="password3">Contraseña para usuario:</label>
                    <div id="generar_password">
                        <input type="text" id="password3" name="Contra_admi" value="<?php echo $adc; ?>" placeholder="Ingrese manualmente o genere una" maxlength="12" minlength="12">
                    <button type="button" id="btn_generarPassword" onclick="generarContraseña3()">Generar Contraseña</button>

                </div><br> 

                    <label for="correo_admin">Correo Electrónico:</label>
                <input type="text" id="correo_admin" name="Correo_admin" value="<?php echo $adcm; ?>" placeholder="usuario@proveedor.tipo"><br>

                <label for="telefono_admin">Teléfono</label>
                <input type="text" id="telefono_admin" name="telefono_admin" value="<?php echo $adte; ?>" pattern="[0-9]{10}" maxlength="10" placeholder="(Código de área) Número sin espacios" onkeypress="validarNumeros(event)"><br>

                <label for="fecha_admin">Fecha de nacimiento: </label>
                <input type="date" id="fecha_admin" name="nacimiento_admin" value="<?php echo $adf; ?>" min="1922-01-01" max="2020-01-01"><br>

                <input type="hidden" id="" name="id_ad" value="<?php echo $adnc; ?>">
                <!-- Botón de envío para el formulario 3 -->
                <input type="submit" value="Enviar" name="mod_admi">
                </form>

                <?php
if (isset($_POST["mod_admi"])) {
    $id = $_POST['id_ad'];
    $user = $_POST['username_admin'];
    $nombre = $_POST['nombre_admin'];
    $contra = $_POST['Contra_admi'];
    $correo = $_POST['Correo_admin'];
    $tel = $_POST['telefono_admin'];
    $afech = $_POST['nacimiento_admin'];
    $campos = 0;

    // Establecer la conexión a la base de datos
    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }



    if ($I_numero_cuenta == $id) {
        echo "<h3>ERROR: no puedes modificar Tus propios datos </h3>";
    } else {
        // Actualizar los campos si no hubo errores
        if (!empty($user)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Nombre_usuario=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $user, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el nombre de usuario: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($nombre)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Nombre_Completo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $nombre, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el nombre completo: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($contra)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Contrasena=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $contra, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar la contraseña: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($correo)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Correo=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $correo, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el correo: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($tel)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Telefono=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $tel, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el número de teléfono: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($tel)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Telefono=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $tel, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar el número de teléfono: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if (!empty($afech)) {
            $consulta = $conexion->prepare("UPDATE administrador SET Fecha_nacimiento=? WHERE Numero_Cuenta=?");
            $consulta->bind_param("si", $afech, $id);
            if ($consulta->execute() === TRUE) {
                $campos++;
            } else {
                echo "<h3>Error al modificar la fecha de nacimiento: " . $conexion->error . "</h3>";
            }
            $consulta->close();
        }

        if ($campos > 0) {
            echo "<h3>La información ha sido modificada con éxito</h3>";
        }
    }

    // Cerrar la conexión
    $conexion->close();
}
?>
            </div>

        </div>
        <!-- Fin de formulario para ingresar nuevo usuario -->
    </section>
    
    <!-- Script JavaScript para controlar la visibilidad de los formularios -->
    <script>
    // Función para mostrar el formulario correspondiente según la opción seleccionada
    function mostrarFormulario() {
        // Obtener el valor de la opción seleccionada
        var opcion = document.querySelector('input[name="opcion"]:checked').value;
        // Mostrar el formulario 1 si la opción es 'opcion1', de lo contrario ocultarlo
        document.getElementById('formulario1').style.display = (opcion === 'opcion1') ? 'block' : 'none';
        // Mostrar el formulario 2 si la opción es 'opcion2', de lo contrario ocultarlo
        document.getElementById('formulario2').style.display = (opcion === 'opcion2') ? 'block' : 'none';
        // Mostrar el formulario 3 si la opción es 'opcion3', de lo contrario ocultarlo
        document.getElementById('formulario3').style.display = (opcion === 'opcion3') ? 'block' : 'none';
    }
    function generarContraseña() {
        var contraseña = '';
        var caracteres = 'ABCDEFGHIJKLMNÑOPQRSTUVWXYZabcdefghijklmnñopqrstuvwxyz0123456789';
        var longitud = 10;
        for (var i = 0; i < longitud; i++) {
            var indice = Math.floor(Math.random() * caracteres.length);
            contraseña += caracteres.charAt(indice);
        }
        document.getElementById("password").value = contraseña;
    }
    function generarContraseña2() {
        var contraseña = '';
        var caracteres = 'ABCDEFGHIJKLMNÑOPQRSTUVWXYZabcdefghijklmnñopqrstuvwxyz0123456789';
        var longitud = 10;
        for (var i = 0; i < longitud; i++) {
            var indice = Math.floor(Math.random() * caracteres.length);
            contraseña += caracteres.charAt(indice);
        }
        document.getElementById("password2").value = contraseña;
    }
    function generarContraseña3() {
        var contraseña = '';
        var caracteres = 'ABCDEFGHIJKLMNÑOPQRSTUVWXYZabcdefghijklmnñopqrstuvwxyz0123456789';
        var longitud = 10;
        for (var i = 0; i < longitud; i++) {
            var indice = Math.floor(Math.random() * caracteres.length);
            contraseña += caracteres.charAt(indice);
        }
        document.getElementById("password3").value = contraseña;
    }
    </script>

    <script src="Styles_JS\Contrasena_Aleatoria.js"></script>
    <script src="Styles_JS/Icono_Hamburguesa.js"></script>

</body>
</html>
