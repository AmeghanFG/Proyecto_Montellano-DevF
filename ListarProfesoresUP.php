<!DOCTYPE html>
<html>
<head>
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Profesrores del campus</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_ListarProfesoresUP.css">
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
			<div id="listas">
                <!--Espacio para la lista de alumnos-->	
                <h3>Profesores del campus</h3>
                    <div id="tabla">
            
                            <table>
                                <!--Cabecera de la tabla-->
                                <!--TODO: Aqui poner el php echo...-->
                                <thead>
                                    <tr> <!--Nota: tr define una fila de celdas en una tabla-->
                                         
                                        <th>Nombre completo</th> <!--th es una celta tipo encabezado-->
										<th>Correo</th>
										<th>Teléfono</th>
                                        <th>Asignaturas</th>

                                        
                                    </tr>
                                </thead>

								<tbody><!--Cuerpo de la tabla-->

									<?php

									include("conexion_GB.php");
									// Establecer la conexión a la base de datos
									$obj_conexion = new conexion();

									$obj_conexion->sentencia = "SELECT * FROM profesor";
									$resultado = $obj_conexion->ejecutar_sentencia();

											
									if($resultado->num_rows > 0)
									{
										// Iterar sobre los resultados y generar las opciones del select
										while ($fila = $resultado->fetch_assoc()) {

											echo "<tr>";
											$id_profesor = $fila["Numero_Cuenta"];	

											echo "<td>" . $fila["Nombre_Completo"] . "</td>";
											echo "<td>" . $fila["Correo"] . "</td>";
											echo "<td>" . $fila["Telefono"] . "</td>";

											$obj_conexion->sentencia = "SELECT * From imparten, asignatura
											WHERE (imparten.Id_Profesor =  '".$id_profesor."') AND imparten.Id_Asignatura = asignatura.Id_Asignatura";

											$resultado2 = $obj_conexion->ejecutar_sentencia();

											$imparten = "_";

											while ($fila2 = $resultado2->fetch_assoc())
											{   
												$imparten = " $imparten". "_" . $fila2["Nombre"] ;
																
											}

											echo "<td>" . $imparten . "</td>";

										}			
											
											echo "</tr>";

										
																			
										
									} else {
										echo "<tr>";
											echo '<td>"Sin números de cuenta disponibles"</td>';
											echo '<td>"Sin Nombre Disponibles"</td>';
											echo '<td>"Sin Asignaturas Disponibles"</td>';
											echo '<td>"Sin Correo Disponibles"</td>';

											echo "</tr>";
									}
									
									?>
                                
                                
                                    
                                </tbody>
                            
                            </table>
                        
                    </div>
        
        
                <!--Fin de espacio para la lista de alumnos-->	
                </div>
		</div>
        <!--Fin de espacio de contenido-->
	</section>
	


	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>
</body>
</html>