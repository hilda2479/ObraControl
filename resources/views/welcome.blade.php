<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>OBRA CONTROL V2</title>
    <!-- Cargamos Tailwind CSS desde CDN para hacerlo autoejecutable -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Definición de la fuente Inter como la principal */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        // Colores Industriales: Rust y Gris Metálico
                        'oc-rust': '#B85C38', // Terracota / Óxido
                        'oc-rust-dark': '#8C452A', // Óxido Oscuro para hover
                        'oc-gray': '#333C45', // Gris Pizarra Metálico
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans">

    <!-- HEADER: Fondo Gris Metálico y con sombra -->
    <header class="bg-oc-gray text-white sticky top-0 z-50 shadow-xl">
        <div class="max-w-7xl mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-2xl font-extrabold tracking-wider">ObraControl</h1>
            
            <!-- NAV DESKTOP (Mostrado solo en md+) -->
            <nav class="hidden md:flex space-x-6 items-center">
                <a href="#servicios" class="hover:text-oc-rust transition">Servicios</a>
                <a href="#contacto" class="hover:text-oc-rust transition">Contacto</a>
                <!-- CONEXIÓN DE RUTA: Iniciar Sesión -->
                <a href="{{ route('login') }}" class="hover:text-oc-rust transition">Iniciar Sesión</a>
                <!-- CONEXIÓN DE RUTA: Registrarse -->
                <a href="{{ route('register') }}" class="bg-oc-rust text-white font-semibold px-4 py-2 rounded-lg hover:bg-oc-rust-dark transition duration-300 shadow-md">
                    Registrarse
                </a>
            </nav>
            
            <!-- BOTÓN MÓVIL (Solo se ve en pantallas pequeñas) -->
            <button class="md:hidden p-2 rounded-md hover:bg-gray-800 transition" aria-label="Toggle Menu">
                 <!-- Icono de menú -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
            </button>
        </div>
    </header>

    <!-- HERO: Impactante y enfocado en la solución -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-6 py-16 md:py-24 flex flex-col md:flex-row items-center">
            
            <!-- Columna de Texto -->
            <div class="md:w-1/2 md:pr-12">
                <h2 class="text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight tracking-tight">
                    El control que tu <span class="text-oc-rust">constructora</span> necesita
                </h2>
                <p class="mt-6 text-xl text-gray-700">
                    Organiza, controla y optimiza cada obra desde un solo lugar. Registra costos, administra personal y mantén la documentación al día.
                    **Diseñado para PyMEs de construcción.**
                </p>
                <div class="mt-8 flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <!-- CONEXIÓN DE RUTA: CTA PRINCIPAL va a Registro -->
                    <a href="{{ route('register') }}" class="bg-oc-rust text-white text-lg font-bold px-8 py-4 rounded-xl shadow-2xl hover:bg-oc-rust-dark hover:shadow-3xl transform hover:scale-[1.02] transition duration-300 text-center">
                        Comenzar Prueba Gratis
                    </a>
                    <!-- CONEXIÓN DE RUTA: CTA SECUNDARIO va a Login -->
                    <a href="{{ route('login') }}" class="border-2 border-oc-rust text-oc-rust text-lg font-semibold px-8 py-4 rounded-xl hover:bg-oc-rust hover:text-white transition duration-300 text-center">
                        Ya tengo cuenta
                    </a>
                </div>
            </div>

            <!-- Columna de Imagen -->
            <div class="md:w-1/2 mt-12 md:mt-0 relative">
                <!-- Imagen real del dashboard cargada desde el directorio public/images -->
                <img src="{{ asset('images/LogoObraControl.png') }}" alt="Interfaz de gestión de ObraControl" class="rounded-2xl shadow-[0_20px_50px_-10px_rgba(0,0,0,0.3)] border border-gray-100" />
                
                <!-- Detalle visual con color de acento -->
                <div class="absolute -bottom-4 -left-4 bg-oc-rust text-white p-3 rounded-full shadow-lg hidden sm:block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2A10 10 0 1 0 22 12A10 10 0 0 0 12 2Zm0 18a8 8 0 1 1 8-8A8 8 0 0 1 12 20Z"/><path d="M16.5 10.5H12V7.5a1 1 0 0 0-2 0V11a1 1 0 0 0 1 1h5.5a1 1 0 0 0 0-2Z"/></svg>
                </div>
            </div>
        </div>
    </section>

    <!-- NOSOTROS / Testimonial: Mejor un beneficio o testimonio aquí -->
    <section id="nosotros" class="py-16 bg-gray-100">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-xl italic text-gray-600">
                "Desde que usamos ObraControl, los reportes de costos salen en tiempo real. Finalmente, tenemos el control total sin necesitar un equipo de IT gigante."
            </p>
            <p class="mt-4 font-semibold text-gray-800">- Ing. Laura R., Gerente de Proyecto en Constructora del Sur</p>
        </div>
    </section>


    <!-- SERVICIOS: Con íconos y efecto de elevación -->
    <section id="servicios" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <p class="text-center text-oc-rust text-lg font-semibold mb-2">LO ESENCIAL</p>
            <h2 class="text-4xl font-bold mb-12 text-gray-900 text-center">Características que impulsan tu obra</h2>
            
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <!-- Tarjeta 1: Gestión -->
                <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-oc-rust hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
                    <!-- Icono (Gráfico o diagrama) -->
                    <div class="mx-auto w-16 h-16 text-oc-rust mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18.7 8l-3.2 4.1-5.1-5.2-3.8 5.1-2-.1"/></svg>
                    </div>
                    <h3 class="font-extrabold text-xl mb-3 text-gray-800">Control de Avances</h3>
                    <p class="text-gray-600">Monitorea el progreso de la obra en tiempo real y compara con el cronograma planificado para evitar retrasos.</p>
                </div>

                <!-- Tarjeta 2: Costos -->
                <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-oc-rust hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
                    <!-- Icono (Bolsa de dinero) -->
                    <div class="mx-auto w-16 h-16 text-oc-rust mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><path d="M16 3v2M8 3v2m11.5 8.8a2.5 2.5 0 0 1-5 0v-5a2.5 2.5 0 0 1 5 0"/></svg>
                    </div>
                    <h3 class="font-extrabold text-xl mb-3 text-gray-800">Presupuesto y Gastos</h3>
                    <p class="text-gray-600">Registra materiales y gastos. Genera reportes automáticos y detecta desviaciones presupuestarias al instante.</p>
                </div>

                <!-- Tarjeta 3: Documentación -->
                <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-oc-rust hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
                    <!-- Icono (Carpeta/Documento) -->
                    <div class="mx-auto w-16 h-16 text-oc-rust mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2zM12 11v6M15 14h-6"/></svg>
                    </div>
                    <h3 class="font-extrabold text-xl mb-3 text-gray-800">Archivo Digital Seguro</h3>
                    <p class="text-gray-600">Guarda contratos, planos y permisos en la nube con acceso restringido y respaldos automáticos seguros.</p>
                </div>
            </div>
            
            <!-- Llamada a la acción al pie de la sección de servicios -->
            <div class="mt-12 text-center">
                 <!-- CONEXIÓN DE RUTA: Va a Registro -->
                 <a href="{{ route('register') }}" class="bg-oc-rust text-white text-lg font-bold px-8 py-4 rounded-xl shadow-lg hover:bg-oc-rust-dark transition duration-300">
                    Ver todas las funcionalidades
                </a>
            </div>
        </div>
    </section>

<!-- CONTACTO: Limpio y con CTA clara -->
<section id="contacto" class="py-20 bg-gray-50 border-t border-gray-200">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-extrabold mb-4 text-gray-900">¿Listo para tomar el control de tu obra?</h2>
        <p class="text-gray-700 mb-10 text-xl">
            Regístrate para empezar tu prueba gratuita. Sin tarjetas, sin compromisos.
        </p>

        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 space-y-6">
             <h3 class="text-2xl font-bold text-oc-rust mb-4">Pregúntanos antes de empezar</h3>

            <!-- Información de Contacto -->
            <div class="grid sm:grid-cols-2 gap-6 text-gray-700 text-left">
                <!-- Email -->
                <div class="flex items-center space-x-3 bg-gray-50 p-4 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-oc-rust flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.854 4.854a2 2 0 002.292 0L21 8m-4 8a2 2 0 01-2 2H7a2 2 0 01-2-2V8a2 2 0 012-2h10a2 2 0 012 2v8z" /></svg>
                    <span class="text-lg font-medium truncate">obracontrol@demo.com</span>
                </div>
                <!-- Teléfono -->
                <div class="flex items-center space-x-3 bg-gray-50 p-4 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-oc-rust flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h2l3 7-1.5 1.5a11 11 0 005 5L15 14l7 3v2a2 2 0 01-2 2h-1a18 18 0 01-16-16v-1a2 2 0 012-2z" /></svg>
                    <span class="text-lg font-medium">+52 238 225 XXXX</span>
                </div>
            </div>

            <!-- CTA FINAL PRINCIPAL -->
            <a href="{{ route('register') }}" class="inline-block mt-8 bg-oc-rust hover:bg-oc-rust-dark text-white font-bold text-xl px-10 py-4 rounded-xl shadow-lg transition duration-300 transform hover:scale-[1.05]">
                ¡Comienza GRATIS Ahora!
            </a>
        </div>
    </div>
</section>


    <!-- FOOTER: Sutil y simple, usando el Gris Metálico -->
    <footer class="bg-oc-gray text-gray-400 py-8">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm">
            <p>&copy; 2025 ObraControl. Todos los derechos reservados.</p>
            <p class="mt-2 md:mt-0">Soluciones de gestión para constructoras medianas y pequeñas.</p>
        </div>
    </footer>

</body>
</html>
