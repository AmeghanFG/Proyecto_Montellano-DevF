<!DOCTYPE html>
<html>
<head>
	<!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
	<title>Alta de asignatura y repartición</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
	<link rel="stylesheet" href="Styles_JS/Estilos_ModAsignatura.css">

    <script>
        function validarAlfanumerico(event) {
            var input = event.key;
            // Permitir letras, números y espacios (a-z, A-Z, 0-9, espacio)
            if (!/^[a-zA-Z0-9 ]+$/.test(input)) {
                // Evitar el ingreso de caracteres no permitidos
                event.preventDefault();
                alert("Solo se permiten letras, números y espacios en este campo.");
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
					<li><a href="Alta_Usuario_MK4.php"><button>Alta de un usuario</button></a></li>
					<li><a href="Alta_Asignatura_MK4.php"><button>Alta de asignatura</button></a></li>
					<li><a href="matricular_en_asignatura_MK4.php"><button>Matricular alumnos en asignatura</button></a></li>
					<li><a href="mod_user_MK4.php"><button>Modificar datos de usuario</button></a></li>
					<li><a href="mod_asignatura_MK3.php"><button>Modificar datos de asignatura</button></a></li>
					<li><a href="Baja_Usuario_MK6.php"><button>Baja de usuario</button></a></li>
					<li><a href="baja_asignatura_MK3.php"><button>Baja de asignatura</button></a></li>
					<li><a href="Clases_MK2.php"><button>Administrar clases</button></a></li>
					<li><a href="JustificarFaltaUAdmin_MK3.php"><button>Justificar faltas</button></a></li>
					<li id="volver_partePublica"><a href="Administrador.php"><button>Volver a sección púlica</button></a></li>
					<li><a href="Administrador.php"><button>Volver Atras</button></a></li>
					<li id="cerrar_sesion"><a href="Index.php"><button>Cerrar Sesión</button></a></li>

				</ul>
			</nav>
		</div>
		<!--Fin del Menú Lateral de la sección principal-->
        <div id="contenido">
        <div id="Opciones">
				<h3>Administración de materias</h3>
				<button id="btn_FormAlta">Modificar materia</button>
				<button id="btn_FormBaja">Modificar horario de materia</button>
		</div>

        <!--Formularios para asignatura (alta y repartición)-->
		<div id="formulario">

            <!--Formulario para dar de alta una materia--> 
			<form action="" method="post" id="mod_Asignatura">
            <!--TODO: Es una buena práctica usar los labels, tabindex y required (si es un campo obligatorio)--> 
            <h3>Modificar una materia</h3><br/>

            <label for="asignatura_a_impartir">Selecciona una de las asignatura:</label>
                <!--?Aquí se va a remplazar con php el value con el id de la materia (para asegurarnos) y "MateriaX" con el nombre-->
                <select id="asignatura_a_buscar" name="asignatura_a_buscar" required tabindex="6"> 
                    <?php
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT Id_Asignatura, Nombre FROM asignatura";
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

                
            <label for="nombre_materia">Nuevo nombre de la materia:</label>
            <input type="text" id="nombre_materia" name="nombre_materia" placeholder="Ingrese el nombre de la materia" required tabindex="3" onkeypress="validarAlfanumerico(event)">

            <input type="submit" id="btn_Modificar_asignatura" value="Modificar asignatura" name="mod_asig" tabindex="5">
				
			</form>
            </div>               
            <?php

if (isset($_POST["mod_asig"])) {
    $id_asig = $_POST["asignatura_a_buscar"];
    $nombre = $_POST["nombre_materia"];

    // Establecer la conexión a la base de datos
    $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
    // Comprobar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Verificar si la asignatura existe
    $consulta_existencia = $conexion->prepare("SELECT COUNT(*) FROM asignatura WHERE Nombre = ?");
    $consulta_existencia->bind_param("s", $nombre);
    $consulta_existencia->execute();
    $consulta_existencia->bind_result($count);
    $consulta_existencia->fetch();
    $consulta_existencia->close();

    if ($count > 0) {
        // La asignatura existe, procedemos a actualizar
        echo "<h3>Error: La asignatura con el nombre $nombre ya existe existe.</h3>";
        
    } else {
        // La asignatura no existe
        $consulta = $conexion->prepare("UPDATE asignatura SET Nombre=? WHERE Id_Asignatura=?");
        $consulta->bind_param("si", $nombre, $id_asig);

        if ($consulta->execute() === TRUE) {
            echo "<h3>Asignatura modificada correctamente.</h3>";
        } else {
            echo "<h3>Error al modificar la asignatura: " . $conexion->error . "</h3>";
        }

        $consulta->close();
    }

    // Cerrar la conexión
    $conexion->close();
}
?>

            <!--Fin de formulario para dar de alta una materia-->
            <!--Formulario para asignarle a los profesores, las materias que imparten-->
            <div id="formulario">
            <form action="" method="post" id="bus_hora_Asignatura"> 
                <h3>Seleccione los parametros que se le piden para buscar los horarios para modificar</h3><br/>
                <label for="asignatura_a_buscar">Selecciona una de las asignatura:</label>
                <!--?Aquí se va a remplazar con php el value con el id de la materia (para asegurarnos) y "MateriaX" con el nombre-->
                <select id="asignatura_a_buscar" name="asignatura_a_buscar" required tabindex="6"> 
                    <?php
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            // Consulta SQL para obtener los datos
                            $consulta = "SELECT Id_Asignatura, Nombre FROM asignatura";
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

                <label for="grupo">Seleccione el grupo del cual quiera modificar sus horarios:</label>
                <!--?Aquí se va a remplazar con php el value con el número de cuenta del profesor (para asegurarnos) y "ProfesorX" con el nombre-->
                <select id="grupo" name="grupo" required tabindex="7"> 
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

                <label for="id-profe">Seleccione el profesor que imparte la clase:</label>
                <!--?Aquí se va a remplazar con php el value con el número de cuenta del profesor (para asegurarnos) y "ProfesorX" con el nombre-->
                <select id="id-profe" name="profe" required tabindex="7"> 
                    <?php
                            
                            //nuevo proceso
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            $consulta = "SELECT * FROM profesor";
                            $resultado = $conexion->query($consulta);
                            if($resultado->num_rows > 0)
                            {
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay alumnos disponibles</option>";
                            }
                            // Cerrar la conexión
                            $conexion->close();
                    ?>
                </select> 

                <!--*Nota: Puse select para evitar errores y validación-->
                <input type="submit" id="btn_Buscar_horario" value="Buscar horarios" name="bus_hor" tabindex="5">
            </form>
            
            <!--Fin de formulario para asignarle a los profesores, las materias que imparten-->

            <form action="" method="post" id="mod_hora_Asignatura"> 
                <h3>Modificar horario de asignatura</h3><br/>
                <label for="id_horario">Seleccione el registro que se va a modificar:</label>
                <!--?Aquí se va a remplazar con php el value con el número de cuenta del profesor (para asegurarnos) y "ProfesorX" con el nombre-->
                <select id="id_horario" name="id_horario" required tabindex="8"> 
                	<?php
                        if (isset($_POST["bus_hor"])) {
                            // Obtener los valores seleccionados de los selects
                            $id_asi = $_POST["asignatura_a_buscar"];
                            $id_gru = $_POST["grupo"];
                            $id_pro = $_POST["profe"];
                        
                            //nuevo proceso
                            // Establecer la conexión a la base de datos
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            // Comprobar la conexión
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }

                            $consulta = "SELECT * FROM horarios WHERE Id_Grupos='$id_gru' AND Id_Profesor='$id_pro' AND Id_Asignatura ='$id_asi';";
                            $resultado = $conexion->query($consulta);
                            if($resultado->num_rows > 0)
                            {
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Horarios"] . "'>Dia: " . $fila["Dia"] . " Hora de inicio: " . $fila["Hora_inicio"] . " Hora Finalización: " . $fila["Hora_Finalización"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay horarios disponibles</option>";
                            }
                            // Cerrar la conexión
                            $conexion->close();
                        } else {
                            // Si no se ha enviado el formulario al presionar el botón de enviar, mostrar un mensaje de error
                            echo "<option value=''> Por favor seleccione los parametros para realizar una busqueda</option>";
                        }
                    ?>
                </select> 

                <label for="dia">Seleccione el nuevo dia para el horario</label>
                <!--?Aquí se va a remplazar con php el value con el número de cuenta del profesor (para asegurarnos) y "ProfesorX" con el nombre-->
                <select id="dia" name="dia" required tabindex="10"> 
                    <option value="lunes">Lunes</option>
                    <option value="martes">Martes</option>
                    <option value="miercoles">Miercoles</option>
                    <option value="jueves">Jueves</option>
                    <option value="viernes">Viernes</option>
                </select> 
                
                <label for="hora_inicio">Nueva hora de inicio:</label>
                <input type="time" id="hora_inicio" name="hora_inicio" required tabindex="11">

                <label for="hora_final">Nueva hora de finalizacion:</label>
                <input type="time" id="hora_final" name="hora_final" required tabindex="11">

                <!--*Nota: Puse select para evitar errores y validación-->
                <input type="submit" id="btn_Modificar_horario" value="Modificar horarios" name="mod_hor" tabindex="5">
            </form>
            </div>
            <?php
            if (isset($_POST["mod_hor"]))
            {
                $id_horario = $_POST["id_horario"];
                $dia = $_POST["dia"];
                $hora_I = $_POST["hora_inicio"];
                $hora_F = $_POST["hora_final"];
                // Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                //ejecuta centencia

                if($hora_I<$hora_F){
                    $consulta = "UPDATE horarios SET Dia='$dia', Hora_inicio='$hora_I', Hora_Finalización='$hora_F' WHERE Id_Horarios='$id_horario'";

                    if ($conexion->query($consulta) === TRUE) {
                	    echo "<h3>registro de horario Modificado correctamente.</h3>";
                    } else {
                	    echo "<h3>Error al modificar el registro de horario: " . $conexion->error ."</h3>";;
                    }
                }
                else{
                    echo "<h3>la hora de inicio no puede ser despues de la hora final </h3>";
                }

                // Cerrar la conexión
                $conexion->close();
            }
            ?>
		</div>
        <!--Fin de espacio para formularios-->
	</section>
	


	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>

<script>
// Al entrar en la pagina el otro form es invisible
const baja = document.getElementById("bus_hora_Asignatura");
const hor = document.getElementById("mod_hora_Asignatura");

// Oculta el elemento
baja.style.display = "none";
hor.style.display = "none";

    // Función para mostrar o ocultar los formularios
    function mostrarFormulario(idFormulario) {
        // Ocultar todos los formularios
        document.getElementById("mod_Asignatura").style.display = "none";
        document.getElementById("bus_hora_Asignatura").style.display = "none";
        document.getElementById("mod_hora_Asignatura").style.display = "none";

        // Mostrar el formulario seleccionado
        document.getElementById(idFormulario).style.display = "flex";
    }

    function mostrarFormularios(idsFormularios) {
        // Ocultar todos los formularios
        document.getElementById("mod_Asignatura").style.display = "none";
        document.getElementById("bus_hora_Asignatura").style.display = "none";
        document.getElementById("mod_hora_Asignatura").style.display = "none";

        // Mostrar los formularios seleccionados
        idsFormularios.forEach(idFormulario => {
            document.getElementById(idFormulario).style.display = "flex";
        });
    }

    // Event listener para el botón de alta
    document.getElementById("btn_FormAlta").addEventListener("click", function() {
        mostrarFormulario("mod_Asignatura");
    });

    // Event listener para el botón de baja

    document.getElementById("btn_FormBaja").addEventListener("click", function() {
        mostrarFormularios(["bus_hora_Asignatura", "mod_hora_Asignatura"]);
    });
</script>

    

</body>
</html>