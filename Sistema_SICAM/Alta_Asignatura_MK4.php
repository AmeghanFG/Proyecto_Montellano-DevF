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

    <title>Alta para una asignatura</title>
    <script>
        function validarAlfanumerico(event) {
            var input = event.key;
            // Permitir letras, números y acentos (a-z, A-Z, 0-9, áéíóúÁÉÍÓÚñÑ)
            if (!/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ]+$/.test(input)) {
                // Evitar el ingreso de caracteres no permitidos
                event.preventDefault();
                alert("Solo se permiten letras, números");
            }
        }
    </script>
    
	<link rel="stylesheet" href="Styles_JS/Estilos_AltaAsignaturas.css">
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
					<li><a href="mod_user_MK4.php"><button>Modificar datos de Usuario</button></a></li>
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
        <div id="contenido">
				    
        
            <div id="Opciones">
				    <h3>Administración de altas para asignaturas</h3>
				    <button id="btn_FormAlta">Agregar asignatura</button><br>
				    <button id="btn_Formhorarios">Asignar maestro a asignatura</button><br>
                    <button id="btn_Formhor">Crear horario a una asignatura</button><br>
            </div>

        <!--Formularios para asignatura (alta y repartición)-->
		    <div id="formulario">
            <!--Formulario para dar de alta una materia--> 
			<form action="" method="post" id="Alta_Asignatura">
            <!--TODO: Es una buena práctica usar los labels, tabindex y required (si es un campo obligatorio)--> 
            <h3>Dar de alta una nueva materia</h3><br/>
            <label for="nombre_materia">Nombre de la materia:</label>
            <input type="text" id="nombre_materia" name="nombre_materia" placeholder="Ingrese el nombre de la materia" required tabindex="1" onkeypress="validarAlfanumerico(event)">

            <input type="submit" id="btn_registrar" value="Registrar asignatura" tabindex="2" name="nueva_asignatura">
				
			</form>
            <!--Fin de formulario para dar de alta una materia-->

            <?php
            if(isset($_POST['nueva_asignatura'])){
            	$nombre_materia = $_POST['nombre_materia'] ?? '';
            	// Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                // Verificar si ya existe una asignatura con el mismo nombre
                $consulta_existencia = $conexion->prepare("SELECT COUNT(*) FROM Asignatura WHERE Nombre = ?");
                $consulta_existencia->bind_param("s", $nombre_materia);
                $consulta_existencia->execute();
                $consulta_existencia->bind_result($count);
                $consulta_existencia->fetch();
                $consulta_existencia->close();

                if ($count > 0) {
                    echo "<h3>ERROR: La asignatura con el nombre '$nombre_materia' ya existe.</h3>";
                } else {
                    //ejecuta centencia
                    $consulta = $conexion->prepare("INSERT INTO Asignatura (Nombre) VALUES (?)");
                    $consulta->bind_param("s", $nombre_materia);

                    if ($consulta->execute()) {
                        echo "<h3>Asignatura dada de alta con éxito.</h3>";
                    } else {
                        echo "<h3>ERROR: no se han introducido todos los datos necesarios: " . $conexion->error ."</h3>";
                    }
                    $consulta->close();
                }
                // Cerrar la conexión
                $conexion->close();
            }
            ?>




            <!--Formulario para asignarle a los profesores, las materias que imparten-->
            <form action="" method="post" id="Configurar_Datos_Asignatura"> 
                <h3>Asignaturas que imparten los profesores</h3><br/>

                <label for="asignatura_a_impartir">Selecciona una de las asignatura:</label>
                <!--?Aquí se va a remplazar con php el value con el id de la materia (para asegurarnos) y "MateriaX" con el nombre-->
                <select id="asignatura_a_impartir" name="asignatura_a_impartir" required tabindex="3"> 
                  <?php
                        // Establecer la conexión a la base de datos
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                        // Comprobar la conexión
                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        // Consulta SQL para obtener los datos
                        $consulta = "SELECT Id_Asignatura, Nombre FROM asignatura;";

                        // Ejecutar la consulta
                        $resultado = $conexion->query($consulta);

                        // Verificar si se obtuvieron resultados
                        if ($resultado->num_rows > 0) {
                            // Iterar sobre los resultados y generar las opciones del select
                            while ($fila = $resultado->fetch_assoc()) {
                                echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"]."</option>";
                            }
                        } else {
                            echo "<option value=''>No hay Asignaturas disponibles</option>";
                        }

                        

                        // Cerrar la conexión
                        $conexion->close();

                    ?>  
                </select> 

                <label for="profesor">Selecciona el profesor que impartirá la asignatura seleccionada:</label>
                <!--?Aquí se va a remplazar con php el value con el número de cuenta del profesor (para asegurarnos) y "ProfesorX" con el nombre-->
                <select id="profesor" name="profesor" required tabindex="4"> 
                  <?php
                        // Establecer la conexión a la base de datos
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");

                        // Comprobar la conexión
                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        // Consulta SQL para obtener los datos
                        $consulta = "SELECT Numero_Cuenta, Nombre_Completo FROM profesor;";

                        // Ejecutar la consulta
                        $resultado = $conexion->query($consulta);

                        // Verificar si se obtuvieron resultados
                        if ($resultado->num_rows > 0) {
                            // Iterar sobre los resultados y generar las opciones del select
                            while ($fila = $resultado->fetch_assoc()) {
                                echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"]."</option>";
                            }
                        } else {    
                            echo "<option value=''>No hay Profesores disponibles</option>";
                        }

                        

                        // Cerrar la conexión
                        $conexion->close();

                    ?>  
                </select> 

                <!--*Nota: Puse select para evitar errores y validación-->
                <input type="submit" id="btn_guardar" value="Guardar" tabindex="5" name="asignar_profe">
            </form>

            <?php
            if(isset($_POST['asignar_profe'])){
            	$id_asignatura=$_POST['asignatura_a_impartir'];
            	$id_profe=$_POST['profesor'];
            	// Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                //ejecuta centencia
                $consulta = "INSERT INTO imparten (Id_Asignatura, Id_Profesor) VALUES ('$id_asignatura', '$id_profe');";

                if ($conexion->query($consulta) === TRUE) {
                	echo "<h3>Los Id de profesor y Asignatura SE AGREGARÓN A a la tabla de imparten.</h3>";
                } else {
                	echo "<h3>Error al insertar el nuevo registro de horario: " . $conexion->error ."</h3>";
                }

                // Cerrar la conexión
                $conexion->close();
            }
            ?>
            

            <!--formulario horarios-->
             <!--Formulario para asignarle a los profesores, las materias que imparten-->
             <form action="" method="post" id="horarios"> 
                <h3>Agregar registro a los horarios</h3><br/>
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

                <label for="dia">Seleccione el nuevo dia para el horario</label>
                <!--?Aquí se va a remplazar con php el value con el número de cuenta del profesor (para asegurarnos) y "ProfesorX" con el nombre-->
                <select id="dia" name="dia" required tabindex="10"> 
                    <option value="lunes">Lunes</option>
                    <option value="martes">Martes</option>
                    <option value="miercoles">Miercoles</option>
                    <option value="jueves">Jueves</option>
                    <option value="viernes">Viernes</option>
                </select> 
                
                <label for="hora_inicio">Hora de inicio:</label>
                <input type="time" id="hora_inicio" name="hora_inicio" required tabindex="11">

                <label for="hora_final">Hora de finalizacion:</label>
                <input type="time" id="hora_final" name="hora_final" required tabindex="11">

                <!--*Nota: Puse select para evitar errores y validación-->
                <label for="btn_Modificar_horario">Recuerde usuario que los registros se ingresan por día</label>
                <input type="submit" id="btn_Modificar_horario" value="Añadir horario" name="M_H" tabindex="5">
            </form>
            <!--Fin de formulario para asignarle a los profesores, las materias que imparten-->
            <?php
            if(isset($_POST['M_H'])){
            	$id_asignatura=$_POST['asignatura_a_buscar'];
            	$id_grupo=$_POST['grupo'];
            	$id_profe=$_POST['profe'];
            	$dia=$_POST['dia'];
            	$hora_I=$_POST['hora_inicio'];
            	$hora_F=$_POST['hora_final'];

                if($hora_I>=$hora_F){
                    echo "<h3>la hora de inicio no puede ser despues de la hora final ni tampoco la misma</h3>";
                }else{
                    // Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                //ejecuta centencia

                $consulta = "SELECT *
                FROM Imparten
                WHERE Id_Asignatura = $id_asignatura
                AND Id_Profesor = $id_profe";
                $resultado = $conexion->query($consulta);
                if($resultado->num_rows > 0)
                {
                    $consulta = "INSERT INTO horarios VALUES ('','$id_grupo','$id_profe','$id_asignatura','$dia','$hora_I','$hora_F')";
                    if ($conexion->query($consulta) === TRUE) {
                	    echo "<h3>Nuevo registro de horario agregado correctamente.</h3>";
                    } else {
                	    echo "<h3>Error al insertar el nuevo registro de horario: " . $conexion->error ."</h3>";
                    }
                } else {
                    echo "<option value=''>ERROR el maestro seleccionado no imparte esa asignatura</option>";
                }

                // Cerrar la conexión
                $conexion->close();
                }
            }
            ?>
		    </div>
        </div>
        <!--Fin de espacio para formularios-->
	</section>
	
	<script src="Styles_JS/Icono_Hamburguesa.js"></script>
	<script src="Styles_JS/Contrasena_Aleatoria.js"></script>




    <script>
// Al entrar en la pagina el otro form es invisible
const baja = document.getElementById("Configurar_Datos_Asignatura");
const hor= document.getElementById("horarios");

// Oculta el elemento
baja.style.display = "none";
hor.style.display = "none";

    // Función para mostrar o ocultar los formularios
    function mostrarFormulario(idFormulario) {
        // Ocultar todos los formularios
        document.getElementById("Alta_Asignatura").style.display = "none";
        document.getElementById("Configurar_Datos_Asignatura").style.display = "none";
        document.getElementById("horarios").style.display = "none";

        // Mostrar el formulario seleccionado
        document.getElementById(idFormulario).style.display = "flex";
    }

    // Event listener para el botón de alta asignatura
    document.getElementById("btn_FormAlta").addEventListener("click", function() {
        mostrarFormulario("Alta_Asignatura");
    });

    // Event listener para el botón de asignar maestro
    document.getElementById("btn_Formhorarios").addEventListener("click", function() {
        mostrarFormulario("Configurar_Datos_Asignatura");
    });

    // Event listener para el botón de alta horario
    document.getElementById("btn_Formhor").addEventListener("click", function() {
        mostrarFormulario("horarios");
    });
</script>

</body>
</html>