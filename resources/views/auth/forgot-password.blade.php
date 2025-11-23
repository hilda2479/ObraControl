<x-guest-layout>
    <style>
        :root {
            --oc-rust: #B85C38;
            --oc-rust-dark: #8C452A;
            --oc-gray: #333C45;
            --oc-light-gray: #f4f4f5;
        }

        .auth-card-container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border-top: 4px solid var(--oc-rust);
            max-width: 450px;
            margin: 0 auto;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-logo {
            height: 60px;
            width: auto;
            margin: 0 auto 20px auto;
            display: block;
        }

        .auth-title {
            color: var(--oc-gray);
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 10px;
        }

        .auth-description {
            color: #6b7280;
            font-size: 0.95rem;
            line-height: 1.5;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--oc-gray);
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            color: #1f2937;
            transition: all 0.2s;
            background-color: #f9fafb;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--oc-rust);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(184, 92, 56, 0.15);
        }

        .btn-submit {
            width: 100%;
            background-color: var(--oc-rust);
            color: white;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-submit:hover {
            background-color: var(--oc-rust-dark);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-size: 0.875rem;
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--oc-rust);
        }

        .status-message {
            background-color: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 0.875rem;
            margin-bottom: 20px;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 6px;
        }
    </style>

    <div class="auth-card-container">
        <div class="auth-header">
            <img src="{{ asset('images/LogoObraControl.png') }}" alt="ObraControl" class="brand-logo">
            <h2 class="auth-title">Recuperar Contraseña</h2>
        </div>

        <p class="auth-description">
            ¿Olvidaste tu contraseña? No hay problema. Ingresa tu correo electrónico y te enviaremos un enlace para restablecerla.
        </p>

        @if (session('status'))
            <div class="status-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="ejemplo@empresa.com" />
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                Enviar Enlace
            </button>

            <a href="{{ route('login') }}" class="back-link">
                &larr; Volver al Inicio de Sesión
            </a>
        </form>
    </div>
</x-guest-layout>