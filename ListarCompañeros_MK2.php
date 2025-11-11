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
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Compañeros de clase</title>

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
			<div id="listas">
                <!--Espacio para la lista de alumnos-->	
                <h3>Alumnos del grupo <?php echo $grupo; ?></h3>
                    <div id="tabla">
            
                            <table>
                                <!--Cabecera de la tabla-->
                                <!--TODO: Aqui poner el php echo...-->
                                <thead>
                                    <tr> <!--Nota: tr define una fila de celdas en una tabla-->
                                        <th>Nombre completo</th>
                                        <th>Correo</th>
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
    // Consulta SQL para obtener los datos
    $consulta = "SELECT Nombre_Completo, Correo
    FROM Alumno
    WHERE Id_Grupo = (SELECT Id_Grupo FROM Alumno WHERE Numero_Cuenta = $numero_cuenta);";
    // Ejecutar la consulta
    $resultado = $conexion->query($consulta);
    // Verificar si se obtuvieron resultados
    if ($resultado->num_rows > 0) {
        // Iterar sobre los resultados y generar las opciones del select
        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $fila["Nombre_Completo"] . "</td>";
            echo "<td>" . $fila["Correo"] . "</td>";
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