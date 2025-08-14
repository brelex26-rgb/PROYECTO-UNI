<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncios Vector - Creando Anuncios con Pasión</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8; /* Gris claro */
            color: #333;
        }
        .container {
            width: 90%;
            max-width: 1100px;
            margin: auto;
            overflow: hidden;
        }
        header {
            background: #2c2c2c;
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 2.5em;
            color: #ff3366; /* Rosa */
        }
        header p {
            margin: 5px 0 0;
            font-size: 1.2em;
            font-style: italic;
        }
        /* Estilos de la navegación */
        nav {
            background: #ff3366; /* Rosa */
            color: #fff;
            padding: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav a {
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 1em;
            margin: 0 15px;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        nav a:hover {
            background-color: #e6004c; /* Rosa oscuro al pasar el ratón */
        }
        /* Estilos para las secciones principales */
        section {
            padding: 40px 0;
            margin-bottom: 20px;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #ff3366; /* Rosa */
            margin-bottom: 30px;
            font-size: 2em;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        .info-card {
            background: #f8f8f8; /* Gris claro */
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        /* Estilos para la cuadrícula de servicios y proyectos */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            text-align: center;
        }
        .grid-item {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .grid-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .grid-item img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .grid-item h3 {
            color: #ff3366; /* Rosa */
            font-size: 1.5em;
        }
        /* Estilos para el mapa de Google Maps */
        .map-container {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
        /* Estilos del pie de página */
        footer {
            text-align: center;
            padding: 20px;
            background: #ff3366; /* Rosa */
            color: #fff;
            margin-top: 20px;
        }
        footer a {
            color: #fff;
            text-decoration: underline;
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
        <div class="container">
            <a href="#historia">Inicio</a>
            <a href="#servicios">Servicios</a>
            <a href="#proyectos">Proyectos</a>
            <a href="#contacto">Contacto</a>
            <a href="#horario">Horario</a>
        </div>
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
            <div class="grid-container">
                <div class="grid-item">
                    <img src="https://via.placeholder.com/300x200" alt="Anuncios Luminosos">
                    <h3>Anuncios Luminosos</h3>
                    <p>Diseño y fabricación de anuncios luminosos para que tu negocio destaque día y noche. Usamos tecnología LED de alta eficiencia.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/300x200" alt="Letras 3D">
                    <h3>Letras 3D</h3>
                    <p>Producción de letras corpóreas en diversos materiales como acrílico, PVC y metal, ideales para dar volumen y presencia a tu marca.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/300x200" alt="Corte CNC">
                    <h3>Corte CNC</h3>
                    <p>Servicios de corte por control numérico de alta precisión para una variedad de materiales, desde madera hasta acrílico y metales.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/300x200" alt="Estructuras Metálicas">
                    <h3>Estructuras Metálicas</h3>
                    <p>Fabricamos estructuras metálicas robustas y seguras para soportar tus anuncios, rótulos y otros proyectos de gran formato.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/300x200" alt="Artículos Personalizados">
                    <h3>Artículos Personalizados</h3>
                    <p>Creamos artículos y regalos personalizados con el logo o diseño que desees, perfectos para promocionar tu marca.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/300x200" alt="Instalación">
                    <h3>Instalación</h3>
                    <p>Ofrecemos servicios de instalación profesional para asegurar que tus anuncios queden perfectos y seguros.</p>
                </div>
            </div>
        </section>

        <section id="proyectos">
            <h2>Nuestros Proyectos</h2>
            <div class="info-card">
                <p style="text-align: center;">Aquí puedes mostrar algunos de nuestros trabajos más destacados. Haz clic en cada imagen para ver más detalles.</p>
            </div>
            <div class="grid-container">
                <div class="grid-item">
                    <img src="https://via.placeholder.com/400x300" alt="Proyecto 1">
                    <h3>Anuncio Luminoso para Restaurante</h3>
                    <p>Anuncio fabricado en acrílico con iluminación LED para un restaurante local.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/400x300" alt="Proyecto 2">
                    <h3>Letras 3D para Boutique</h3>
                    <p>Letras corpóreas de metal con acabado de alta calidad para la fachada de una boutique.</p>
                </div>
                <div class="grid-item">
                    <img src="https://via.placeholder.com/400x300" alt="Proyecto 3">
                    <h3>Rótulo de Acrílico</h3>
                    <p>Rótulo con corte CNC de precisión para una oficina corporativa.</p>
                </div>
                </div>
        </section>

        <section id="contacto">
            <h2>Información de Contacto</h2>
            <div class="info-card">
                <div class="grid-container" style="gap: 10px;">
                    <div style="text-align: left;">
                        <p><strong>Dirección:</strong> Calle San Marcos y Av. Guadalupe Victoria #215, Delante, Ensenada, México, 22800</p>
                        <p><strong>Área de servicio:</strong> Baja California, México</p>
                        <p><strong>Teléfono Celular:</strong> 646 294 3743</p>
                        <p><strong>WhatsApp:</strong> <a href="https://wa.me/5216464006065" target="_blank">+52 1 646 400 6065</a></p>
                        <p><strong>Correo electrónico:</strong> <a href="mailto:vectorensenada@gmail.com">vectorensenada@gmail.com</a></p>
                    </div>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3362.434479904797!2d-116.60155098485233!3d31.865913281245038!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80d88ef56b9c9f7d%3A0x6a2c31c9a6a8e5b4!2sAnuncios%20Vector!5e0!3m2!1ses-419!2smx!4v1628520268596!5m2!1ses-419!2smx" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="horario">
            <h2>Horario de Atención</h2>
            <div class="info-card" style="text-align: center;">
                <p><strong>Lunes a Viernes:</strong> 8:00 a. m. - 6:00 p. m.</p>
                <p><strong>Sábado y Domingo:</strong> CERRADO</p>
            </div>
        </section>

    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 Anuncios Vector. Todos los derechos reservados.</p>
            <p>Diseño y desarrollo por Anuncios Vector</p>
        </div>
    </footer>

</body>
</html>