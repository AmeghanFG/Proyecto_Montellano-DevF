<?php

session_start();

$nombre_completo = $_SESSION['nombre_completo'];
$correo = $_SESSION['correo'];
$telefono = $_SESSION['telefono'];
$numero_cuenta = $_SESSION['cuenta'];
$nombre_usuario = $_SESSION['nombre_usuario'];
$fecha_nacimiento = $_SESSION['fecha_nacimiento'];
$grupo = $_SESSION['grupo'];

?>

<!DOCTYPE html>
<html>
<head>
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Faltas de asistencia</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_VerificarJustificantes.css">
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
			<div id="justificantes">
			<!--Espacio para la lista de alumnos-->	
			<h3>Estado de las faltas</h3>
				<div id="tabla">
					<div id="scroll">
						<table>
							<!--Cabecera de la tabla-->
							<!--TODO: Aqui poner el php echo...-->
							<thead>
								<tr> <!--Nota: tr define una fila de celdas en una tabla-->
									<th>Materia</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
								</tr>
							</thead>
							<!--Cuerpo de la tabla-->
							<tbody>
							<?php
							
							// Establecer la conexión a la base de datos
							$conexion = new mysqli("localhost", "root", "", "Base_SICAM");
							
							// Comprobar la conexión
							if ($conexion->connect_error) {
								die("Error de conexión: " . $conexion->connect_error);
							}
							// ID del alumno específico (reemplazar con el ID real del alumno)
							$id_alumno = $numero_cuenta;
							// Consulta SQL para obtener los datos
							$consulta = $conexion->prepare("SELECT A.Fecha, CASE WHEN A.Asistencia = 0 THEN 'Falta' ELSE 'Asistencia' END AS Estado, S.Nombre AS Asignatura, A.Justificado FROM Asistencias A JOIN Asignatura S ON A.Id_Asignatura = S.Id_Asignatura WHERE A.Id_Alumno = ?");
                            $consulta->bind_param("i", $id_alumno);
							
							// Ejecutar la consulta
							$consulta->execute();
							$resultado = $consulta->get_result();

							// Verificar si se obtuvieron resultados

							if ($resultado->num_rows > 0) {
								// Iterar sobre los resultados y generar las filas de la tabla
								while ($fila = $resultado->fetch_assoc()) {
									echo "<tr>";
									echo "<td>" . $fila["Asignatura"] . "</td>";
									echo "<td>" . $fila["Fecha"]  . "</td>";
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
							// Cerrar la consulta y la conexión
						    $consulta->close();
							$conexion->close();
                            ?>                
							</tbody>
						
						</table>
					</div>
				</div>
	
			<!--Fin de espacio para la lista de estado de justificante-->	
			</div>

            <!--Espacio para email-->
            <div id="envio_justificantes">
				<!--Formulario para enviar un justificante--> 
				<h3>Envio de justificantes</h3>

                <p>El alumno puede solicitar un justificante en el plantel o puede enviar un correo a 
                    <a href="mailto:montellanojustificantes@gmail.com?subject=Justificante de (nombre completo de alumno), fecha: (Fecha de la falta)&body=Para que su justificante sea aceptado, es necesario que contenga lo siguiente: número de cuenta del alumno, nombre completo, fecha o periodo de tiempo, materias a las que faltó, motivos de ausencia y, en caso de enfermedad, adjuntar una receta médica u otro documento que lo respalde. Cumplir con estos criterios garantizará la validez del justificante presentado." aria-label="Enlace para enviar un correo a la institución, para poder aprobar el justificante.">montellanojustificantes@gmail.com</a>,
				al hacer clic en el correo, puede tardar un poco en redirigirlo. </p>
				<!--Explicación de tag "a": <a>: Es la etiqueta HTML que se utiliza para crear un enlace o hipervínculo.-->
				<!--"mailto:montella..." Es el correo al que se enviara el correo, lo abre al hacer clic en el enlace-->
				<!--"?subject=Justifica..." Subject se utiliza para definir el asunto del correo-->
				<!--"%20" Representan un espacio en la URL-->
				<!--"&body=Para que su " body se utiliza para definir el cuerpo del correo electrónico. -->
				<!--"aria-label" se usa para los lectores de pantalla-->

                <br>
					<p id="aviso"> <strong>Aviso: </strong> Para que su justificante sea aceptado, es necesario que contenga lo siguiente: 
					número de cuenta del alumno, nombre completo, fecha de ausencia, materias a las que faltó, motivos de ausencia y, en caso de enfermedad, adjuntar una receta médica u otro documento que lo respalde. 
					Cumplir con estos criterios garantizará la validez del justificante presentado. <br/><br/>
					Es importante tener en cuenta que el proceso de aprobación puede tardar hasta 3 días hábiles. En caso de que el justificante no sea aprobado dentro de este plazo, se recomienda al alumno acudir a la institución correspondiente para verificar su estado y tomar las acciones necesarias para su validación.</p>

					<h6>Ejemplo</h6>
					<p>Puede usar el siguiente ejemplo con sus datos, si hace falta alguno, deberá ingresarlo. Al hacer clic en el enlace del correo, se abrirá la vista para redactar un nuevo mensaje. Puede copiar la información proporcionada en la página y pegarla en la vista de redacción del nuevo correo. Asegúrese de completar toda la información necesaria y verificar que no falte ningún detalle antes de enviar el mensaje.</p>
					<div id="Ejemplo">
						<p> <strong>Número de cuenta:&nbsp;</strong><?php echo $numero_cuenta; ?> </p>
						<p> <strong>Nombre:&nbsp;</strong><?php echo $nombre_completo; ?> </p>
						<p> <strong>Fecha:&nbsp;</strong>Ingrese la fecha en la forma "dd/mm/aaaa"</p> <!--Aqui si tiene que ingresarlo el usuario-->
						<p> <strong>Materias a las que se ausento:&nbsp;</strong>Ingrese las materias a las que falto</p> <!--Aqui si tiene que ingresarlo el usuario-->
						<p> <strong>Motivos:&nbsp;</strong>Ingrese el motivo de su ausencia</p> <!--Aqui si tiene que ingresarlo el usuario-->

					</div>

			</div>


		</div>
        <!--Fin de espacio para funcion-->
	</section>
	


	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>