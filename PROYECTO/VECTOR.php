
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncios Vector - Creando Anuncios con Pasión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }
        header {
            background: #333;
            color: #fff;
            padding-top: 30px;
            min-height: 70px;
            border-bottom: #0779e4 3px solid;
            text-align: center;
            position: relative; /* Agregado para posicionar el logo */
        }
        header h1 {
            margin: 0;
            padding-bottom: 10px;
        }
        .logo-container {
            position: absolute;
            top: 10px;
            left: 10%;
            transform: translateX(-50%);
        }
        .logo {
            width: 60px;
            height: auto;
        }
        nav {
            background: #ff0080;
            color: #fff;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 16px;
            margin: 0 15px;
        }
        section {
            padding: 20px 0;
            border-bottom: #ccc 1px solid;
            background: #fff;
            margin-bottom: 20px;
        }
        h2 {
            text-align: center;
            color: #0779e4;
        }
        .info-card {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            display: flex; /* Nuevo estilo para alinear contenido */
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            text-align: center;
        }
        .services-grid h3 {
            color: #333;
        }
        .services-grid img {
            max-width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            text-align: center;
        }
        .project-card {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .project-card img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        footer {
            text-align: center;
            padding: 20px;
            background:rgb(255,51,102);
            color:rgb(255,51,51);
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <div class="logo-container">
                <img src="https://via.placeholder.com/60" alt="Logo de Anuncios Vector" class="logo">
            </div>
            <h1>Anuncios Vector</h1>
            <p>Creando la imagen de tu negocio en Ensenada</p>
        </div>
    </header>

    <nav>
        <a href="#historia">Historia</a>
        <a href="#servicios">Servicios</a>
        <a href="#proyectos">Proyectos</a>         <a href="#contacto">Contacto</a>
        <a href="#horario">Horario</a>
    </nav>

    <div class="container">

        <section id="historia">
            <h2>Nuestra Historia</h2>
            <div class="info-card">
                <p>Hace seis años, en el corazón de Ensenada, nació <strong>Anuncios Vector</strong> con la visión de transformar ideas en realidad visual. Lo que comenzó como un pequeño taller impulsado por la pasión y la creatividad, ha crecido hasta convertirse en un referente en la fabricación de anuncios publicitarios en la región.</p>
                <p>En un entorno donde la imagen lo es todo, hemos evolucionado junto a nuestros clientes, adaptándonos a las nuevas tecnologías y manteniendo siempre la calidad artesanal que nos distingue. Nuestra historia es la suma de cada letrero luminoso que hemos encendido, de cada letra 3D que hemos fabricado y de cada proyecto que ha superado las expectativas.</p>
                <p>Hoy, con la misma dedicación del primer día, seguimos comprometidos con la misión de ser el socio creativo de negocios locales y grandes empresas, demostrando que <strong>"todo vale si va más allá de la imaginación."</strong></p>
            </div>
        </section>

        <section id="servicios">
            <h2>Nuestros Servicios</h2>
            <div class="services-grid">
                <div class="info-card">
                    <h3>Anuncios Luminosos</h3>
                    <img src="https://via.placeholder.com/300x200?text=Anuncio+Luminoso" alt="Imagen de anuncio luminoso">
                    <p>Diseño y fabricación de anuncios luminosos para que tu negocio destaque día y noche. Usamos tecnología LED de alta eficiencia.</p>
                </div>
                <div class="info-card">
                    <h3>Letras 3D</h3>
                    <img src="https://via.placeholder.com/300x200?text=Letras+3D" alt="Imagen de letras 3D">
                    <p>Producción de letras corpóreas en diversos materiales como acrílico, PVC y metal, ideales para dar volumen y presencia a tu marca.</p>
                </div>
                <div class="info-card">
                    <h3>Corte CNC</h3>
                    <img src="https://via.placeholder.com/300x200?text=Corte+CNC" alt="Imagen de corte CNC">
                    <p>Servicios de corte por control numérico de alta precisión para una variedad de materiales, desde madera hasta acrílico y metales.</p>
                </div>
                <div class="info-card">
                    <h3>Estructuras Metálicas</h3>
                    <img src="https://via.placeholder.com/300x200?text=Estructura+Metálica" alt="Imagen de estructura metálica">
                </div>
                <div class="info-card">
                    <h3>Artículos Personalizados</h3>
                    <img src="https://via.placeholder.com/300x200?text=Artículos+Personalizados" alt="Imagen de artículos personalizados">
                    <p>Creamos artículos y regalos personalizados con el logo o diseño que desees, perfectos para promocionar tu marca.</p>
                </div>
            </div>
            <div class="info-card" style="text-align: center; margin-top: 20px;">
                <p>Cualquier tipo de anuncio que usted nos pida o solicite, lo haremos sin problema alguno. ¡Su imaginación es nuestro único límite!</p>
            </div>
        </section>
        <hr>

                <section id="proyectos">
            <h2>Nuestros Proyectos Recientes</h2>
            <div class="projects-grid">
                <div class="project-card">
                    <h3>Proyecto Letrero Luminoso</h3>
                    <img src="https://via.placeholder.com/400x250?text=Proyecto+1" alt="Imagen del proyecto 1">
                    <p>Fabricación e instalación de un letrero luminoso moderno para un restaurante local.</p>
                </div>
                <div class="project-card">
                    <h3>Letras 3D para Boutique</h3>
                    <img src="https://via.placeholder.com/400x250?text=Proyecto+2" alt="Imagen del proyecto 2">
                    <p>Producción de letras corpóreas en acrílico con iluminación interna para la fachada de una boutique.</p>
                </div>
                <div class="project-card">
                    <h3>Señalética Interior</h3>
                    <img src="https://via.placeholder.com/400x250?text=Proyecto+3" alt="Imagen del proyecto 3">
                    <p>Diseño e instalación de señalética interna y externa para un edificio de oficinas, utilizando corte CNC.</p>
                </div>
            </div>
        </section>
        <hr>

        <section id="contacto">
            <h2>Información de Contacto</h2>
            <div class="info-card">
                <p><strong>Dirección:</strong> Calle San Marcos y Av. Guadalupe Victoria #215, Delante, Ensenada, México, 22800</p>
                <p><strong>Área de servicio:</strong> Baja California, México</p>
                <p><strong>Teléfono Celular:</strong> 646 294 3743</p>
                <p><strong>WhatsApp:</strong> +52 1 646 400 6065</p>
                <p><strong>Correo electrónico:</strong> vectorensenada@gmail.com</p>
                <p><strong>Sitio web:</strong> <a href="https://sites.google.com/ite.edu.mx/anunciosvectorensenada/ubicacion?authuser=0" target="_blank">sites.google.com/ite.edu.mx/...</a></p>
            </div>
        </section>
        <hr>
        
        <section id="horario">
            <h2>Horario de Atención</h2>
            <div class="info-card">
                <p><strong>Lunes a Viernes:</strong> 8:00 a. m. - 6:00 p. m.</p>
                <p><strong>Sábado y Domingo:</strong> CERRADO</p>
            </div>
        </section>

    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Anuncios Vector. Todos los derechos reservados.</p>
    </footer>

</body>
</html>