<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Justificar asistencias de los alumnos</title>

    <!-- Estilos CSS -->
    <link rel="stylesheet" href="Styles_JS/Estilos_ListaCalificaciones.css">
</head>
<body>
<header>
    <!-- Encabezado de la página -->
    <div id="logo">
        <div id="Elementos_Logo">
            <img src="Imagenes/LogoCM.png" alt="Logo del Colegio Montellano">
            <p>Colegio<br>Montellano</p>
        </div>
    </div>
    <!-- Menú de navegación -->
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
    <!-- Menú lateral -->
    <div id="menu_lateral">
        <!-- Icono de menú hamburguesa -->
        <div id="icono_hamburgesa">
            <div id="barras_icono">
                <span class="linea1_menu"></span>
                <span class="linea2_menu"></span>
                <span class="linea3_menu"></span>
            </div>
        </div>
        <!-- Menú lateral -->
        <nav id="menu_hamburguesa">
            <h3>Menú</h3>
            <ul>
					<li><a href="Alta_Usuario_MK4.php"><button>Alta de un usuario</button></a></li>
					<li><a href="Alta_Asignatura_MK4.php"><button>Alta de asignatura</button></a></li>
					<li><a href="matricular_en_asignatura_MK4.php"><button>Matricular alumnos en asignatura</button></a></li>
					<li><a href="mod_user_MK4.php"><button>Modificar datos de alumnos</button></a></li>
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
    <!-- Contenido principal -->
    <div id="contenido">
        <div id="asignaturas">
            <!-- Formulario de búsqueda de alumnos -->
            <h3>Asignaturas</h3>
            <form action="" method="post">
                <div id="Elemento">
                    <label for="alumnos">Seleccione un alumno para buscar sus faltas:</label>
                    <select name="Id_alumno" id="alumnos">
                        <?php
                        // Establecer la conexión a la base de datos
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                        // Comprobar la conexión
                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        // Consulta SQL para obtener los datos de los alumnos
                        $consulta = "SELECT Numero_Cuenta, Nombre_Completo FROM Alumno";

                        // Ejecutar la consulta
                        $resultado = $conexion->query($consulta);

                        // Verificar si se obtuvieron resultados
                        if ($resultado->num_rows > 0) {
                            // Iterar sobre los resultados y generar las opciones del select
                            while ($fila = $resultado->fetch_assoc()) {
                                echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"] ."</option>";
                            }
                        } else {
                            echo "<option value=''>No hay elementos disponibles</option>";
                        }

                        // Cerrar la conexión
                        $conexion->close();
                        ?>
                    </select>
                </div>
                <input type="submit" id="btn_selectAsignatura" name="bus_fal" value="Buscar faltas">
            </form>
        </div>

        <div id="listas_alumnos">
            <!-- Lista de faltas justificadas -->
            <h3>Justificar Faltas</h3>
            <div id="tabla">
                <div id="scroll">
                    <table>
                        <thead>
                            <tr>
							<th>ID Asistencia</th>
							<th>Fecha</th>
							<th>Estado</th>
							<th>Materia</th>
                            </tr>
                        </thead>
                        <tbody>
						<?php
if (isset($_POST["bus_fal"])) {
    $id_alumno = $_POST['Id_alumno'];

    // Establecer la conexión a la base de datos
    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consulta SQL para obtener los datos de las faltas
    $consulta = $conexion->prepare("SELECT a.Id_Asistencia, a.Fecha, a.Justificado, s.Nombre AS Asignatura FROM  Asistencias a JOIN  Asignatura s ON a.Id_Asignatura = s.Id_Asignatura WHERE  a.Id_Alumno = ?;");
    
    // Comprobar si la preparación fue exitosa
    if ($consulta === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    // Vincular el parámetro
    $consulta->bind_param("i", $id_alumno);

    // Ejecutar la consulta
    $consulta->execute();

    // Obtener el resultado de la consulta
    $resultado = $consulta->get_result();

    // Comprobar si hay resultados
if ($resultado->num_rows > 0) {
    // Iterar sobre los resultados y generar las filas de la tabla
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $fila["Id_Asistencia"] . "</td>";
        echo "<td>" . $fila["Fecha"] . "</td>";
        if ($fila["Justificado"] == 1) {
            echo "<td>Justificado</td>";
        } else {
            echo "<td>No Justificado</td>";
        }
        echo "<td>" . $fila["Asignatura"] . "</td>"; // Corrección aquí
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No hay faltas registradas para este alumno.</td></tr>";
}

    // Cerrar la consulta y la conexión
    $consulta->close();
    $conexion->close();
}
?>
                        </tbody>
                    </table>


                </div>
            </div>

			<form action="" method="post">
				<div id="Elemento">
					<label for="alumnos">Ingrese el id de la asistencia que desea justificar:</label>
					<input type="text" id="alumnos" name="ID_Asistencia", placeholder="ID_Asistencia de asistencia">
				</div>
				<input type="submit" id="btn_selectAsignatura" value="Seleccionar" name="jut_fal">
			</form>
			<?php
			if (isset($_POST["jut_fal"])) {
				// ID de la asistencia 
$id_asistencia = $_POST['ID_Asistencia'];

// Establecer la conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "Base_SICAM");

// Comprobar la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Preparar la consulta SQL
$consulta = $conexion->prepare("UPDATE Asistencias SET Justificado = 1 WHERE Id_Asistencia = ?");

// Comprobar si la preparación fue exitosa
if ($consulta === false) {
    die("Error en la preparación de la consulta: " . $conexion->error);
}

// Vincular el parámetro
$consulta->bind_param("i", $id_asistencia);

// Ejecutar la consulta
if ($consulta->execute()) {
    echo "Estado de asistencia se a justificado correctamente.";
} else {
    echo "Error al actualizar el estado de asistencia: " . $conexion->error;
}

// Cerrar la consulta y la conexión
$consulta->close();
$conexion->close();
			}
			?>
        </div>
</section>

<script src="Styles_JS/Icono_Hamburguesa.js"></script>
<script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>