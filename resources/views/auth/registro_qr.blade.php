<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro por QR</title>
</head>
<body>
    <h1>Registro por Código QR</h1>

    <p>Código: {{ $codigoQr->codigo }}</p>

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('registro.qr.store', $token) }}">
        @csrf

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required>
        <br><br>

        <label>Apellido paterno:</label>
        <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required>
        <br><br>

        <label>Apellido materno:</label>
        <input type="text" name="apellido_materno" value="{{ old('apellido_materno') }}">
        <br><br>

        <label>Correo:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="{{ old('telefono') }}">
        <br><br>

        <label>CI:</label>
        <input type="text" name="ci" value="{{ old('ci') }}">
        <br><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <br><br>

        <label>Confirmar contraseña:</label>
        <input type="password" name="password_confirmation" required>
        <br><br>

        <button type="submit">Registrarme</button>
    </form>
</body>
</html>