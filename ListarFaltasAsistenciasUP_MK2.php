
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
	<title>Lista de faltas de asistencia</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_ListarFaltasUP.css">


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
				<h3>Asignaturas</h3>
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
                            $consulta = "SELECT asignatura.Id_Asignatura, asignatura.Nombre FROM asignatura JOIN imparten ON asignatura.Id_Asignatura = imparten.Id_Asignatura WHERE imparten.Id_Profesor = $numero_cuenta;";
                            // Ejecutar la consulta
                            $resultado = $conexion->query($consulta);
                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {

								//Opción para elegir todas las asignaturas
								echo"<option value = 0 >Todas la materias</option>";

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
					<input type="submit" id="btn_selectAsignatura" name="buscar" value="Seleccionar">
				</form>

			</div>
	
			<div id="listas_alumnos">
			<!--Espacio para la lista de alumnos-->	
			<h3>Faltas de asistencia</h3>
				<div id="tabla">
					<div id="scroll">
						<table>
							<!--Cabecera de la tabla-->
							<!--TODO: Aqui poner el php echo...-->
							<thead>
								<tr> <!--Nota: tr define una fila de celdas en una tabla-->
									<th>No. Cuenta</th> <!--th es una celta tipo encabezado-->
									<th>Nombre completo</th>
									<th>Grado</th>
									<th>Grupo</th>
                                    <th>Faltas</th>
                                    <th>Faltas justificadas</th>
								</tr>
							</thead>
							<!--Cuerpo de la tabla-->
							<tbody>
							<?php
if (isset($_POST["buscar"])) {
    $id_asignatura = $_POST['asignaturasProf'];
    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

	if ($id_asignatura == "0") {
	
		$consulta = "
		SELECT 
			al.Numero_Cuenta, 
			al.Nombre_Completo, 
			g.Grado, 
			g.Grupo, 
			SUM(CASE WHEN a.Asistencia = 0 THEN 1 ELSE 0 END) AS Faltas_Totales,
			SUM(CASE WHEN a.Justificado = 1 THEN 1 ELSE 0 END) AS Faltas_Justificadas 
		FROM 
			asistencias a 
		JOIN 
			alumno al ON al.Numero_Cuenta = a.Id_Alumno 
		JOIN 
			Grupos g ON al.Id_Grupo = g.Id_Grupos
		JOIN  
			Asignatura m ON a.Id_Asignatura = m.Id_Asignatura 
		GROUP BY 
		al.Numero_Cuenta, al.Nombre_Completo, g.Grado, g.Grupo; ";

		$resultado = $conexion->query($consulta);

		if ($resultado->num_rows > 0) {

			while ($fila = $resultado->fetch_assoc()) {
				echo "<tr>";
				echo "<td>" . $fila["Numero_Cuenta"] . "</td>";
				echo "<td>" . $fila["Nombre_Completo"] . "</td>";
				echo "<td>" . $fila["Grado"] . "</td>";
				echo "<td>" . $fila["Grupo"] . "</td>";
				echo "<td>" . $fila["Faltas_Totales"] . "</td>";
				echo "<td>" . $fila["Faltas_Justificadas"] . "</td>";
				echo "</tr>";
			}

		} else {
			echo "<tr>";
			echo "<td colspan='6'>No hay datos disponibles</td>";
			echo "</tr>";
		}


	}else{

		//Sentencia que une las tablas de Asignatura, Alumno, Asistencias y grupos para obtener los datos de las asistencias de la materia elegida
		$consulta = "
			SELECT 
				al.Numero_Cuenta, 
				al.Nombre_Completo, 
				g.Grado, 
				g.Grupo, 
				SUM(CASE WHEN a.Asistencia = 0 THEN 1 ELSE 0 END) AS Faltas_Totales,
				SUM(CASE WHEN a.Justificado = 1 THEN 1 ELSE 0 END) AS Faltas_Justificadas 
			FROM 
				asistencias a 
			JOIN 
				alumno al ON al.Numero_Cuenta = a.Id_Alumno 
			JOIN 
				Grupos g ON al.Id_Grupo = g.Id_Grupos
			JOIN  
			Asignatura m ON a.Id_Asignatura = m.Id_Asignatura 
			WHERE 
				m.Id_Asignatura = ? 
			GROUP BY 
				al.Numero_Cuenta, al.Nombre_Completo, g.Grado, g.Grupo; ";

		//mandar la sentecia a una ejecuciónd e sentencia preparada
		if ($stmt = $conexion->prepare($consulta)) {
			$stmt->bind_param("i", $id_asignatura);
			$stmt->execute();
			$resultado = $stmt->get_result();
	
			if ($resultado->num_rows > 0) {
	
				while ($fila = $resultado->fetch_assoc()) {
					echo "<tr>";
					echo "<td>" . $fila["Numero_Cuenta"] . "</td>";
					echo "<td>" . $fila["Nombre_Completo"] . "</td>";
					echo "<td>" . $fila["Grado"] . "</td>";
					echo "<td>" . $fila["Grupo"] . "</td>";
					echo "<td>" . $fila["Faltas_Totales"] . "</td>";
					echo "<td>" . $fila["Faltas_Justificadas"] . "</td>";
					echo "</tr>";
				}
	
			} else {
				echo "<tr>";
				echo "<td colspan='6'>No hay datos disponibles</td>";
				echo "</tr>";
			}
	
			$stmt->close();

		} else {
			echo "<tr>";
			echo "<td colspan='6'>Error en la consulta</td>";
			echo "</tr>";
		}

	}
	
		
	//Cerrar la conexión
	$conexion->close();

} else {
		echo "<tr>";
		echo "<td colspan='6'>Seleccione una asignatura para ver a los alumnos y sus faltas</td>";
		echo "</tr>";
}

	
?>
							</tbody>
						
						</table>
					</div>
				</div>
	
	
			<!--Fin de espacio para la lista de alumnos-->	
			</div>
		</div>
        <!--Fin de espacio para funcion-->
	</section>
	


	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>