
<!DOCTYPE html>
<html>
<head>
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Evaluaciones</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_ListaCalificaciones.css">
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

							//Incluir el archivo con la clase conexion que interactua con la base de datos
							include("conexion_GB.php");

							//Realizar un objeto derivado de la clase conexion
							$obj_conexion = new conexion();

							//Obtner el numero de cuenta del usuario logueado
							session_start();
							$numero_cuenta = $_SESSION['cuenta'];

							//Realizar una consulta a la base de datos
							$obj_conexion->sentencia = "SELECT asignatura.Id_Asignatura, asignatura.Nombre FROM asignados JOIN asignatura ON asignados.Id_Asignatura = asignatura.Id_Asignatura 
							JOIN alumno ON asignados.Id_Alumno = alumno.Numero_Cuenta WHERE asignados.Id_Alumno = '".$numero_cuenta."'  ";  
							
							
							//Ejecutar y almacenar resultado de la consulta
							$resultado = $obj_conexion->ejecutar_sentencia();

							
							// Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {

								//Opción para seleccionar todas las asignaturas
								echo "<option value='0'>Todas</option>";



                                //Imprimir el resultado de la consulta en el select (Mostrar las asignaturas en las que esta matriculado)
                                while ($fila = $resultado->fetch_assoc()) {
									echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] ."</option>";
                                
								}								


                            } else {
                                echo "<option value='-1'>No hay asignaturas disponibles</option>";
                            }
							
							?>
					</select>
				</div>

					<!--Botón para enviar la opción seleccionada dentro del formulario-->
					<input type="submit" name="btn_selectAsignatura" id="btn_selectAsignatura" value="Seleccionar">
				</form>

			</div>
	
			<div id="listas_alumnos">
			<!--Espacio para la lista de alumnos-->	
			<h3>Evaluaciones</h3>
				<div id="tabla">
					<div id="scroll">
						<table>
							<!--Cabecera de la tabla-->
							<!--TODO: Aqui poner el php echo...-->
							<thead>
								<tr> <!--Nota: tr define una fila de celdas en una tabla-->
									<th>Asinatura</th> <!--th es una celta tipo encabezado-->
									<th>Parcial 1</th>
									<th>Parcial 2</th>
                                    <th>Parcial 3</th>
                                    <th>Calificación final</th>
								</tr>
							</thead>
							<!--Cuerpo de la tabla-->
							<tbody>
								
								<tr>
									<!-- Realizar consultas de los datos requeridos-->
								     <?php

										if(isset($_POST["btn_selectAsignatura"]))
										{
											if ($_POST['asignaturasProf'] == '0' ) { //Condición si se ha seleccionado la opción "Todas"
											
												//Obtener toda evaluación que involucre al alumno logeado	
												$obj_conexion->sentencia = "SELECT asignatura.Nombre, evaluaciones.Parcial1, evaluaciones.Parcial2, evaluaciones.Parcial3, evaluaciones.Calificacion_final
												FROM evaluaciones, asignatura WHERE Id_Alumno = '".$numero_cuenta."' AND evaluaciones.Id_Asignatura = asignatura.Id_Asignatura";
	
												//Ejecutar y almacenar resultado de la consulta
												$resultado = $obj_conexion->ejecutar_sentencia();
												
												//Verificar si se obtuvieron resultados
												if ($resultado->num_rows > 0) {
	
	
													//Mostrar la información obtenida de la consulta en la tabla
													while ($fila = $resultado->fetch_assoc()) {
														
														echo'<tr>
	
															
															<td>'.$fila["Nombre"].'</td>
															<td>'.$fila["Parcial1"].'</td>
															<td>'.$fila["Parcial2"].'</td>
															<td>'.$fila["Parcial3"].'</td>
															<td>'.$fila["Calificacion_final"].'</td>
														
														
														</tr>';
	
													}
													
	
	
													
												}else
													{
														echo '<tr><td colspan="6"><h4>No hay evaluaciones disponibles</h4></td></tr>';
													}
	
												
											
	
	
											} else if (($_POST['asignaturasProf'] != '0')||($_POST['asignaturasProf'] != '-1')) { //Condición si se selecciona una asignatura
	
												//Consultar la evalución que involucre a la asignatura seleccionada y al alumo logeado
												$obj_conexion->sentencia = "SELECT asignatura.Nombre, evaluaciones.Parcial1, evaluaciones.Parcial2, evaluaciones.Parcial3, evaluaciones.Calificacion_final
												FROM evaluaciones, asignatura WHERE evaluaciones.Id_Alumno = '".$numero_cuenta."' AND evaluaciones.Id_Asignatura = '".$_POST['asignaturasProf']."' AND evaluaciones.Id_Asignatura = asignatura.Id_Asignatura";
												$resultado = $obj_conexion->ejecutar_sentencia();
	
												//Verificar si se obtuvieron resultados
												if ($resultado->num_rows > 0) {
	
													//Mostrar la información obtenida de la consulta en la tabla
													while ($fila = $resultado->fetch_assoc()) {
	
														
														echo'<tr>
	
															
															<td>'.$fila["Nombre"].'</td>
															<td>'.$fila["Parcial1"].'</td>
															<td>'.$fila["Parcial2"].'</td>
															<td>'.$fila["Parcial3"].'</td>
															<td>'.$fila["Calificacion_final"].'</td>
														
														
														</tr>';
	
													}
													
	
	
													
												}else
													{
														echo '<tr><td colspan="6"><h4>No hay evaluaciones disponibles</h4></td></tr>';
													}
											
											}
										}else{
											echo '<tr><td colspan="6"><h4>Selecciona una asignatura</h4></td></tr>';
										}



										
										$obj_conexion->sentencia = "SELECT asignatura.Id_Asignatura, asignatura.Nombre, calificaciones.Parcial1, calificaciones.Parcial2, calificaciones.Parcial3, .Calif_Final
										FROM calificaciones, asignatura, asignados WHERE calificaciones.Id_Alumno = asignados.Id_Alumno AND asignados.Id_Asignatura = asignatura.Id_Asignatura AND calificaciones.Id_Alumno = '".$numero_cuenta."'";


									 ?>
									

								</tr>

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