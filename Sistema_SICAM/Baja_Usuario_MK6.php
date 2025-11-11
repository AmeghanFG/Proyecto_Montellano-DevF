<?php

 //Pasar a variables los datos del usuario logiado
 session_start();
 $nombre_completo = $_SESSION['nombre_completo'];
 $correo = $_SESSION['correo'];
 $telefono = $_SESSION['telefono'];
 $numero_cuenta = $_SESSION['cuenta'];
 $nombre_usuario = $_SESSION['nombre_usuario'];
 $fecha_nacimiento = $_SESSION['fecha_nacimiento'];

 
  //echo "<script>alert('Bienvenido admintrador: ".$nombre_completo."')</script>";


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Bajar usuario del sistema</title>

    <!-- Enlace de fuentes de Google Fonts: Gabarito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="Styles_JS/Estilos_BajaUsers.css">
</head>
<body>
    <header>
        <div id="logo">
            <div id="Elementos_Logo">
                <img src="Imagenes/LogoCM.png" alt="Logo del Colegio Montellano">
                <p>Colegio<br>Montellano</p>
            </div>
        </div>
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
    </header>

    <section class="seccion_principal">
        <div id="menu_lateral">
            <div id="icono_hamburgesa">
                <div id="barras_icono">
                    <span class="linea1_menu"></span>
                    <span class="linea2_menu"></span>
                    <span class="linea3_menu"></span>
                </div>
            </div>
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

        <div id="formulario">
            <h3>Dar de baja a un usuario</h3><br>
            <form action="" method="POST" id="form_BorrarUser">
    
    <div id="Elemento">
        <label for="ideliminar">Seleccione el tipo de usuario que va a eliminar  </label>
        <select id="ideliminar" name="tabla">
            <option value='administrador'>Administrador</option>
            <option value='profesor'>Maestro</option>
            <option value='alumno'>Alumno</option>
        </select>
        <br>
    </div>
    <div id="Elemento">
        <label for="identificador">Ingrese el número de cuenta o identificador del usuario a eliminar:</label>
        <input type="text" id="ideliminar" name="ideliminar" placeholder="Ingrese el número de cuenta" pattern="[0-9]+" maxlength="10" required tabindex="1">
    </div>
    <button id="btn_borraruser" type="submit" tabindex="2" name="eliminar">Borrar usuario</button>
</form>
        <?php
            if (isset($_POST["eliminar"]))
            {
                $id_usuario = $_POST["ideliminar"];
                $tabla = $_POST["tabla"];
                $toc = 0;
                // Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }

                if ($tabla == 'administrador'){

                    if ($id_usuario ==  $numero_cuenta) {
                        echo "ERROR no puedes eliminarte a ti mismo";
                    }
                    else{
                        $stmt = $conexion->prepare("DELETE FROM Aceptados WHERE ID_Administra = ?");
                        $stmt->bind_param("i", $id_usuario);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;

                        $stmt = $conexion->prepare("DELETE FROM Administrador WHERE Numero_Cuenta = ?");
                        $stmt->bind_param("i", $id_usuario);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
                    }
                }

                if ($tabla == 'profesor'){
                    $stmt = $conexion->prepare("DELETE FROM Imparten WHERE Id_Profesor = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;

                    $stmt = $conexion->prepare("DELETE FROM Horarios WHERE Id_Profesor = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;

                    $stmt = $conexion->prepare("DELETE FROM Profesor WHERE Numero_Cuenta = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;
                }

                if ($tabla == 'alumno'){
                    $stmt = $conexion->prepare("DELETE FROM Justificantes WHERE ID_Alumno = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;

                    $stmt = $conexion->prepare("DELETE FROM Asistencias WHERE Id_Alumno = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;

                    $stmt = $conexion->prepare("DELETE FROM Asignados WHERE Id_Alumno = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;

                    $stmt = $conexion->prepare("DELETE FROM Evaluaciones WHERE Id_Alumno = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;

                    $stmt = $conexion->prepare("DELETE FROM Alumno WHERE Numero_Cuenta = ?");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $stmt->close();
                    $toc=$toc+1;
                }

                if ($toc>0) {
                    echo "El usuario eliminado correctamente.";
                } else {
                    echo "Error al eliminar el usuario : " . $conexion->error;
                }

                // Cerrar la conexión
                $conexion->close();
            }
        ?>

        </div>
    </section>

    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
    <script src="Styles_JS/Ventanas_emergentes.js"></script>
</body>
</html>
