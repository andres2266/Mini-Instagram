<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelSnap · Iniciar sesión</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="edit-container" style="max-width: 420px;">



    <h2 style="margin-bottom: 1.5rem;">Iniciar sesión</h2>

    <form action="{{ route('sesion.store') }}" method="POST">
        @csrf

        <!-- Email -->
        <label for="email">Correo electrónico</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            placeholder="tucorreo@example.com"
            required
            style="margin-bottom: 1rem; width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"
        >

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Password -->
        <label for="password">Contraseña</label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder="••••••••"
            required
            style="margin-bottom: 1rem; width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"
        >

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Botón -->
        <button type="submit">
            <i class="fas fa-door-open"></i> Entrar
        </button>
    </form>

    


    <div style="text-align:center; margin-top:1.5rem;">
        <a href="{{ route('register.create') }}" class="btn-edit" style="padding:0.6rem 1.4rem;">
            <i class="fas fa-door-open"></i> Crear cuenta
        </a>
    </div>
</div>

</body>
</html>
