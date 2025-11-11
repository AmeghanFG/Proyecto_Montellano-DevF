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
    <title>Lista de Alumnos</title>
    <link rel="stylesheet" href="Styles_JS/Estilos_ListarAlumnosP.css">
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
                <h3>Selecciona una asignatura para listarlos</h3>
                <div id="botones_asignaturas">
                    <form action="" method="post" id="mod_Asignatura">
                    <select id="asignatura_a_buscar" name="grupo_a_buscar" required tabindex="6"> 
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
                    <input type="submit" id="btn_Modificar_asignatura" value="Buscar" name="buscar" tabindex="5">
                    </form>
                </div>
            </div>
            <div id="listas_alumnos">
                <h3>Alumnos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No. Cuenta</th>
                            <th>Nombre completo</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (isset($_POST["buscar"])) {
                        $id_asig = $_POST['grupo_a_buscar'];

                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }

                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT Alumno.Numero_Cuenta, Alumno.Nombre_Completo
                            FROM Asignados
                            JOIN Alumno ON Asignados.Id_Alumno = Alumno.Numero_Cuenta
                            JOIN Imparten ON Asignados.Id_Asignatura = Imparten.Id_Asignatura
                            JOIN Profesor ON Imparten.Id_Profesor = Profesor.Numero_Cuenta
                            WHERE Asignados.Id_Asignatura = $id_asig
                            AND Profesor.Numero_Cuenta = $numero_cuenta;";

                            // Ejecutar la consulta
                            $resultado = $conexion->query($consulta);

                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $fila["Numero_Cuenta"] . "</td>";
                                    echo "<td>" . $fila["Nombre_Completo"] . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>";
                                echo "<td>No hay id disponibles</td>";
                                echo "<td>No hay nombres disponibles</td>";
                                echo "</tr>";
                            }

                            // Cerrar la conexión
                            $conexion->close();
                    }else {
                        echo "<tr>";
                        echo "<td>No hay id disponibles</td>";
                        echo "<td>No hay nombres disponibles</td>";
                        echo "</tr>";
                    }

                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        
    </script>

    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
    <script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>
