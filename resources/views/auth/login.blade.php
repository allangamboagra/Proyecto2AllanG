<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión · Administrador de inventario</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>
<body>
<main class="login">
  <div class="card p-4 w-100" style="max-width: 380px;">
    <h1 class="h4 mb-1">Iniciar sesión</h1>
    <p class="text-muted small mb-4">Inventario y préstamos del laboratorio</p>

    @if ($errors->any())
      <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="email">Correo</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="recordarme" name="recordarme" value="1">
        <label class="form-check-label" for="recordarme">Recordarme</label>
      </div>
      <button type="submit" class="btn btn-verde btn-block">Entrar</button>
    </form>
  </div>
</main>
</body>
</html>
