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
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Modificar faltas de asistencias</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_PonerCalificaciones.css">
</head>
<body>
	<header> <!--Encabezado de la página, donde ira el logo de la página-->
		<!--Logo del Colegio-->
		<div id="logo">
			<div id="Elementos_Logo">
				<img src="Imagenes/LogoCM.png" alt="Logo del Colegio Montellano">
				<p>Colegio<br>Montellano</p>
			</div>
		</div>
		<!--Cierre del contenedor del logo y apertura del de menú-->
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
		<!--Cierre del menú de navegación-->
	</header>

	<section class="seccion_principal">
		<!--Menú Lateral de la sección principal-->
		<div id="menu_lateral">
			<!--Icono de menú hamburguesa para celulares-->
			<div id="icono_hamburgesa">
				<div id="barras_icono">
					<span class="linea1_menu"></span>
					<span class="linea2_menu"></span>
					<span class="linea3_menu"></span>
				</div>
			</div>
			<!--Fin de creación del icono de menú hamburguesa para celulares-->
			<!--Inicio del menú lateral-->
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
		<!--Fin del Menú Lateral de la sección principal-->
        <!--Espacio para los botones con las asignaturas del usuario profesor y resultados-->
		<div id="contenido">
			<div id="asignaturas">
				<!--Formulario de asignaturas--> 
				<h3>Modificar las faltas de asistencia</h3>
				<form action="" method="post">
                    <div id="Elemento">
                        <label for="asignaturasProf">Seleccione una asignatura:</label>
                        <select name="asignaturasProf" id="asignaturasProf" required tabindex="1">
						<?php
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT Asignatura.Id_Asignatura, Asignatura.Nombre FROM Asignatura INNER JOIN Imparten ON Asignatura.Id_Asignatura = Imparten.Id_Asignatura WHERE Imparten.Id_Profesor = $numero_cuenta;";
                            // Ejecutar la consulta
                            $resultado = $conexion->query($consulta);
                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] ."</option>";
                                }
                            } else {
                                echo "<option value=''>No hay asignaturas disponibles</option>";
                            }
                            // Cerrar la conexión
                            $conexion->close();
                    ?>
                        </select>
                    </div>
                    <input type="submit" id="btn_Justificarfalta" value="Buscar alumnos" name="bus_a" tabindex="5">
                    
                </form>
                <form action="" method="post">
                <div id="Elemento">
					<label for="alumnos">Seleccione un alumno:</label>
					<select name="alumnos" id="alumnos" required tabindex="2">
					<?php
                    $id_asignatura=0;
                    if(isset($_POST['bus_a'])){
                        $id_asignatura = $_POST["asignaturasProf"];
                        // Establecer la conexión a la base de datos
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                        // Comprobar la conexión
                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        // Consulta SQL para obtener los datos
                        $consulta = "SELECT Alumno.Numero_Cuenta, Alumno.Nombre_Completo FROM Alumno INNER JOIN Asignados ON Alumno.Numero_Cuenta = Asignados.Id_Alumno WHERE Asignados.Id_Asignatura = $id_asignatura;";

                        // Ejecutar la consulta
                        $resultado = $conexion->query($consulta);

                        // Verificar si se obtuvieron resultados
                        if ($resultado->num_rows > 0) {
                            // Iterar sobre los resultados y generar las opciones del select
                            while ($fila = $resultado->fetch_assoc()) {
                                echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"] . "</option>";
                            }
                        } else {
                            echo "<option value=''>No hay alumnos matriculados en esta materia</option>";
                        }
                        // Cerrar la conexión
                        $conexion->close();
                    }
                    echo "<option value=''>Seleccione una materia primero para ver los alumnos</option>";
                    ?>
					</select>
                </div>
                <input type="hidden" name="id_asig" value="<?php echo $id_asignatura; ?>">
                <input type="submit" id="btn_Justificarfalta" value="Buscar faltas" name="bus_f" tabindex="5">
				
                </form>
                <form action="" method="post">
                <div id="Elemento">
					<label for="fechafalta">Seleccione la fecha de la falta:</label>
					<select name="fechafalta" id="fechafalta" required tabindex="3">
                        <!--TODO Aquí van a poner los horarios que tiene la materia-->
						<?php
                        if(isset($_POST['bus_f'])){
                            $id_asig = $_POST["id_asig"];
                            $id_alumno = $_POST["alumnos"];
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }

                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT Asistencias.Id_Asistencia, Asistencias.Fecha, Asistencias.Hora FROM Asistencias WHERE Asistencias.Id_Alumno = $id_alumno AND Asistencias.Id_Asignatura = $id_asig AND Asistencias.Justificado = 0;";

                            // Ejecutar la consulta
                            $resultado = $conexion->query($consulta);

                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Asistencia"] . "'> del dia: " . $fila["Fecha"] . " a las:" . $fila["Hora"] . " horas</option>";
                                }
                            } else {
                                echo "<option value=''>No hay asistencias disponibles</option>";
                            }
                            // Cerrar la conexión
                            $conexion->close();
                        }
                        echo "<option value=''>Seleccione un alumno primero para ver sus faltas</option>";
                    ?>
					</select>
				</div>
                
                <!--Aqui se ingresa las faltas, todas las asistencias se ponen en true a menos que se-->
                <!--ponga falta por medio de este formulario-->
                <input type="hidden" name="id_al" value="<?php echo $id_alumno; ?>">
                <input type="hidden" name="id_as" value="<?php echo $id_asig; ?>">
				<input type="submit" id="btn_Justificarfalta" value="Quitar falta" name="baja" tabindex="5">
				</form>
				<?php
                if(isset($_POST['baja'])){
                    $id_asg = $_POST['id_as'];
                    $id_alm = $_POST['id_al'];
                    $id_fal = $_POST['fechafalta'];

                    // Establecer la conexión a la base de datos

                    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                    // Comprobar la conexión
                    if ($conexion->connect_error) {
                        die("Error de conexión: " . $conexion->connect_error);
                    }

                    // Consulta SQL para obtener los datos
                    $consulta = "SELECT * FROM asistencias WHERE Id_Asistencia='$id_fal' AND Id_Alumno='$id_alm' AND Id_Asignatura='$id_asg';";

                    // Ejecutar la consulta
                    $resultado = $conexion->query($consulta);

                    // Verificar si se obtuvieron resultados
                    if ($resultado->num_rows > 0) {
                        $consulta2 = "DELETE FROM asistencias WHERE Id_Asistencia='$id_fal' AND Id_Alumno='$id_alm' AND Id_Asignatura='$id_asg';";
                        if ($conexion->query($consulta2) === TRUE) {
                            echo "<h3>falta eliminada correctamente.</h3>";
                        } else{
                            echo "<h3>Error: al eliminar la falta</h3>";
                        }
                    } else {
                        echo "<h3>Error: los parametros seleccionados no coinciden entre si</h3>";
                    }
                    // Cerrar la conexión
                    $conexion->close();
                }
                ?>
			</div>
            <!--Fin de espacio de selección de asignaturas-->
		</div>
        <!--Fin de espacio para funcion-->

	</section>
	


	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>