<!DOCTYPE html>
<html lang="es"> 
<head>
    <title>Obra Control -- Iniciar sesión</title>
    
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
                <h2 class="auth-heading text-center mb-5">Entra al Portal</h2>

                <!-- Mensaje de estado (ej. después de restablecer contraseña) -->
                @if (session('status'))
                    <div class="alert alert-success mb-4">
                        {{ session('status') }}
                    </div>
                @endif
                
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

                <form method="POST" action="{{ route('login') }}" class="mt-4">  
                    @csrf
                    <div class="mb-4">
                        <label class="sr-only" for="email">Correo Electrónico</label>
                        <input id="email" name="email" type="email" class="form-control" placeholder="Email address" value="{{ old('email') }}" required autofocus>
                        @error('email') <div class="text-danger mt-1 small">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="sr-only" for="password">Contraseña</label>
                        <input id="password" name="password" type="password" class="form-control" placeholder="Password" required>
                        @error('password') <div class="text-danger mt-1 small">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Recuérdame</label>
                        </div>
                        <div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-link small">¿Olvidaste tu contraseña?</a>
                            @endif
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
                    </div>
                </form>

                <div class="text-center pt-4">
                    ¿No tienes cuenta? <a class="text-link" href="{{ route('register') }}">Regístrate aquí</a>.
                </div>
                
                <div class="text-center pt-5">
                    <a href="{{ url('/') }}" class="text-link small">← Volver a ObraControl</a>
                </div>
            </div>
        </div>

        <!-- DERECHA: IMAGEN (Estilo Industrial - Excavadora) -->
        <div class="auth-right">
            <!-- Usa asset() para la imagen, con fallback de placeholder si el archivo no existe -->
            <img src="{{ asset('images/login_register.jpg') }}" alt="Maquinaria de Construcción Industrial" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);" onerror="this.src='https://placehold.co/1200x800/333C45/fff?text=Imagen+Industrial'">
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
