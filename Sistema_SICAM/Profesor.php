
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
	<title>Página de principal de profesor</title>
	
    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="Styles_JS/Estilos_Profesor.css">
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
		<!--Información de usuario en sección principal-->
		<div id="usuario">
			<div id="datos_usuario">
				<h3>Datos de Usuario</h3>
				<p><strong>Nombre de usuario:</strong> <?php echo $nombre_usuario; ?></p>
				<p><strong>Nombre:</strong> <?php echo $nombre_completo; ?>  </p>
				<p><strong>Cuenta:</strong><?php echo $numero_cuenta; ?> </p>
				<p><strong>Correo:</strong> <?php echo $correo; ?>  </p>
				<p><strong>Teléfono:</strong> <?php echo $telefono; ?>  </p>
				<p><strong>Fecha de nacimiento:</strong> <?php echo $fecha_nacimiento; ?>  </p>
			</div>
		</div>
		<!--Fin de la información de usuario en sección principal-->
	</section>
	


	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
</body>
</html>