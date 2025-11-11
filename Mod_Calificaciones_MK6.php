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
	<title>Modificación de calificaciones</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_PonerCalificaciones.css">

    <script>
        function validarNumeros(event) {
    var charCode = event.charCode;
    // Permitir números (códigos de 48 a 57) y el punto decimal (código 46)
    if ((charCode < 48 || charCode > 57) && charCode !== 46) {
        // Impedir el ingreso de caracteres que no sean números ni el punto decimal
        event.preventDefault();
        alert("Solo se permiten números y el punto decimal en este campo.");
    }
}
    </script>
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
				<h3>Modificación de calificacions</h3>
				<form action="" method="post">
				<div id="Elementeo">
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
                    <input type="submit" id="btn_GuardarCambios" value="Buscar alumnos" name="busalu" tabindex="6">
				</div>
                </form>
                <form action="" method="post">
                <div id="Elemento">
					<label for="alumnos">Seleccione una alumno:</label>
					<select name="alumnos" id="alumnos" required tabindex="2">
					<?php
                    if (isset($_POST["busalu"])){
                        $id_asinatura = $_POST['asignaturasProf'];
                        // Establecer la conexión a la base de datos
            		    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

            		    // Comprobar la conexión
           			    if ($conexion->connect_error) {
                		    die("Error de conexión: " . $conexion->connect_error);
            		    }

            		    // Consulta SQL para obtener los datos
            		    $consulta = "SELECT Alumno.Numero_Cuenta, Alumno.Nombre_Completo
                        FROM Asignados
                        JOIN Alumno ON Asignados.Id_Alumno = Alumno.Numero_Cuenta
                        WHERE Asignados.Id_Asignatura = $id_asinatura;";

            		    // Ejecutar la consulta
            		    $resultado = $conexion->query($consulta);

            		    // Verificar si se obtuvieron resultados
            		    if ($resultado->num_rows > 0) {
               			    // Iterar sobre los resultados y generar las opciones del select
                		    while ($fila = $resultado->fetch_assoc()) {
                    		    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"] . "</option>";
                		    }
            		    } else {
                		    echo "<option value=''>no hay alumnos disponibles</option>";
            		    }
            		    // Cerrar la conexión
            		    $conexion->close();
                    }else{
                        echo "<option value=''>Seleccione una asignatura para ver los alumnos disponibles</option>";
                    }
                    ?>
					</select>
                    <input type="hidden" id="" name="asigna" value="<?php echo $id_asinatura; ?>">
					<input type="submit" id="btn_GuardarCambios" value="Buscar Calificaciones" name="bus" tabindex="6">
				</div> <br>
				</form>
			</div>
			<div id="asignaturas">
				<?php
				if (isset($_POST["bus"])){
					$id_asignatura = $_POST['asigna'];
    				$id_alumno = $_POST['alumnos'];

    				$conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    				// Comprobar la conexión
    				if ($conexion->connect_error) {
        				die("Error de conexión: " . $conexion->connect_error);
    				}

    				// Consulta preparada con marcadores de posición
    				$consulta = $conexion->prepare("SELECT e.ID_Evaluacion, e.Parcial1, e.Parcial2, e.Parcial3 FROM Evaluaciones e JOIN Alumno a ON e.Id_Alumno = a.Numero_Cuenta JOIN Asignatura asig ON e.Id_Asignatura = asig.Id_Asignatura WHERE a.Numero_Cuenta = ? AND asig.Id_Asignatura = ?");

    				// Verificar si la preparación de la consulta fue exitosa
    				if ($consulta === false) {
        				die("Error en la preparación de la consulta: " . $conexion->error);
    				}

    				// Vincular los parámetros
    				$consulta->bind_param("ii", $id_alumno, $id_asignatura);

    				// Ejecutar la consulta
    				$consulta->execute();
    				$resultado = $consulta->get_result();

    				if ($resultado->num_rows > 0) {
        				while ($fila = $resultado->fetch_assoc()) {
            				$id_cal = $fila["ID_Evaluacion"];
            				$cal1 = $fila["Parcial1"];
            				$cal2 = $fila["Parcial2"];
           					$cal3 = $fila["Parcial3"];
        				}
    				} else {
        				$id_cal = null;
        				$cal1 = 0;
        				$cal2 = 0;
        				$cal3 = 0;
        				echo "NO HAY CALIFICACIONES DE ESE ALUMNO EN ESA MATERIA";
    				}

    				$consulta->close();
    				$conexion->close();
				}
				?>	
                <form action="" method="post">

                <input type="hidden" id="id_evalua" name="id_evalua" value="<?php echo $id_cal; ?>">

                <div id="Elemento">
					<label for="parcial1">Parcial 1:</label>
					<input type="number" name="parcial1" value="<?php echo $cal1; ?>" id="calificacion" min="0" max="10" step=".1" tabindex="3" placeholder="9.8" onkeypress="validarNumeros(event)">
				</div>

                <div id="Elemento">
					<label for="parcial2">Parcial 2:</label>
					<input type="number" name="parcial2" value="<?php echo $cal2; ?>" id="parcial2" min="0" max="10" step=".1" tabindex="4" placeholder="9" onkeypress="validarNumeros(event)">
				</div>

                <div id="Elemento">
					<label for="parcial3">Parcial 3:</label>
					<input type="number" name="parcial3" value="<?php echo $cal3; ?>" id="parcial3" min="0" max="10" step=".1" tabindex="5" placeholder="10" onkeypress="validarNumeros(event)">
				</div>
                
					<input type="submit" id="btn_GuardarCambios" value="Guardar cambios" name="mod" tabindex="6">
				</form>
				<?php
				if (isset($_POST["mod"])){			
					$id = $_POST['id_evalua'];
					$p1 = $_POST['parcial1'];
                    $p2 = $_POST['parcial2'];
                    $p3 = $_POST['parcial3'];
					$campos=0;
					$promedio=0;


					$conexion = new mysqli("localhost", "root", "", "Base_SICAM");
					// Comprobar la conexión
					if ($conexion->connect_error) {
						die("Error de conexión: " . $conexion->connect_error);
					}

					if ($id !== null) {
					if(!empty($p1)) {
						$consulta = "UPDATE Evaluaciones SET Parcial1 ='$p1' WHERE ID_Evaluacion = $id;";
						if ($conexion->query($consulta) === TRUE) {
							$campos = $campos +1;
							$promedio = $promedio + $p1;
						} else {
							echo "<h3>Error al modificar la primer parcial" . $conexion->error ."</h3>";
						}
					}else{
						echo "<h3>Error el campo de la primera calificacion esta vacio</h3>";
					}

					if(!empty($p2)) {
						$consulta = "UPDATE Evaluaciones SET Parcial2 ='$p2' WHERE ID_Evaluacion = $id;";
						if ($conexion->query($consulta) === TRUE) {
							$campos = $campos +1;
							$promedio = $promedio + $p2;
						} else {
							echo "<h3>Error al modificar la segunda parcial" . $conexion->error ."</h3>";
						}
					}else{
						echo "<h3>Error el campo de la segunda calificacion esta vacio</h3>";
					}

					if(!empty($p3)) {
						$consulta = "UPDATE Evaluaciones SET Parcial3 ='$p3' WHERE ID_Evaluacion = $id;";
						if ($conexion->query($consulta) === TRUE) {
							$campos = $campos +1;
							$promedio = $promedio + $p3;
						} else {
							echo "<h3>Error al modificar la tercera parcial" . $conexion->error ."</h3>";
						}
					}else{
						echo "<h3>Error el campo de la tercera calificacion esta vacio</h3>";
					}

					if($campos > 0){
						$promedio = $promedio/3;
            			$consulta = "UPDATE Evaluaciones SET Calificacion_final = $promedio  WHERE ID_Evaluacion = $id;";
            			if ($conexion->query($consulta) === TRUE) {
                			$campos = $campos + 1;
							echo "<script> alert( 'La informacion ha sifo modificada con exito'); </script>";
            			} else {
                		echo "<h3>Error al modificar calificación total: " . $conexion->error . "</h3>";
            			}
            			$campos = 0;
        			}
					}
					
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