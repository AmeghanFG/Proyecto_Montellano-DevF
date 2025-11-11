<!DOCTYPE html>
<html>
<head>
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Ingresar calificaciones</title>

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

				<!--Formulario de para selecionar asignaturas--> 
				<h3>Asignaturas</h3>
				<form action="" method="post">
				<div id="Elemento">
					<label for="asignaturasProf">Seleccione una asignatura:</label>
					<select name="asignaturasProf" id="asignaturasProf" required tabindex="1">
					<?php

						include("conexion_GB.php"); //Incluir archivo de la clase conexion 
						$obj_conexion = new conexion(); //Crear objeto de conexion con la base de datos

						// Iniciar la sesión
						session_start();
							

                            // Consulta SQL para obtener las asignaturas que imparte el Profesor logueado
                            $obj_conexion->sentencia = "SELECT asignatura.Id_Asignatura, asignatura.Nombre FROM asignatura, imparten
							WHERE imparten.Id_Profesor = '".$_SESSION["cuenta"]."'  AND asignatura.Id_Asignatura = imparten.Id_Asignatura ;";
                            
							// Ejecutar la consulta
                            $resultado = $obj_conexion->ejecutar_sentencia();

                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {

                                // Mostrar devueltos por la consulta
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] ."</option>";
                                }								



                            } else {

                                echo "<option value='-1'>No hay asignaturas disponibles</option>";
								
                            }
                           
                            
                    ?>
					</select>
				</div>
					<input type="submit" id="btn_selectAsignatura" value="Seleccionar">
				</form>
			</div>
            <!--Fin de espacio de selección de asignaturas-->
						

        <form action="" method="post">
			<!--Espacio para la lista de alumnos-->
			<div id="listas_alumnos">	
			<h3>Selección de un alumno para ingresar su calificación</h3>
				<div id="tabla">
					<div id="scroll">

						<table>
							<!--Cabecera de la tabla-->
							<!--Encabezado con los campos de la tabla...-->
							<thead>
								<tr> <!--Nota: tr define una fila de celdas en una tabla-->
									<th>No. Cuenta</th> <!--th es una celta tipo encabezado-->
									<th>Nombre completo</th>
									<th>Grado y Grupo</th>
                                    <th>Seleccionar</th>
								</tr>
							</thead>
							<!--Cuerpo de la tabla-->
							<tbody>
								
								<!--Cuerpo de la tabla-->
								<?php
								

								if(isset($_POST["asignaturasProf"]))
								{
									
									


									$obj_conexion->sentencia = "SELECT alumno.Numero_Cuenta, Alumno.Nombre_Completo, grupos.Grupo, grupos.Grado
									 FROM Alumno, asignados, grupos WHERE  asignados.Id_asignatura = '".$_POST["asignaturasProf"]."' 
									AND asignados.Id_Alumno = Alumno.Numero_Cuenta AND grupos.Id_Grupos = Alumno.Id_Grupo;";

									$resultado = $obj_conexion->ejecutar_sentencia();

									if($resultado->num_rows > 0) {

										// Crear una tabla HTML para mostrar los resultados

										// Iterar sobre los resultados y generar las opciones del select
										while ($fila = $resultado->fetch_assoc()) {
											
											//Tratar información en variables
											$numero_cuenta = $fila["Numero_Cuenta"];
											$nombre_completo = $fila["Nombre_Completo"];
											$grado = $fila["Grado"];
											$grupo = $fila["Grupo"]; 

											//Hacer una fila de la tabla con la información recabada
											echo "<tr>";
											
											
											echo "<td>". $numero_cuenta ."</td>";
											echo "<td >" . $nombre_completo . "</td>";
											echo "<td>" .$grado."°".$grupo .  "</td>";

											//Se realiza un formulario por cada filas con un botón "Calificar" para poder enviar y tratar la información
											echo '<td id="Calificar">
											
											<form action="" method="post" > 
											<input type="hidden" name="numero_cuenta" value='. $numero_cuenta .'>
											<input type="hidden" name="nombre_completo" value='. $nombre_completo .'>
											<input type="hidden" name="grado" value='. $grado .'>
											<input type="hidden" name="grupo" value='. $grupo .'>
											<input type="hidden" name="id_Seleccionado" value='. $_POST["asignaturasProf"] .'>
											<button type="submit" name="btn_Calificar" id="btn_Calificar"> Calificar </button> 
											</form>
											</td>';
											   
											echo"</tr>";  //
											
										}	


									}
									else {
										//Mensaje si la materia no tiene alumnos matriculados
										echo "<tr><td>Sin números de cuenta disponibles</td> 
										<td>No hay nombres disponibles</td>
										<td>No hay grupos disponibles</td>
										<td>Sin información suficiente para calificar</td>
										</tr>";
									}
								}
								else {

									//En caso de que no se haya seleccionado una asignatura, indicar que se debe seleccionar una para continuar
									echo "<tr><td>Seleccione una asignatura</td> 
									<td>Seleccione una asignatura</td>
									<td>Seleccione una asignatura</td>
									<td>Seleccione una asignatura</td>
									</tr>";
								}
								
								?>
								
							</tbody>
						
						</table>
					</div>
				</div>
			</div>
		</form>	


								
			<?php if(isset($_POST["btn_Calificar"])) 
				  {
				

					//Guardar los datos enviados formulario seleccionado
					$numero_cuentaN = $_POST["numero_cuenta"];
					$nombre_completoN = $_POST["nombre_completo"];
					$gradoN = $_POST["grado"];
					$grupoN = $_POST["grupo"];
					$idcal=null;
					$cal1=0;
					$cal2=0;
					$cal3=0;
					$tick=0;

					
					$id_asig = $_POST["id_Seleccionado"];
					

					$obj_conexion->sentencia = "SELECT Nombre FROM asignatura WHERE Id_Asignatura = '".$_POST["id_Seleccionado"]."'";
					$resultado = $obj_conexion->ejecutar_sentencia();

					if($resultado->num_rows > 0) {
						
						while ($fila = $resultado->fetch_assoc()) {

							$asignatura_s = $fila["Nombre"];

						}
					}
					else{

						$asignatura_s = "Sin asignatura";

					}

					$obj_conexion->sentencia = "SELECT ID_Evaluacion, Parcial1, Parcial2, Parcial3 FROM evaluaciones WHERE Id_Asignatura  = '".$_POST["id_Seleccionado"]."' AND  Id_Alumno  = $numero_cuentaN";
					$resultado = $obj_conexion->ejecutar_sentencia();

					if($resultado->num_rows > 0) {
						
						while ($fila = $resultado->fetch_assoc()) {

							$idcal=$fila["ID_Evaluacion"];
							$cal1=$fila["Parcial1"];
							$cal2=$fila["Parcial2"];
							$cal3=$fila["Parcial3"];
							$tick=$tick+1;

						}
					}
					else{
						$idcal=null;
						$cal1=0;
						$cal2=0;
						$cal3=0;
						$tick=$tick-1;
					}

					
				  }

				 
				?>


            <!--Fin de espacio para la lista de alumnos-->
			<form action="" method="post" name="form_calificaciones" id="form_calificaciones" style= "display: none;">

            <?php if(isset($_POST["btn_Calificar"])) 
				  {
					//Hacer visible este formulario se ha mandado alguno de los anteriores
					echo '<script>document.getElementById("form_calificaciones").style.display = "flex"; </script>';
				  }

			?>  

            <!--Inicio de ingreso de calificaciones-->
            <div id="ingreso_calificaciones">
                <h3>Ingreso de calificaciones <?php echo "de la asignatura: ".$asignatura_s; ?> </h3>

                <!--Datos del alumno a calificar--> 
                <div id="datos">
                    <p id="importante"><strong>Número de Cuenta: </strong> <?php echo $_POST["numero_cuenta"]; ?> </p>
                    <p id="importante"><strong>Alumno: </strong> <?php echo $_POST["nombre_completo"]; ?> </p>
                    <p ><strong>Grado y grupo: </strong> <?php echo "".$_POST["grado"]."°".$_POST["grupo"].""; ?> </p>

                    <h4>Parciales</h4>

                    <!--Si no hay calificación, se pone 0-->
                    <p><strong>Parcial 1: </strong> <?php echo $cal1; ?> </p>
                    <p><strong>Parcial 2: </strong> <?php echo $cal2; ?> </p>
                    <p><strong>Parcial 3: </strong> <?php echo $cal3; ?> </p>
                </div>
                <!--Fin de datos del alumno a calificar--> 

                
                    
                    <div id="Elemento">
                        <br><label for="calificacion">Ingresa la calificación de la 1ra parcial: </label> 
                    <input type="number" name="calificacion1" id="calificacion" min="0" max="10" step=".1" tabindex="1" placeholder="9.8" >
                    <br><label for="calificacion">Ingresa la calificación de la 2ra parcial: </label> 
                    <input type="number" name="calificacion2" id="calificacion" min="0" max="10" step=".1" tabindex="1" placeholder="9.8" >
					<br><label for="calificacion">Ingresa la calificación de la 3ra parcial: </label> 

					<input type="hidden" name="id_asignatura_s" value="<?php echo $id_asig; ?>">
					<input type="hidden" name="Cuenta_Alumno" value="<?php echo $numero_cuentaN; ?>">
					<input type="hidden" name="id_cal" value="<?php echo $idcal; ?>">
					<input type="hidden" name="cal1" value="<?php echo $cal1; ?>">
					<input type="hidden" name="cal2" value="<?php echo $cal2; ?>">
					<input type="hidden" name="cal3" value="<?php echo $cal3; ?>">
					<input type="hidden" name="tack" value="<?php echo $tick; ?>">


                    <input type="number" name="calificacion3" id="calificacion" min="0" max="10" step=".1" tabindex="1" placeholder="9.8" >
					
					<input type="submit" name="btn_Guardar" id="btn_Guardar" value="Guardar">
					</div>

                    

                </form>
            </div>
            <!--Fin de ingreso de calificaciones-->
		</div>
        <!--Fin de espacio para funcion-->

	</section>
	
    <!--Script php para tratar la información obtenida-->
	<?php    

			

		if(isset($_POST["btn_Guardar"]))
		{
			$itck = $_POST["tack"];
			if($itck<=0){
				if( !empty($_POST["calificacion1"]) && !empty($_POST["calificacion2"]) && !empty($_POST["calificacion3"])) //Si se ingresan todas las callificaciones se calculara el promedio final
				{
				$parcial1 = $_POST["calificacion1"];
	        	$parcial2 = $_POST["calificacion2"];
	        	$parcial3 = $_POST["calificacion3"];
				

	        	$promedio = ($parcial1 + $parcial2 + $parcial3)/3;
				
				//Insertar la información en la tabla Evaluaciones de la base de datos 
				$obj_conexion->sentencia = "INSERT INTO evaluaciones (Id_Alumno, Id_Asignatura,  Parcial1, Parcial2, Parcial3, Calificacion_final) VALUES ('".$_POST ["Cuenta_Alumno"]."', '".$_POST ["id_asignatura_s"]."', '".$parcial1."', '".$parcial2."', '".$parcial3."', '".$promedio."');";
				$obj_conexion->ejecutar_sentencia();

				echo "<script> alert('Se ingresaron correctamente las 3 calificaciones, su promedio final es: ".$promedio."'); </script>";

				}else{
				 
				  $Suma = 0;
				 
				
					if(!empty($_POST["calificacion1"]))
					{
						$parcial1 = $_POST["calificacion1"];
						$p1 = true;
						echo "<script> alert('Se ingreso la primera calificación de la 1 parcial'); </script>";

						$Suma = $Suma + $parcial1;

					}else{
						$parcial1 = NULL;
					}		  
			 
					if(!empty($_POST["calificacion2"]))
					{
						$parcial2 = $_POST["calificacion2"];
						$p2 = true;
						echo "<script> alert('Se ingreso la primera calificación de la 2 parcial'); </script>";

						$Suma = $Suma + $parcial2;
					}
					else{
						$parcial2 = NULL;
					}

					if(!empty($_POST["calificacion3"]))
					{
						$parcial3 = $_POST["calificacion3"];
						$p3 = true;
						echo "<script> alert('Se ingreso la primera calificación de la 3 parcial'); </script>";

						$Suma = $Suma + $parcial3;
					}
					else{
						$parcial3 = NULL;
					}

					//Calcular el promedio de las calificaciones ingresadas
   					$Promedio = $Suma / 3;

					echo "<script> alert( 'Su promedio final es: ".$Promedio."'); </script>";

					//Insertar la información en la tabla Evaluaciones de la base de datos
					$obj_conexion->sentencia = "INSERT INTO evaluaciones (Id_Alumno, Id_Asignatura,  Parcial1, Parcial2, Parcial3, Calificacion_final) VALUES ('".$_POST ["Cuenta_Alumno"]."', '".$_POST ["id_asignatura_s"]."', '".$parcial1."', '".$parcial2."', '".$parcial3."', '".$Promedio."');";
					$obj_conexion->ejecutar_sentencia();
					$obj_conexion->sentencia = "UPDATE Evaluaciones SET Calificacion_final = (Parcial1 + Parcial2 + Parcial3) / 3;";
					$obj_conexion->ejecutar_sentencia();

			 	}
			}else{
				$p1 = $_POST["calificacion1"];
	        	$p2 = $_POST["calificacion2"];
	        	$p3 = $_POST["calificacion3"];
				$id = $_POST["id_cal"];
				$pp1 = $_POST["cal1"];
	        	$pp2 = $_POST["cal2"];
	        	$pp3 = $_POST["cal3"];
				$conexion = new mysqli("localhost", "root", "", "Base_SICAM");
				$promedio=0;
				$campos=0;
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
						$promedio = $promedio + $pp1;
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
						$promedio = $promedio + $pp2;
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
						$promedio = $promedio + $pp3;
					}

					if ($campos > 0) {
						$promedio = $promedio/3;
						$consulta = "UPDATE Evaluaciones SET Calificacion_final = (Parcial1 + Parcial2 + Parcial3) / 3;";
						if ($conexion->query($consulta) === TRUE) {
							echo "<script>alert('Su promedio final es: $promedio');</script>";
						} else {
							echo "<h3>Error al modificar calificación total: " . $conexion->error . "</h3>";
						}
						$campos = 0;
					}
					}
					
				$conexion->close();
			} 
		}
	
	?>

	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>

	

</body>
</html>