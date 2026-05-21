<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>PixelSnap · Nueva Publicación</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="edit-container" style="max-width: 520px;">

    <!-- Botón Volver -->
    <a href="{{ route('usuarios.home') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <div class="form-card">

        <div class="form-header">
            <h1>
                <i class="fas fa-plus-circle"></i>
                Nueva Publicación
            </h1>
            <p class="subtitle">Comparte un momento especial ✨</p>
        </div>

        <form action="{{ route('usuarios.store') }}" method="post" enctype="multipart/form-data" class="upload-form">
            @csrf

            <!-- Área de subida -->
            <div class="file-upload-area">
                <label for="archivo" class="file-upload-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span class="upload-text">Sube tu foto</span>
                    <span class="upload-hint">JPG, PNG o GIF · Máx. 10MB</span>
                </label>

                <input type="file" name="archivo" id="archivo" class="file-input" accept="image/*">

                <!-- Previsualización -->
                <div class="preview-area" id="previewArea" style="display:none;">
                    <img id="imagePreview" class="image-preview" alt="Vista previa">
                </div>
            </div>

            <!-- Botón publicar -->
            <button type="submit" class="btn-publish">
                <i class="fas fa-rocket"></i>
                Publicar ahora
            </button>

            @error('archivo')
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </form>

        <!-- Volver -->
        <div class="back-link">
            <a href="{{ url()->previous() }}">
                <i class="fas fa-arrow-left"></i>
                Volver al feed
            </a>
        </div>

    </div>
</div>

</body>
</html>
