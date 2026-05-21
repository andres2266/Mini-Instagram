<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar imagen</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="edit-container">

        <!-- Botón Volver -->
        <a href="{{ route('usuarios.home') }}" class="btn-back">
            ⬅️ Volver
        </a>

        <h2>Editar imagen</h2>

        <form action="{{ route('photos.update', $photo->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <p>Imagen actual:</p>
            <img src="{{ asset('storage/' . $photo->imagen) }}" width="200">

            <label for="archivo">Nueva imagen</label>
            <input type="file" name="archivo" id="archivo">

            @error('archivo')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Actualizar</button>
        </form>
    </div>

</body>
</html>
