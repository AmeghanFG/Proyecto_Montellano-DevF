<?php

 //Pasar a variables los datos del usuario logiado
 session_start();
 $nombre_completo = $_SESSION['nombre_completo'];
 $correo = $_SESSION['correo'];
 $telefono = $_SESSION['telefono'];
 $numero_cuenta = $_SESSION['cuenta'];
 $nombre_usuario = $_SESSION['nombre_usuario'];
 $fecha_nacimiento = $_SESSION['fecha_nacimiento'];

  //echo "<script>alert('Bienvenido profesor: ".$nombre_completo."')</script>";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Ingreso de faltas de asistencia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Styles_JS/Estilos_PonerCalificaciones.css">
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
					<li><a href="ListarAlumnos_MK3.php"><button>Listado de alumnos</button></a></li>
					<li><a href="ListarProfesoresUP.php"><button>Profesores del campus</button></a></li>
					<li><a href="ListarFaltasAsistenciasUP_MK2.php"><button>Faltas de Asistencia</button></a></li>
					<li><a href="PonerCalificaciones_MK4.php"><button>Calificar</button></a></li>
					<li><a href="PonerFaltas_MK3.php"><button>Ingresar faltas de asistencia</button></a></li>
					<li><a href="Mod_Calificaciones_MK6.php"><button>Modificar calificaciones</button></a></li>
					<li><a href="ModificarFaltas_MK4.php"><button>Modificar faltas</button></a></li>
                    <li><a href="Profesor.php"><button>Volver atrás</button></a></li>
					<li id="cerrar_sesion"><a href="Index.php"><button>Cerrar Sesión</button></a></li>
				</ul>
            </nav>
        </div>

        <div id="contenido">
            <div id="asignaturas">
                <h3>Faltas de asistencia</h3>
                <form id="faltaAsistenciaForm" action="" method="post">
                    <div id="Elemento">
                        <label for="asignaturasProf">Seleccione una asignatura:</label>
                        <select name="asignatura" id="asignaturasProf" required tabindex="1">
                        <?php
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT asignatura.Id_Asignatura, asignatura.Nombre FROM asignatura JOIN imparten ON asignatura.Id_Asignatura = imparten.Id_Asignatura WHERE imparten.Id_Profesor = $numero_cuenta;";
                            // Ejecutar la consulta
                            $resultado = $conexion->query($consulta);
                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay Grupos disponibles</option>";
                            }
                            // Cerrar la conexión
                            $conexion->close();
                        ?>
                        </select>
                    </div>
                    <input type="submit" name="buscar" id="btn_Guardar" value="buscar informacion" tabindex="5">
                </form>
                <form id="faltaAsistenciaForm" action="" method="post">
                    <div id="Elemento">
                        <label for="alumnos">Seleccione un alumno:</label>
                        <?php
                        if (isset($_POST['buscar'])) {
                            $id_asignatura = $_POST['asignatura']; 
                        
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                        
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                        
                            // Consulta SQL para obtener los datos de los alumnos
                            $consulta_alumnos = $conexion->prepare("SELECT Alumno.Numero_Cuenta, Alumno.Nombre_Completo
                                                                    FROM Asignados
                                                                    JOIN Alumno ON Asignados.Id_Alumno = Alumno.Numero_Cuenta
                                                                    WHERE Asignados.Id_Asignatura = ?");
                            $consulta_alumnos->bind_param("i", $id_asignatura);
                            $consulta_alumnos->execute();
                            $resultado_alumnos = $consulta_alumnos->get_result();
                        
                            echo "<select name='alumno' id='alumnos' required tabindex='2'>";
                            if ($resultado_alumnos->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado_alumnos->fetch_assoc()) {
                                    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay alumnos disponibles</option>";
                            }
                            echo "</select>";
                            $consulta_alumnos->close();
                        
                            echo "<div id='Elemento'>";
                            echo "<label for='horario'>Seleccione el horario:</label>";
                            echo "<select name='horario' id='horario' required tabindex='3'>";
                        
                            // Consulta SQL para obtener los datos de los horarios
                            $consulta_horarios = $conexion->prepare("SELECT Id_Horarios, Dia, Hora_inicio
                                                                    FROM Horarios
                                                                    WHERE Id_Asignatura = ?");
                            $consulta_horarios->bind_param("i", $id_asignatura);
                            $consulta_horarios->execute();
                            $resultado_horarios = $consulta_horarios->get_result();
                        
                            if ($resultado_horarios->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado_horarios->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Horarios"] . "'>Día: " . $fila["Dia"] . " Hora de inicio: " . $fila["Hora_inicio"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay horarios disponibles</option>";
                            }
                            echo "</select>";
                            echo "</div>";
                        
                            $consulta_horarios->close();
                            $conexion->close();
                        }else{
                            echo "<select name='alumno' id='alumnos' required tabindex='2'>";
                            echo "<option value=''>Seleccione una asignatura primero</option>";
                            echo "</select>";
                            echo"</div>";

                            echo" <div id='Elemento'>";
                            echo"<label for='horario'>Seleccione el horario:</label>";
                        
                            echo"<select name='horario' id='horario' required tabindex=3>";
                            echo "<option value=''>Seleccione una asignatura primero</option>";
                            echo "</select>";
                        }
                        ?>

                        <label for="fecha">Seleccione una fecha:</label>
                        <input type="date" id="fecha" name="fecha" required>
                        <input type="hidden" id="" name="asig" value="<?php echo $id_asignatura; ?>">
                    </div>

                    <input type="submit" name="agregar" id="btn_Guardar" value="Poner falta" tabindex="5">
                </form>

                <?php
                if (isset($_POST['agregar'])) {
                    $id_As = $_POST['asig'];
                    $id_Al = $_POST['alumno'];
                    $id_ho = $_POST['horario'];
                    $dia;
                    $hora;
                    $fecha = $_POST['fecha'];
                    // Verificar si alguna de las variables está vacía
                    if (empty($id_As) || empty($id_Al) || empty($id_ho)) {
                        echo "Por favor, asegúrate de que todos los campos estén eleccionados.";
                    }else{
                        // Establecer la conexión a la base de datos
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                        
                        // Comprobar la conexión
                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        // Consulta SQL para obtener los datos de los horarios
                        $consulta_horarios = $conexion->prepare("SELECT Dia, Hora_inicio FROM Horarios WHERE Id_Horarios = ?");
                        $consulta_horarios->bind_param("i", $id_ho);
                        $consulta_horarios->execute();
                        $resultado_horarios = $consulta_horarios->get_result();

                        if ($resultado_horarios->num_rows > 0) {
                            while ($fila = $resultado_horarios->fetch_assoc()) {
                                $dia = $fila["Dia"];
                                $hora = $fila["Hora_inicio"];
                            }
                            $consulta = $conexion->prepare("INSERT INTO Asistencias (Id_Alumno, Id_Asignatura, Fecha, Hora, Asistencia, Justificado) VALUES (?, ?, ?, ?, FALSE, FALSE)");
                            $consulta->bind_param("iiss", $id_Al, $id_As, $fecha, $hora);
                            if ($consulta->execute()) {
                                echo "<h3>La información ha sido guardada con éxito</h3>";
                            } else {
                                echo "<h3>Error al guardar las calificaciones: " . $conexion->error . "</h3>";
                            }
                            $consulta->close();
                        }
                        $consulta_horarios->close();
                        $conexion->close();
                    }
                }
                ?>

            </div>
        </div>
    </section>

    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
    <script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>
