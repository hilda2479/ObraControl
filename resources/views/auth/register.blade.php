<!DOCTYPE html>
<html lang="es"> 
<head>
    <title>Obra Control -- Registro</title>
    
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
    <!-- Enlaces de Bootstrap y CSS personalizado -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- IMPORTANTE: Cargamos los estilos personalizados (auth.css) -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}"> 
</head> 

<body class="p-0">
    <div class="auth-wrapper">
        
        <!-- IZQUIERDA: FORMULARIO -->
        <div class="auth-left">
            <div class="auth-form-container">
                <h2 class="auth-heading text-center mb-5">Regístrate en ObraControl</h2>

                <!-- Display de Errores de Validación -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-4">  
                    @csrf

                    <div class="mb-3">
                        <label class="sr-only" for="name">Nombre Completo</label>
                        <input id="name" name="name" type="text" class="form-control" placeholder="Nombre completo" value="{{ old('name') }}" required autofocus>
                        @error('name') <div class="text-danger mt-1 small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="sr-only" for="email">Correo Electrónico</label>
                        <input id="email" name="email" type="email" class="form-control" placeholder="Correo Electrónico" value="{{ old('email') }}" required>
                        @error('email') <div class="text-danger mt-1 small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="sr-only" for="password">Contraseña</label>
                        <input id="password" name="password" type="password" class="form-control" placeholder="Contraseña" required>
                        @error('password') <div class="text-danger mt-1 small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="sr-only" for="password_confirmation">Confirmar Contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="Confirmar Contraseña" required>
                    </div>

                    <!-- CHECKBOX DE TÉRMINOS Y CONDICIONES (Ruta: 'terms.show') -->
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            Acepto los <a href="{{ route('terms.show') }}" target="_blank" class="text-link">Términos y Condiciones</a>
                        </label>
                        @error('terms') <div class="text-danger mt-1 small">{{ $message }}</div> @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                    </div>
                </form>

                <div class="text-center pt-4">
                    ¿Ya tienes cuenta? <a class="text-link" href="{{ route('login') }}">Entra aquí</a>.
                </div>
                
                <div class="text-center pt-5">
                    <a href="{{ url('/') }}" class="text-link small">← Volver a ObraControl</a>
                </div>
            </div>
        </div>

        <!-- DERECHA: IMAGEN (Estilo Industrial - Excavadora) -->
        <div class="auth-right">
            <img src="{{ asset('images/login_register.jpg') }}" alt="Maquinaria de Construcción Industrial" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);" onerror="this.src='https://placehold.co/1200x800/333C45/fff?text=Imagen+Industrial'">
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
