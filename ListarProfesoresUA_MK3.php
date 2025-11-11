<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="HTML, CSS, Colegio Montellano, Proyecto final de programación web II">
    <meta name="description" content="Proyecto en conjunto para la realización de un sistema de control escolar para el Colegio Montellano">
    <title>Profesores del alumno</title>

    <!-- Enlace de fuentes de Google Fonts: Gabarito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="Styles_JS/Estilos_ListarProfesoresUP.css">
</head>
<body>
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
                    <!-- Agregar las páginas a donde va -->
                    <li><a href="/Instalaciones"><button>Instalaciones</button></a></li>
                    <li><a href="/Servicios"><button>Servicios</button></a></li>
                    <li><a href="/Informacion"><button>Información</button></a></li>
                    <li><a href="/Proyectos"><button>Proyectos de Escuela</button></a></li>
                    <li><a href="/Universitarios"><button>Universitarios</button></a></li>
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
        <div id="contenido">
            <div id="listas">
                <!-- Espacio para la lista de profesores -->   
                <h3>Profesores</h3>
                <div id="tabla">
                    <table>
                        <!-- Cabecera de la tabla -->
                       
                        <!-- Cuerpo de la tabla -->
                        <tbody>
                        <?php
                       session_start();
                       require_once("acceso_login.php");
                       
                       // Verificar si el usuario está logueado y tiene una sesión activa
                       if (!isset($_SESSION['cuenta'])) {
                           header("Location: login.php");
                           exit();
                       }
                       
                       $id_alumno = $_SESSION['cuenta']; // Obtener el id del alumno desde la sesión
                       
                       // Conexión a la base de datos
                       $conexion = new mysqli("localhost", "root", "", "Base_SICAM");
                       
                       // Verificar la conexión
                       if ($conexion->connect_error) {
                           die("Error de conexión: " . $conexion->connect_error);
                       }
                       
                       // Consulta SQL para obtener los profesores del alumno logueado
                       $sql = "SELECT  p.Nombre_Completo, p.Correo, asignatura.Nombre 
                               FROM profesor p
                               INNER JOIN Horarios h ON p.Numero_Cuenta = h.Id_Profesor
                               INNER JOIN grupos g ON h.Id_Grupos = g.Id_Grupos
                               INNER JOIN alumno a ON g.Id_Grupos = a.Id_Grupo
                               INNER JOIN asignatura ON h.Id_Asignatura = asignatura.Id_Asignatura
                               WHERE a.Numero_Cuenta = '$id_alumno' ";
                       
                       $resultado = $conexion->query($sql);
                       
                       // Generar la tabla HTML
                       echo "<table>
                       
                       <tr>
                       <th>Nombre</th>
                       <th>Email</th>
                       <th>Asignatura</th>
                       </tr>";
                       
                       // Verificar si hay resultados
                       if ($resultado->num_rows > 0) {
                           // Salida de datos de cada fila
                           while($fila = $resultado->fetch_assoc()) {
                               echo "<tr>
                               <td>" . $fila["Nombre_Completo"] . "</td>
                               <td>" . $fila["Correo"] . "</td>
                               <td>" . $fila["Nombre"] . "</td>
                               </tr>";
                           }
                       } else {
                           echo "<tr><td colspan='2'>No se encontraron resultados</td></tr>";
                       }
                       
                       echo "</table>";

                       // Cierre de la sesión
                       $conexion->close();
                       
                       
                       ?>
						
                        </tbody>
                    </table>
                </div>
                <!-- Fin de espacio para la lista de profesores -->    
            </div>
        </div>
        <!-- Fin de espacio de contenido -->
    </section>



    <script src="Styles_JS/Icono_Hamburguesa.js"></script>
    <script>
        
            document.getElementById('btnListarProfesores').addEventListener('click', function() {
    location.reload(); // Recargar la página
});

    </script>
</body>
</html>

