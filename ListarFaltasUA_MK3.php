<?php

session_start();

if (isset($_SESSION['nombre_completo'], $_SESSION['correo'], $_SESSION['telefono'], $_SESSION['cuenta'], $_SESSION['nombre_usuario'], $_SESSION['fecha_nacimiento'], $_SESSION['grupo'])) {
    $nombre_completo = $_SESSION['nombre_completo'];
    $correo = $_SESSION['correo'];
    $telefono = $_SESSION['telefono'];
    $numero_cuenta = $_SESSION['cuenta'];
    $nombre_usuario = $_SESSION['nombre_usuario'];
    $fecha_nacimiento = $_SESSION['fecha_nacimiento'];
    $grupo = $_SESSION['grupo'];
} else {
    // Redirigir o mostrar un mensaje de error
    die("No se han encontrado los datos de la sesión.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Faltas de asistencia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="Styles_JS/Estilos_FaltasUA.css">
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
					<li><a href="ConsultarHorario_MK2.php"><button>Consultar horarios</button></a></li>
					<li><a href="ListarCompañeros_MK2.php"><button>Listar compañeros de clase</button></a></li>
					<li><a href="ListarProfesoresUA_MK3.php"><button>Listar profesores</button></a></li>
					<li><a href="ListaCalificacionesUA_MK3.php"><button>listar calificaciones</button></a></li>
					<li><a href="ListarFaltasUA_MK3.php"><button>listar faltas</button></a></li>
					<li><a href="VerificarJustificantes_UA_MK3.php"><button>Verificar justificante</button></a></li>
					<li><a href="Alumno_Padre.php"><button>Volver Atras</button></a></li>
					<li id="cerrar_sesion"><a href="Index.php"><button>Cerrar Sesión</button></a></li>
				</ul>
            </nav>
        </div>

        <div id="contenido">
            <div id="asignaturas">
                <h3>Asignaturas</h3>
                <form action="" method="post">
                <div id="Elemento">
                    <label for="asignaturasProf">Seleccione una asignatura:</label>
                    <select name="asignaturasProf" id="asignaturasProf" required tabindex="1">
                    <?php
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        $consulta = $conexion->prepare("SELECT Asignatura.Id_Asignatura, Asignatura.Nombre FROM Asignados JOIN Asignatura ON Asignados.Id_Asignatura = Asignatura.Id_Asignatura WHERE Asignados.Id_Alumno = ?");
                        $consulta->bind_param("i", $numero_cuenta);

                        if ($consulta->execute()) {
                            $resultado = $consulta->get_result();
                            if ($resultado->num_rows > 0) {
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay asignaturas disponibles</option>";
                            }
                        } else {
                            echo "<option value=''>Error en la consulta</option>";
                        }

                        $conexion->close();
                    ?>
                    </select>
                </div>
                    <input type="submit" id="btn_selectAsignatura" value="Seleccionar" name="bus_fal">
                </form>
            </div>

            <div id="listas_alumnos">
                <h3>Faltas de asistencia</h3>
                <div id="tabla">
                    <div id="scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Asistencia</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["bus_fal"])) {
                                if (isset($_POST["asignaturasProf"]) && is_numeric($_POST["asignaturasProf"])) {
                                    $id_asignatura = (int) $_POST["asignaturasProf"];
                                } else {
                                    die("Asignatura inválida.");
                                }
                            
                                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            
                                if ($conexion->connect_error) {
                                    die("Error de conexión: " . $conexion->connect_error);
                                }
                            
                                $id_alumno = $numero_cuenta;
                            
                                $consulta = $conexion->prepare("SELECT a.Fecha AS Fecha, a.Asistencia AS Asistencia, a.Justificado AS Justificado FROM Asistencias a JOIN Alumno al ON a.Id_Alumno = al.Numero_Cuenta WHERE al.Numero_Cuenta = ? AND a.Id_Asignatura = ?");
                                $consulta->bind_param("ii", $id_alumno, $id_asignatura);
                            
                                if ($consulta->execute()) {
                                    $resultado = $consulta->get_result();
                            
                                    if ($resultado->num_rows > 0) {
                                        while ($fila = $resultado->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $fila["Fecha"] . "</td>";
                                            echo "<td>" . ($fila["Asistencia"] ? "Presente" : "Ausente") . "</td>";
                                            echo "<td>" . ($fila["Justificado"] ? "justificado" : "injustificado") . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr>";
                                        echo "<td>No hay faltas registradas</td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>Error en la consulta</td></tr>";
                                }
                            
                                $consulta->close();
                                $conexion->close();
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
    <script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>