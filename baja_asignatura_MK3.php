<!DOCTYPE html>
<html>
<head>
    <!--!Se debe validar mejor, por ejemplo, en contraseña debe aparecer que falta-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Baja Asignatura</title>

    <!--Enlace de fuentes de Google Fonts: Gabarito-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="Styles_JS/Estilos_AltaUsuario.css">
   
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
        
        <!--Formulario para dar de baja una asignatura-->
        <div id="formulario">
            <div id="cambio_menu">
                <div id="formulario1">
                    <form method="post" class="formulario" action="">
                        <h2>Baja de asignatura:</h2>
                        <!-- Campos del formulario -->
                        <label for="id_asignatura">Seleccione la asignatura:</label>
                        <select name="id_asignatura">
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
                                    echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] . "</option>";
                                }
                            } else {
                                echo "<option value='-1'>No hay elementos disponibles</option>";
                            }
                            
                            // Cerrar la conexión
                            $conexion->close();
                            ?>
                        </select> <br>
                        

                        <input type="submit" name="baja" value="Dar de baja" required tabindex="3"> 
                    </form>
                    <?php
                    // Procesamiento del formulario
                    if(isset($_POST['baja'])){
                        $id_asignatura = $_POST['id_asignatura'];
                        $toc = 0;

                        // Establecer la conexión a la base de datos
                        $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                        // Comprobar la conexión
                        if ($conexion->connect_error) {
                            die("Error de conexión: " . $conexion->connect_error);
                        }

                        $stmt = $conexion->prepare("DELETE FROM Asistencias WHERE Id_Asignatura = ?");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
                        
                        $stmt = $conexion->prepare("DELETE FROM Justificantes WHERE ID_Asistencia IN (SELECT Id_Asistencia FROM Asistencias WHERE Id_Asignatura = ? );");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
        
                        $stmt = $conexion->prepare("DELETE FROM Asignados WHERE Id_Asignatura = ?");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
        
                        $stmt = $conexion->prepare("DELETE FROM Evaluaciones WHERE Id_Asignatura = ?");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
        
                        $stmt = $conexion->prepare("DELETE FROM Imparten WHERE Id_Asignatura = ?");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
        
                        $stmt = $conexion->prepare("DELETE FROM Horarios WHERE Id_Asignatura = ?");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;

                        $stmt = $conexion->prepare("DELETE FROM Asignatura WHERE Id_Asignatura = ?");
                        $stmt->bind_param("i", $id_asignatura);
                        $stmt->execute();
                        $stmt->close();
                        $toc=$toc+1;
                        
                        
                        if ($toc>0) {
                            echo "La asignatura fue eliminada correctamente.";
                        } else {
                            echo "Error al eliminar La asignatura: " . $conexion->error;
                        }
        
                        // Cerrar la conexión
                        $conexion->close();
                    }
                    ?>

                    <form action="" method="post" id="Configurar_Datos_Asignatura"> 
                <h3>seleccione los parametros que se le piden para buscar los horarios</h3><br/>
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

                <label for="grupo">Seleccione el grupo del cual quiere dar de baja uno de sus horarios:</label>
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

            <form action="" method="post" id="Configurar_Datos_Asignatura"> 
                <h3>Eliminar un registro del horario de una asignatura</h3><br/>
                <label for="id_horario">Seleccione el registro que se va a eliminar:</label>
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

                <!--*Nota: Puse select para evitar errores y validación-->
                <input type="submit" id="btn_Modificar_horario" value="Modificar horarios" name="baja_hor" tabindex="5">
            </form>
            <?php
            if (isset($_POST["baja_hor"]))
            {
                $id_horario = $_POST["id_horario"];
                // Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                //ejecuta centencia
                
                $consulta = "DELETE FROM horarios WHERE Id_Horarios='$id_horario'";

                if ($conexion->query($consulta) === TRUE) {
                    echo "Registro de horario eliminado correctamente.";
                } else {
                    echo "Error al eliminar el registro de horario: " . $conexion->error;
                }

                // Cerrar la conexión
                $conexion->close();
            }
            ?>
                </div>
            </div>
        </div>
        <!--Fin del formulario para dar de baja una asignatura-->
    </section>
    
    <!-- Script JavaScript para controlar la visibilidad de los formularios -->
    <script>
        // Función para mostrar el formulario correspondiente según la opción seleccionada
        function mostrarFormulario() {
            // Obtain the selected value
            var opcion = document.getElementById("opcion").value;
            // Show/hide form elements based on the selected value
            document.getElementById("formulario1").style.display = (opcion === 'opcion1') ? 'block' : 'none';
            document.getElementById("formulario2").style.display = (opcion === 'opcion2') ? 'block' : 'none';
            document.getElementById("formulario3").style.display = (opcion === 'opcion3') ? 'block' : 'none';
        }
    </script>

    <script src="Styles_JS\Contrasena_Aleatoria.js"></script>
    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
</body>
</html>
