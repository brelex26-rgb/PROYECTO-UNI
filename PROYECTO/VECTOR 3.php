<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncios Vector - Creando Anuncios con Pasión</title>
    <style>
        /* Paleta de colores:
           - Rosa vibrante para resaltar: #e91e63
           - Rosa claro para acentos: #f8bbd0
           - Gris claro para fondo: #f5f5f5
           - Gris oscuro para texto: #424242
           - Negro para títulos: #212121
        */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5; /* Fondo gris claro */
            color: #424242; /* Texto gris oscuro */
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }
        header {
            background: #212121; /* Fondo oscuro */
            color: #fff;
            padding-top: 30px;
            min-height: 70px;
            border-bottom: #e91e63 3px solid; /* Borde rosa vibrante */
            text-align: center;
        }
        header h1 {
            margin: 0;
            padding-bottom: 10px;
        }
        nav {
            background: #e91e63; /* Fondo rosa vibrante */
            color: #fff;
            padding: 10px;
            text-align: center;
            /* Estilo para los enlaces de navegación */
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 16px;
            margin: 0 15px;
            padding: 5px 10px;
            transition: background-color 0.3s ease;
        }
        nav a:hover {
            background-color: #c2185b; /* Rosa más oscuro al pasar el ratón */
        }
        section {
            padding: 20px 0;
            border-bottom: #ddd 1px solid;
            background: #fff;
            margin-bottom: 20px;
        }
        h2 {
            text-align: center;
            color: #e91e63; /* Títulos en rosa vibrante */
        }
        .info-card {
            background: #fafafa;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #eee;
            border-left: 5px solid #f8bbd0; /* Borde de acento rosa claro */
        }
        .services-grid, .projects-grid, .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            text-align: center;
        }
        .services-grid h3 {
            color: #e91e63;
        }
        .projects-grid img, .gallery-grid img {
            width: 100%;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .projects-grid img:hover, .gallery-grid img:hover {
            transform: scale(1.05); /* Efecto de zoom al pasar el ratón */
        }
        footer {
            text-align: center;
            padding: 20px;
            background: #e91e63; /* Fondo rosa vibrante */
            color: #fff;
            margin-top: 20px;
        }
        footer p {
            margin: 0;
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <h1>Anuncios Vector</h1>
            <p>Creando la imagen de tu negocio en Ensenada</p>
        </div>
    </header>

    <nav>
        <a href="#historia">Historia</a>
        <a href="#servicios">Servicios</a>
        <a href="#proyectos">Proyectos</a> <a href="#galeria">Galería</a> <a href="#contacto">Contacto</a>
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
                    <p>Diseño y fabricación de anuncios luminosos para que tu negocio destaque día y noche. Usamos tecnología LED de alta eficiencia.</p>
                    <a href="#" style="color: #e91e63;">Más información sobre este servicio</a> </div>
                <div class="info-card">
                    <h3>Letras 3D</h3>
                    <p>Producción de letras corpóreas en diversos materiales como acrílico, PVC y metal, ideales para dar volumen y presencia a tu marca.</p>
                    <a href="#" style="color: #e91e63;">Más información sobre este servicio</a> </div>
                <div class="info-card">
                    <h3>Corte CNC</h3>
                    <p>Servicios de corte por control numérico de alta precisión para una variedad de materiales, desde madera hasta acrílico y metales.</p>
                    <a href="#" style="color: #e91e63;">Más información sobre este servicio</a> </div>
                <div class="info-card">
                    <h3>Estructuras Metálicas</h3>
                    <p>Fabricamos estructuras metálicas robustas y seguras para soportar tus anuncios, rótulos y otros proyectos de gran formato.</p>
                    <a href="#" style="color: #e91e63;">Más información sobre este servicio</a> </div>
                <div class="info-card">
                    <h3>Artículos Personalizados</h3>
                    <p>Creamos artículos y regalos personalizados con el logo o diseño que desees, perfectos para promocionar tu marca.</p>
                    <a href="#" style="color: #e91e63;">Más información sobre este servicio</a> </div>
            </div>
            <div class="info-card" style="text-align: center; margin-top: 20px;">
                <p>Cualquier tipo de anuncio que usted nos pida o solicite, lo haremos sin problema alguno. ¡Su imaginación es nuestro único límite!</p>
            </div>
        </section>

        <section id="proyectos">
            <h2>Proyectos Recientes</h2>
            <div class="projects-grid">
                <div class="info-card">
                    <h3>Proyecto Luminoso "Café & Arte"</h3>
                    <img src="https://placehold.co/400x300/f8bbd0/424242?text=Imagen+de+Proyecto+1" alt="Descripción del Proyecto 1">
                    <p>Fabricación e instalación de letreros luminosos con acabado vintage para una cafetería local.</p>
                </div>
                <div class="info-card">
                    <h3>Letras 3D "Innovate Hub"</h3>
                    <img src="https://placehold.co/400x300/f8bbd0/424242?text=Imagen+de+Proyecto+2" alt="Descripción del Proyecto 2">
                    <p>Letras corpóreas en acrílico blanco y negro para un centro de innovación tecnológica.</p>
                </div>
                <div class="info-card">
                    <h3>Corte CNC "Restaurante Mar y Sol"</h3>
                    <img src="https://placehold.co/400x300/f8bbd0/424242?text=Imagen+de+Proyecto+3" alt="Descripción del Proyecto 3">
                    <p>Diseño y corte de letrero en madera con detalles marinos, perfectos para la identidad del restaurante.</p>
                </div>
            </div>
        </section>

        <section id="galeria">
            <h2>Galería de Imágenes</h2>
            <div class="gallery-grid">
                <img src="https://placehold.co/300x300/e91e63/fff?text=Galería+1" alt="Imagen de Galería 1">
                <img src="https://placehold.co/300x300/e91e63/fff?text=Galería+2" alt="Imagen de Galería 2">
                <img src="https://placehold.co/300x300/e91e63/fff?text=Galería+3" alt="Imagen de Galería 3">
                <img src="https://placehold.co/300x300/e91e63/fff?text=Galería+4" alt="Imagen de Galería 4">
                <img src="https://placehold.co/300x300/e91e63/fff?text=Galería+5" alt="Imagen de Galería 5">
                <img src="https://placehold.co/300x300/e91e63/fff?text=Galería+6" alt="Imagen de Galería 6">
            </div>
        </section>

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