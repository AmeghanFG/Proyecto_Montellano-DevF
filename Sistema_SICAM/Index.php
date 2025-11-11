<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Página Principal</title>
	<meta name="keywords" content="Público, información, servicios, Principal">
	<meta name="description" content="Página principal y parte pública del sistema SICAM">

	<!--Enlace de fuentes de Google Fonts: Gabarito-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">

	<!--Enlaces de fuente Lato-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

	<!--Conexión con el archivo css externo-->
	<link rel="stylesheet" href="Styles_JS/Parte_publica.css">
</head>

<body>

	<header> <!--Encabezado de la página, donde ira el logo de la página y menú de navegación principal-->
		<div id="Encabezado"> <!--TODO:Para mantener el logo y el icono a la misma altura-->
			<!--Logo del Colegio-->
			<div id="logo">
				<div id="Elementos_Logo">
					<img src="Imagenes/LogoCM.png" alt="Logo del Colegio Montellano">
					<p>Colegio<br>Montellano</p>
				</div>
			</div>
			<!--Cierre del contenedor del logo-->
			<!--Icono de menú hamburguesa para celulares y boton de iniciar sesión-->
			<div id="inicioSesion_iconoMenu"> <!--TODO: Se usa para mantener el icono y el botón juntos-->
				<a href="login.php"><button class="btn_iniciarSesion">Iniciar Sesión</button></a>
				<div id="icono_hamburgesa">
					<div id="barras_icono">
						<span class="linea1_menu"></span>
						<span class="linea2_menu"></span>
						<span class="linea3_menu"></span>
					</div>
				</div>
			</div>
			<!--Fin de creación del icono de menú hamburguesa-->
		</div>
		<div id="menu_hamburguesa"> <!--TODO Identifico la parte de menú con esto pero puedes poner el id en el nav y funcionaria correctamente-->
			<nav>
				<ul>
					<!--Agregar las páginas a donde va-->
					<li><a href="#localizacion"><button>Localización</button></a></li>
					<li><a href="#caracteristicas"><button>Caracteristicas</button></a></li>
					<li><a href="#instalaciones"><button>Instalaciones</button></a></li>
					<li><a href="#servicios"><button>Servicios</button></a></li>
					<li><a href="#informacion"><button>Información</button></a></li>
					<li><a href="#proyectos"><button>Proyectos de Escuela</button></a></li>
					<li><a href="#universitarios"><button>Universitarios</button></a></li>

					<li id="Inicio_Sesion"><a href="login.php"><button>Iniciar Sesión</button></a></li>
				</ul>
			</nav>
		</div>
		<!--Cierre del menú de navegación-->
	</header>

	<script src="Styles_JS/Icono_Hamburguesa.js"></script> <!--*Enlace para animación de menú hamburguesa-->

	<section class="seccion_principal"><!--?Contenedor de sección principal, en caso de que se necesite agregar algo a los lados-->

		<section id="carrusel">
			<div class="carrusel_contenido" id="slider">
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/EntradaCorte.jpg" alt="Imagen entrada a la institución"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/OpEdificioServ3.jpg" alt="Imagen de entrada al edificio de servicios"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/OpLab2.jpg" alt="Imagen del laboratorio escolar"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/OpPolideportivo1.jpg" alt="Imagen del polideportivo"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#servicios"><img src="Imagenes/Biblioteca por fuera.jpg" alt="Imagen de edificio de biblioteca"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/OpcionSalon2Este.jpg" alt="Imagen del salon 1"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/OpcionSalon6Este.jpg" alt="Imagen del salon 2"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/OpAdutorio5Esta.jpg" alt="Imagen del auditorio"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#servicios"><img src="Imagenes/OpServicios7Esta.jpg" alt="Imagen del cafeteria"></a>
				</div>
				<div id="carrusel_elemento">
					<a href="#instalaciones"><img src="Imagenes/Entrada.jpg" alt="Imagen de entrada de biblioteca"></a>
				</div>
			</div>

		</section>
		<section class="botones">
			<div class="btn-left">
				<< /div>
					<div class="btn-right">></i></div>
		</section>

		<script src="Styles_JS/Carrusel.js"></script>
		<!--Fin de carrusel-->

		<!--Sección para poner la localización-->
		<section id="localizacion">
			<div id="localizacion_contenido">
				<h1>Localización de nuestra institución.</h1><br />
				<div id="mapa">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.79829193287!2d-103.69995169012704!3d19.247620646489036!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x84255a9a4122fc95%3A0x6b3bed10118f15c!2sUniversidad%20de%20Colima!5e0!3m2!1ses!2smx!4v1711928534293!5m2!1ses!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			</div>
		</section>
		<!--Fin de Sección para poner la localización, Inicio de Caracteristicas-->
		<section id="caracteristicas">
			<div id="caracteristicas_contenido">
				<div id="cgrafico"> <img src="Imagenes/MuralColegio.jpg" alt="Imagen de mural de colibrí en la biblioteca"></div>
				<div id="txt">
					<h1>Características</h1>
					<p>Somos una institución educativa de preparatoria pública y autónoma, donde nuestra misión es ofrecer una formación plena e integral a nuestros estudiantes, enfocándonos en el desarrollo de sus habilidades y el crecimiento personal.
						Como institución, nos caracterizamos por brindar una educación de calidad, igualitaria y pertinente a las necesidades de nuestra comunidad. Estamos comprometidos con nuestro deber social y trabajamos arduamente para garantizar que cada uno de nuestros alumnos reciba la atención y los recursos necesarios para alcanzar su máximo potencial.
						<br><br>Nuestro objetivo principal es formar ciudadanos íntegros, con sólidos valores éticos y morales, capaces de enfrentar los desafíos del mundo actual. Fomentamos un ambiente de respeto, inclusión y colaboración, donde cada estudiante se sienta valorado y apoyado en su proceso de aprendizaje.
						Contamos con un equipo docente altamente capacitado y dedicado, que se esfuerza por implementar metodologías innovadoras y estrategias personalizadas para atender las necesidades individuales de nuestros alumnos. Además, ofrecemos una amplia gama de actividades extracurriculares, desde deportes hasta expresión artística, con el fin de promover el desarrollo integral de nuestros estudiantes.
						<br> <br> En el Colegio Montellano, creemos firmemente en la importancia de la colaboración entre la institución, la familia y la comunidad. Trabajamos de la mano con los padres de familia para asegurar un acompañamiento constante y efectivo en el proceso educativo de nuestros estudiantes.
						Nos enorgullece ser una institución pública comprometida con la equidad y la inclusión. Nuestras aulas son espacios seguros y aptos donde se celebra la diversidad y se fomenta el respeto mutuo.
					</p>
					<br><br>
					<p>Algunos aspectos importantes acerca de nuestra institución son los siguientes: <br>
						<strong>Código:</strong>06UCT0016T <br>
						<strong>Dirección:</strong>Universidad de Colima, Avenida Universidad 333, Las Víboras, 28040 Colima, Col.<br>
						<strong>Teléfono de la institución:</strong>(312) 316-1000<br>
						<strong>Modalidad:</strong>Educación presencial y en línea, con programas especializados en bilingüismo y tecnología.<br>
						<strong>Código postal:</strong>28040<br>
						<strong>Email:</strong> <a href="mailto:colegiomontellano@gmail.com">colegiomontellano@gmail.com</a><br>
						<strong>Código de vestimenta: </strong>Uniforme escolar
					</p>
				</div>
			</div>
		</section>
		<!--Fin de Sección caracteristicas, Inicio de Instalaciones-->
		<section id="instalaciones">
			<div id="instalaciones_contenido">
				<h1>Instalaciones</h1> <br>
				<div id="cgrafico">
					<img src="Imagenes/Entrada.jpg" alt="Entrada a la institución" id="Entrada">
					<img src="Imagenes/MuralInstitucional.jpg" alt="Mural central del campus" id="Mural">
					<img src="Imagenes/OpcionSalon6Este.jpg" alt="Salón" id="Biblioteca">
				</div>
				<div id="txt">
					<br>
					<p>En el Colegio Montellano, contamos con instalaciones de primera calidad, diseñadas para brindar a sus estudiantes un entorno propicio para su desarrollo académico y personal.
						Sus amplios y luminosos salones de clase están equipados con tecnología de vanguardia, garantizando un aprendizaje dinámico e interactivo. Además de que los estudiantes tienen
						acceso a espacios como un centro deportivo adecuado para la práctica de diversos deportes, una biblioteca, un edificio de servicios y áreas de descanso para
						el uso de la comunidad.</p>
				</div>
			</div>
		</section>
		<!--Fin de Sección instalaciones, Inicio de servicios-->
		<section id="servicios">
			<div id="servicios_contenido">
				<h1>Servicios</h1>
				<div id="txt">
					<p>Serivicios para los integrantes del Colegio Montellano</p>
				</div>
				<div id="cgrafico">
					<div id="servicio">
						<img src="Imagenes/Biblioteca por fuera.jpg" alt="Servicio de Biblioteca">
						<p>Biblioteca y edificio de cultural</p>
					</div>
					<div id="servicio">
						<img src="Imagenes/OpPolideportivo4Este.jpg" alt="Servicio de polideportivo">
						<p>Polideportivo</p>
					</div>
					<div id="servicio">
						<img src="Imagenes/MuralInstitucional.jpg" alt="Áreas cultural">
						<p>Áreas culturales</p>
					</div>
					<div id="servicio">
						<img src="Imagenes/AreaDescanso.jpg" alt="Áreas de descando">
						<p>Áreas verdes y de descanso</p>
					</div>
					<div id="servicio">
						<img src="Imagenes/Becas.jpg" alt="Servicio de becas">
						<p>Becas para estudiantes de alto rendimiento</p>
					</div>
					<div id="servicio">
						<img src="Imagenes/Sanitarios.jpg" alt="Servicio de santarios">
						<p>Sanitarios</p>
					</div>
					<div id="servicio">
						<img src="Imagenes/YoutubeP.jpg" alt="Youtube premium">
						<p>Youtube premium</p>
					</div>
				</div>
			</div>
		</section>
		<!--Fin de Sección de servicios, Inicio de Informacion-->
		<section id="informacion">
			<div id="txt">
				<h1>Información y metas</h1>
				<p>El Colegio Montellano es una institución educativa de larga trayectoria en la ciudad, comprometida con la formación integral de jóvenes estudiantes. Nuestra misión es cultivar en ellos valores éticos, pensamiento crítico y excelencia académica, para que se conviertan en líderes comprometidas con el desarrollo de la sociedad. Desde su fundación en 1952, el Colegio Montellano ha sido un referente en la educación media superior, ofreciendo un ambiente seguro y estimulante para el crecimiento personal y profesional de nuestros estudiantes. <br><br>
					Contamos con un cuerpo docente altamente calificado y dedicado, que utiliza metodologías innovadoras para fomentar el aprendizaje activo y significativo. Nuestro plan de estudios abarca una amplia gama de disciplinas, desde las ciencias exactas hasta las humanidades, permitiendo a las estudiantes explorar sus intereses y desarrollar habilidades diversas. Además, ofrecemos una variedad de actividades extracurriculares, como talleres de liderazgo, voluntariado social y programas de intercambio internacional, que enriquecen la experiencia de los y las estudiantes. <br><br>
					La institución se enorgullece de contar con modernas instalaciones diseñadas para satisfacer las necesidades académicas y personales de la comunidad de estudiantes. Nuestras aulas están equipadas con tecnología de vanguardia, y contamos con una biblioteca completa, laboratorios de ciencias, salas de cómputo y espacios para actividades deportivas y culturales. Nos esforzamos por crear una comunidad diversa y acogedora, donde puedan desarrollar relaciones significativas. Nuestro objetivo es que cada estudiante que pase por nuestras aulas se convierta en alguien integro, con un fuerte sentido de la responsabilidad social y la capacidad de marcar la diferencia en el mundo.
				</p>
				<p>Algunos de los que formamos parte de la institución y nos esforzamos siempre por mejorar son:<br><br>
					<strong>Equipo directivo</strong> <br><br>
					<strong>Directora:</strong>Mtra. Eréndira Lizbeth Fernández Rivera <br>
					<strong>Secretario administrativo: </strong>CP. Francisco Fidel Ruíz Álvarez <br>
					<strong>Coordinadoras académicas:</strong>Mtra. Norma Guadalupe Mesina Manzo y Licda. Zahira Vanessa Hernández Cruz <br><br>
					Además de docentes con una gran preparación y conocimentos en sus respectivas áreas de enseñanza, a continuación se mencionarán a algunos miembros del cuerpo docente. <br> <br>
					<strong>Cuerpo docente:</strong><br> <br>
					Mtra. Elena Cruz <br> Mtro. Pedro Sánchez <br> Mtra. Isabel Vargas <br> Mtro. Diego Méndez
				</p>
			</div>
		</section>
		<!--Fin de Sección informacion, Inicio de Proyectos-->
		<section id="proyectos">
			<div id="proyectos_contenido">
				<h1>Proyectos institucionales</h1>
				<div id="cgrafico"> <img src="Imagenes/Metas.jpg" alt="Imagen de colibrí institucional alcanzando metas"></div>
				<div id="txt">
					<p>El Colegio Montellano ofrece una amplia variedad de proyectos y actividades que enriquecen la experiencia educativa de sus estudiantes. Estos proyectos están diseñados para fomentar el desarrollo personal, académico y social de los estudiantes.
						Uno de los proyectos destacados es el programa de acompañamiento entre las estudiantes del colegio y las residentes de la Residencia Cándida María de Jesús. Este proyecto conjunto busca crear vínculos de solidaridad y apoyo mutuo entre los jóvenes, fomentando valores como la empatía, la generosidad y el compromiso social.
					</p>
				</div>
				<div id="txt">
					<p>Además, el colegio ha lanzado un proyecto de reforestación en colaboración con la Universidad de Salamanca y la comunidad. Este proyecto, denominado "Verde por el Futuro", busca plantar más de 1.000 árboles en un parque natural cercano a la ciudad, con el objetivo de reducir el impacto ambiental y promover la conciencia ecológica entre las estudiantes. Las y los jóvenes participan activamente en la planificación, ejecución y seguimiento del proyecto,
						desarrollando habilidades de liderazgo, trabajo en equipo y responsabilidad ambiental.</p>
				</div>
				<div id="cgrafico"> <img src="Imagenes/CampañaReforest.jpg" alt="Imagen de colibrí representando una campaña de reforestación"></div>

				<div id="txt100">
					<p>Otro de nuestros proyectos relevantes es el viaje cultural anual que realizan las estudiantes de
						semestres superiores. En 2023, el destino elegido fue Chiapas, donde las jóvenes tuvieron la
						oportunidad de visitar y disfrutar de los principales atractivos de la ciudad y lugares culturales, enriqueciendo su conocimiento y experiencia. Además de estos proyectos, el colegio ofrece una amplia gama de actividades extracurriculares, estas actividades complementan la formación académica de las estudiantes y les permiten desarrollar habilidades y relaciones que les serán útiles en su futuro profesional y personal.</p>
				</div>
			</div>
		</section>
		<!--Fin de Sección proyectos, Inicio de Universitarios-->
		<section id="universitarios">
			<h1>Universitarios</h1>
			<div id="universitarios_contenido">
				<div id="txt">
					<p>Bienvenidos al Colegio Montellano, un espacio dedicado a potenciar el crecimiento académico, personal y profesional de nuestras y nuestros estudiantes. En esta sección, encontrarás información relevante y recursos diseñados para enriquecer tu experiencia universitaria y apoyarte en tu desarrollo integral.</p>
				</div>
				<div id="elemento">
					<h3>Apoyo académico</h3>
					<p>En el Colegio Montellano, nos comprometemos a brindarte el apoyo académico necesario para alcanzar tus metas educativas. Contamos con tutores especializados, salas de estudio equipadas y acceso a recursos bibliográficos y tecnológicos que facilitarán tu proceso de aprendizaje.</p>
				</div>
				<div id="elemento">
					<h3>Oportunidades de desarrollo</h3>
					<p>Explora nuestras actividades extracurriculares, como talleres de liderazgo, voluntariado social, programas de intercambio internacional y eventos culturales y deportivos. Estas oportunidades te permitirán desarrollar habilidades, ampliar tu red de contactos y enriquecer tu formación.</p>
				</div>
				<div id="elemento">
					<h3>Proyectos y compromiso social</h3>
					<p>Participa en nuestros proyectos solidarios y de impacto social, como el programa de acompañamiento con la Residencia y el proyecto de reforestación "Verde por el Futuro". Estas iniciativas te brindarán la oportunidad de contribuir positivamente a la comunidad y desarrollar tu conciencia cívica y ambiental.</p>
				</div>
				<div id="elemento">
					<h3>Orientación y bienestar</h3>
					<p>En el Colegio Montellano, tu bienestar es nuestra prioridad. Contamos con servicios de orientación académica y personal, así como espacios de convivencia y actividades recreativas que promueven un ambiente saludable y enriquecedor para tu desarrollo integral.</p>
				</div>
				<div id="elemento">
					<h3>Red de estudiantes</h3>
					<p>Únete a nuestra red de exalumnos y mantén contacto con compañeros, accede a oportunidades laborales, eventos exclusivos y recursos para seguir creciendo profesionalmente. En el Colegio Montellano, la comunidad es un vínculo que perdura más allá de la etapa académica.
						En el Colegio Montellano, te acompañamos en tu camino, brindándote las herramientas y el apoyo necesario para que alcances todo tu potencial y te conviertas en un líder comprometido con el cambio positivo en la sociedad. ¡Bienvenidos a una experiencia educativa única y enriquecedora!
					</p>
				</div>
			</div>
		</section>

	</section>

	<!-- Pie de página -->
	<footer>
		<img src="Imagenes/LogoBlanco.png" alt="Logo Colegio Montellano" class="logo">
		<div>
			<p class="contacto">Contacto: colegiomontellano@gmail.com | Teléfono: (312) 316-1000</p>
			<p class="direccion">Dirección: Av. Principal #123, Ciudad Montellano</p>
			<p class="derechos">&copy; 2024 Colegio Montellano. Todos los derechos reservados.</p>
		</div>
	</footer>
</body>

</html>