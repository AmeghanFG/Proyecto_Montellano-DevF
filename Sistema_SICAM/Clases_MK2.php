<!DOCTYPE html>
<html>
<head>
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Alta de nuevos usuarios</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_Clases.css">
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
					<li><a href="Alta_Usuario_MK4.php"><button>Alta de un usuario</button></a></li>
					<li><a href="Alta_Asignatura_MK4.php"><button>Alta de asignatura</button></a></li>
					<li><a href="matricular_en_asignatura_MK4.php"><button>Matricular alumnos en asignatura</button></a></li>
					<li><a href="mod_user_MK4.php"><button>Modificar datos de usuario</button></a></li>
					<li><a href="mod_asignatura_MK3.php"><button>Modificar datos de asignatura</button></a></li>
					<li><a href="Baja_Usuario_MK6.php"><button>Baja de usuario</button></a></li>
					<li><a href="baja_asignatura_MK3.php"><button>Baja de asignatura</button></a></li>
					<li><a href="Clases_MK2.php"><button>Administrar clases</button></a></li>
					<li><a href="JustificarFaltaUAdmin_MK3.php"><button>Justificar faltas</button></a></li>
					<li><a href="Administrador.php"><button>Volver Atras</button></a></li>
					<li id="cerrar_sesion"><a href="Index.php"><button>Cerrar Sesión</button></a></li>
				</ul>
			</nav>
		</div>
		<!--Fin del Menú Lateral de la sección principal-->
		
        <!--Opciones de las clases-->

		<div id="contenido">
			<div id="Opciones">
				<h3>Administración de clases</h3>
				<button id="btn_FormAlta">Agregar Clase</button>
				<button id="btn_FormBaja">Dar de baja una clase</button>
			</div>
			
			<div id="formularios">
				<!--TODO Formulario para dar de alta una clase-->
				<form action="" method="post" id="Alta">
					<h3>Crear una clase</h3><br/>

                    <div id="Elemento">
						<label for="grado">Selecciona el grado:</label>
                    <select name="grado" id="grado" required tabindex="1">
						<option value="1">1</option>
						<option value="2">2</option>
						<option value="3">3</option>
						<option value="4">4</option>
						<option value="5">5</option>
						<option value="6">6</option>
					</select>
					</div>

					<div id="Elemento">
						<label for="grupo">Selecciona el grupo:</label>
						<select name="grupo" id="grupo" required tabindex="2">
    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
    <option value="D">D</option>
    <option value="E">E</option>
    <option value="F">F</option>
    <option value="G">G</option>
    <option value="H">H</option>
    <option value="I">I</option>
    <option value="J">J</option>
    <option value="K">K</option>
    <option value="L">L</option>
    <option value="M">M</option>
    <option value="N">N</option>
    <option value="O">O</option>
    <option value="P">P</option>
    <option value="Q">Q</option>
    <option value="R">R</option>
    <option value="S">S</option>
    <option value="T">T</option>
    <option value="U">U</option>
    <option value="V">V</option>
    <option value="W">W</option>
    <option value="X">X</option>
    <option value="Y">Y</option>
    <option value="Z">Z</option>
						</select>
					</div>

					
                    <input type="submit" id="btn_alta" value="Crear la clase" name="N_C" tabindex="3">
				</form>

				<?php
				if(isset($_POST['N_C'])){
					$id_grado=$_POST['grado'];
					$id_grupo=$_POST['grupo'];
					// Establecer la conexión a la base de datos
					$conexion = new mysqli("localhost", "root", "", "Base_SICAM");
					// Comprobar la conexión
					if ($conexion->connect_error) {
						die("Error de conexión: " . $conexion->connect_error);
					}
					//valida si ya existe un grupo igual
					$consulta = "SELECT * FROM grupos WHERE Grado='$id_grado' AND Grupo='$id_grupo'";
                    $resultado = $conexion->query($consulta);
                    if($resultado->num_rows > 0){
                        echo "<h3>ERROR: ya existe una clase con esos datos</h3>";
                    } else {
                        $consulta2 = "INSERT INTO grupos VALUES ('','$id_grado','$id_grupo')";
	
					    if ($conexion->query($consulta2) === TRUE) {
						    echo "<h3>Nueva clase agregada correctamente.</h3>";
					    } else {
						    echo "<h3>Error al insertar la nueva clase: </h3>" . $conexion->error;
					    }
                    }
					// Cerrar la conexión
					$conexion->close();
				}
				?>

				<!--TODO Formulario eliminar una clase-->
				<form action="" method="post" id="Baja">
					<h3>Eliminar una clase</h3><br/>

                    <div id="Elemento">
						<label for="grado">Selecciona la clase:</label>
                    <select name="id_clase" id="grado" required tabindex="1">
					    <?php
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT Id_Grupos, Grado, Grupo FROM Grupos";
                            // Ejecutar la consulta
                            $resultado = $conexion->query($consulta);
                            // Verificar si se obtuvieron resultados
                            if ($resultado->num_rows > 0) {
                                // Iterar sobre los resultados y generar las opciones del select
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Grupos"] . "'>" . $fila["Grado"] . " - " . $fila["Grupo"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay Grupos disponibles</option>";
                            }
                            // Cerrar la conexión
                            $conexion->close();
                            ?>
					</select>
					</div>
					
                    <input type="submit" id="btn_alta" value="Eliminar la clase" name="bor_class" tabindex="2">
				</form>
			<?php
            if (isset($_POST["bor_class"]))
            {
                $id_clase = $_POST["id_clase"];
                
                // Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                //ejecuta centencia
                
                $consulta = "UPDATE alumno SET Id_Grupo = NULL WHERE Id_Grupo ='$id_clase'";

                if ($conexion->query($consulta) === TRUE) {
					$consulta2 = "DELETE FROM horarios WHERE Id_Grupos = '$id_clase'";

					if ($conexion->query($consulta2) === TRUE) {
						$consulta3 = "DELETE FROM grupos WHERE Id_Grupos = '$id_clase'";

						if ($conexion->query($consulta3) === TRUE) {
							echo "<h3>Clase eliminada con exito</h3>";
						} else {
							echo "<h3>Error al eliminar la clase: " . $conexion->error."</h3>";
						}
						
					} else {
						echo "<h3>Error al eliminar la clase: " . $conexion->error."</h3>";;
					}
                	
                } else {
                	echo "<h3>Error al eliminar la clase: " . $conexion->error."</h3>";;
                }

                // Cerrar la conexión
                $conexion->close();
            }
            ?>


			</div>
		</div>

        <!--Fin de parte principal-->
	</section>
	
	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	
	<!--Idea con JavaScrip para mostrar o desaparcer formularios, si no se va a ocupar, aegurence de borrarlo-->
<script>
// Al entrar en la pagina el otro form es invisible
const baja = document.getElementById("Baja");

// Oculta el elemento
baja.style.display = "none";

    // Función para mostrar o ocultar los formularios
    function mostrarFormulario(idFormulario) {
        // Ocultar todos los formularios
        document.getElementById("Alta").style.display = "none";
        document.getElementById("Baja").style.display = "none";

        // Mostrar el formulario seleccionado
        document.getElementById(idFormulario).style.display = "flex";
    }

    // Event listener para el botón de alta
    document.getElementById("btn_FormAlta").addEventListener("click", function() {
        mostrarFormulario("Alta");
    });

    // Event listener para el botón de baja
    document.getElementById("btn_FormBaja").addEventListener("click", function() {
        mostrarFormulario("Baja");
    });
</script>
	

</body>
</html>