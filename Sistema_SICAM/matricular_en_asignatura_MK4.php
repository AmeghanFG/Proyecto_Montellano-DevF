<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Matricular clase en asignatura</title>
    <link rel="stylesheet" href="Styles_JS\Estilos_AltaUsuario.css">
</head>
<body>
    <!-- Agregar mensajes de éxito o error -->
    <?php if (!empty($mensaje_exito)): ?>
        <div class="exito"><?php echo $mensaje_exito; ?></div>
    <?php endif; ?>
    <?php if (!empty($mensaje_error)): ?>
        <div class="error"><?php echo $mensaje_error; ?></div>
    <?php endif; ?>

    <header>
        <div id="logo">
            <div id="Elementos_Logo">
                <img src="Imagenes/LogoCM.png" alt="Logo del Colegio Montellano">
                <p>Colegio<br>Montellano</p>
            </div>
        </div>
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
    </header>

    <section class="seccion_principal">
        <div id="menu_lateral">
            <div id="icono_hamburgesa">
                <div id="barras_icono">
                    <span class="linea1_menu"></span>
                    <span class="linea2_menu"></span>
                    <span class="linea3_menu"></span>
                </div>
            </div>
            <nav id="menu_hamburguesa">
                <h3>Menú</h3>
                <ul>
					<li><a href="Alta_Usuario_MK4.php"><button>Alta de un usuario</button></a></li>
					<li><a href="Alta_Asignatura_MK4.php"><button>Alta de asignatura</button></a></li>
					<li><a href="matricular_en_asignatura_MK4.php"><button>Matricular alumnos en asignatura</button></a></li>
					<li><a href="mod_user_MK4.php"><button>Modificar datos de alumnos</button></a></li>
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
        
        <div id="formulario">
            <div id="cambio_menu">
                <div id="formulario1">
                    <form method="post" class="formulario" action="">
                        <h2>Matricular en una asignatura:</h2>
                        <label for="id_alumno">Seleccione un alumno para matricular en una asignatura:</label>
                        <select name="id_alumno">
                            <?php
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            $consulta = "SELECT Numero_Cuenta, Nombre_Completo FROM Alumno";
                            $resultado = $conexion->query($consulta);
                            if($resultado->num_rows > 0) {
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Numero_Cuenta"] . "'>" . $fila["Nombre_Completo"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay alumnos disponibles</option>";
                            }
                            $conexion->close();
                            echo "<option value=''>Ninguno</option>";
                            ?>
                        </select>
                        
                        <label for="id_grupo">Seleccione un grupo para matricular en una asignatura:</label>
                        <select name="id_grupo">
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
                                    echo "<option value='" . $fila["Id_Grupos"] . "'>" . $fila["Grado"] ."-" . $fila["Grupo"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay Grupos disponibles</option>";
                            }
                            echo "<option value=''>Ninguno</option>";
                            // Cerrar la conexión
                            $conexion->close();
                            ?>
                        </select>

                        <label for="id_asig">Seleccione la asignatura:</label>
                        <select name="id_asig">
                            <?php
                            $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                            if ($conexion->connect_error) {
                                die("Error de conexión: " . $conexion->connect_error);
                            }
                            $consulta = "SELECT Id_Asignatura, Nombre FROM Asignatura";
                            $resultado = $conexion->query($consulta);
                            if ($resultado->num_rows > 0) {
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<option value='" . $fila["Id_Asignatura"] . "'>" . $fila["Nombre"] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay elementos disponibles</option>";
                            }
                            $conexion->close();
                            ?>
                        </select>

                        NOTA: Si solo desea matricular un alumno en una asignatura o solo desea asignar un grupo en una asignatura <br> seleccione la opcion ninguno al final de la lista de opciones
                        <input type="submit" name="asignar" value="Asignar" required tabindex="3"> 
                    </form>

                    <?php
            if (isset($_POST["asignar"])){
                $id_alumno = $_POST['id_alumno'];
                $id_grupo = $_POST['id_grupo'];
                $id_asignatura = $_POST['id_asig'];
                $campos = 0;
                
                // Establecer la conexión a la base de datos
                $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                // Comprobar la conexión
                if ($conexion->connect_error) {
                    die("Error de conexión: " . $conexion->connect_error);
                }
                //ejecuta centencia
                
                if(!empty($id_alumno)) {
                    $consulta = "INSERT INTO Asignados (Id_Alumno, Id_Asignatura) VALUES ('$id_alumno','$id_asignatura');";
                    if ($conexion->query($consulta) === TRUE) {
                        $campos = $campos +1;
                	} else {
                        echo "<h3>Error al matricular el alumno: " . $conexion->error ."</h3>";
                    }
                }

                if(!empty($id_grupo)) {
                    $consulta = "INSERT INTO Asignados (Id_Alumno, Id_Asignatura) SELECT a.Numero_Cuenta, '$id_asignatura' FROM Alumno a WHERE a.Id_Grupo = '$id_grupo';";
                    if ($conexion->query($consulta) === TRUE) {
                        $campos = $campos +1;
                	} else {
                        echo "<h3>Error al matricular el grupo: " . $conexion->error ."</h3>";
                    }
                }

                if($campos>0){
                    echo "<h3>Matriculacion exitosa</h3>";
                    $campos=0;
                }
            }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <script src="Styles_JS\Contrasena_Aleatoria.js"></script>
    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
</body>
</html>

