<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelSnap · Registro</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<div class="edit-container" style="max-width: 480px;">

  
    <h2 style="margin-bottom: 1.5rem;">Crear cuenta</h2>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <!-- Nombre -->
        <label for="name">Nombre</label>
        <input 
            type="text" 
            id="name" 
            name="name"
            placeholder="Tu nombre"
            style="margin-bottom: 1rem; width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"
        >
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Correo -->
        <label for="email">Correo electrónico</label>
        <input 
            type="email" 
            id="email" 
            name="email"
            placeholder="tucorreo@example.com"
            style="margin-bottom: 1rem; width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"
        >
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Contraseña -->
        <label for="password">Contraseña</label>
        <input 
            type="password" 
            id="password" 
            name="password"
            placeholder="••••••••"
            style="margin-bottom: 1rem; width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"
        >
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Botón registrar -->
        <button type="submit">
            <i class="fas fa-user-plus"></i> Registrar
        </button>
    </form>

    <!-- Enlace iniciar sesión -->
    <div style="text-align:center; margin-top:1.5rem;">
        <a href="{{ route('sesion.create') }}" class="btn-edit" style="padding:0.6rem 1.4rem;">
            <i class="fas fa-door-open"></i> Iniciar sesión
        </a>
    </div>

</div>

</body>
</html>
