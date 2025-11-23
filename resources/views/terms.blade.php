<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Términos y Condiciones - ObraControl</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('assets/css/portal.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/auth-style.css') }}" rel="stylesheet" />

    <style>
        /* Paleta de colores industrial */
        :root {
            --oc-rust: #B85C38; /* Principal: Terracota/Óxido */
            --oc-rust-dark: #8C452A; /* Hover: Óxido Oscuro */
            --oc-gray: #333C45; /* Fondo/Texto: Gris Pizarra Metálico */
            --oc-light-gray: #f8f8f8; /* Fondo de la app */
            --oc-font: 'Inter', sans-serif;
        }

        body {
            background-color: var(--oc-light-gray);
            font-family: var(--oc-font);
        }
        .terms-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
            padding: 40px;
            max-width: 900px;
            margin: 50px auto;
            position: relative;
            text-align: center;
            border-top: 5px solid var(--oc-rust); /* Detalle de color */
        }
        .logo-container {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 10;
        }
        .logo-container img {
            height: 100px; /* Tamaño del logo */
            width: auto;
        }
        h1 {
            color: var(--oc-gray); /* Título principal en gris oscuro */
            font-weight: 700;
            margin-bottom: 30px;
        }
        h3 {
            color: var(--oc-rust); /* Subtítulos en terracota */
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 15px;
            text-align: left;
            border-bottom: 1px solid var(--oc-light-gray); /* Separador sutil */
            padding-bottom: 5px;
        }
        p {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #555; /* Texto general un poco más suave */
            text-align: left;
            margin-bottom: 15px;
        }
        ul {
            margin-left: 20px;
            text-align: left;
            color: #555;
        }
        .text-link {
            color: var(--oc-rust);
            text-decoration: none;
            font-weight: 500;
        }
        .text-link:hover {
            text-decoration: underline;
            color: var(--oc-rust-dark);
        }

        .btn-regresar {
            background-color: var(--oc-gray); /* Botón en gris pizarra */
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            margin-bottom: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none; /* Asegura que no tenga subrayado por defecto */
            display: inline-block; /* Para centrarlo si es necesario */
        }
        .btn-regresar:hover {
            background-color: #4f5b68; /* Un gris un poco más claro al pasar el mouse */
            color: white;
            text-decoration: none;
        }
        .footer-text {
            color: #777;
            margin-top: 40px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="terms-container">
        <div class="logo-container">
            <img src="{{ asset('images/LogoObraControl.png') }}" alt="Logo ObraControl">
        </div>
        <br></br>
        <br></br>
        <h1 class="mb-4">Términos y Condiciones</h1>
        <p>
            Bienvenido a ObraControl, la plataforma web para la gestión eficiente de proyectos de construcción. 
            Al utilizar nuestro sistema, aceptas cumplir con los siguientes términos y condiciones:
        </p>

        <h3>1. Uso del Sistema</h3>
        <p>
            El acceso y uso de ObraControl está reservado para usuarios autorizados. Queda prohibido el uso no autorizado o malintencionado que pueda afectar la operación del sistema o la integridad de los datos.
        </p>

        <h3>2. Creación y Gestión de Proyectos</h3>
        <p>
            Los usuarios pueden crear, modificar y administrar proyectos y obras, gestionar costos y personal, y registrar avances según los permisos asignados.
        </p>

        <h3>3. Seguridad y Confidencialidad</h3>
        <p>
            Los usuarios deben mantener confidenciales sus credenciales de acceso y notificar inmediatamente cualquier acceso no autorizado o sospechoso.
        </p>

        <h3>4. Responsabilidad</h3>
        <p>
            ObraControl no se responsabiliza por errores de registro de datos o uso incorrecto del sistema por parte de los usuarios.
        </p>

        <h3>5. Modificaciones de los Términos</h3>
        <p>
            Nos reservamos el derecho de modificar estos términos en cualquier momento, informando a los usuarios mediante notificaciones en la plataforma.
        </p>

        <h3>6. Contacto</h3>
        <p>
            Para dudas o comentarios respecto a estos términos, puedes contactarnos en <a href="mailto:obracontrol@gmail.com" class="text-link">obracontrol@gmail.com</a>.
        </p>

        <a class="btn-regresar" href="/register">&#8592; Regresar</a>

        <p class="text-center footer-text">&copy; {{ date('Y') }} ObraControl - Todos los derechos reservados.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>