<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelSnap · Mis publicaciones</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<div class="dashboard-container">

    <!-- Tarjeta de usuario -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="user-info">
                <div class="avatar">
                    <i class="fas fa-user" style="font-size: 26px; color:#d7bc92;"></i>
                </div>
                <div class="user-name">
                    <h1>@ {{ Auth::user()->name }}</h1>
                    <div class="badge">
                        <i class="fas fa-id-card"></i> Perfil personal
                    </div>
                </div>
            </div>

            <div class="post-stats">
                <i class="fas fa-images"></i> {{ count($photos) }} publicaciones
            </div>
        </div>
    </div>

    <!-- Título -->
    <div class="feed-title">
        <h3><i class="fas fa-camera"></i> Publicaciones del día</h3>
        <span><i class="fas fa-sun"></i> momentos capturados</span>
    </div>

    <!-- Grid de publicaciones -->
    <div class="posts-grid">
        @foreach ($photos as $photo)
            <div class="post-card">
                <div class="image-wrapper">
                    <img class="post-img" src="{{ asset('storage/' . $photo->imagen) }}" alt="foto">
                </div>

                <div class="post-actions">
                    <div class="action-buttons">
                        @if ($photo->user_id == Auth::user()->id)

                            <!-- Botón eliminar -->
                            <form method="post" action="{{ route('usuarios.borrar', $photo) }}" class="delete-form">
                                @method('delete')
                                @csrf
                                <button type="submit" class="btn-delete" aria-label="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>

                            <!-- Botón editar -->
                            <a href="{{ route('photos.edit', $photo->id) }}" class="btn-edit">
                                <i class="fas fa-pen-fancy"></i> Editar
                            </a>

                        @else
                            <span class="owner-tag"><i class="fas fa-eye"></i> Vista previa</span>
                        @endif
                    </div>

                    <span class="owner-tag" style="background:#f7f1ea;">
                        <i class="far fa-heart"></i> momento
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Contador -->
    <div style="text-align:center; margin-top:1rem; opacity:0.7;">
        <i class="fas fa-camera-retro"></i> {{ count($photos) }} publicación{{ count($photos) !== 1 ? 'es' : '' }}
    </div>

    <!-- Botón crear publicación -->
    <div style="text-align:center; margin-top:2rem;">
        <a href="{{ route('usuarios.create') }}" class="create-post-btn">
            <i class="fas fa-plus-circle"></i> Realizar publicación
        </a>
    </div>

    <!-- Botón salir -->
    <div style="text-align:center; margin-top:1rem;">
        <a href="{{ route('sesion.create') }}" class="btn-edit" style="padding:0.6rem 1.4rem;">
            <i class="fas fa-door-open"></i> Salir
        </a>
    </div>

</div>

</body>
</html>
