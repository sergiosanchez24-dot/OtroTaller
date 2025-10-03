<?php

$usuario="admin";

$oProducto=["nombre"=>"LG oled", "precio"=>400, "url"=>"https://www.lg.com/content/dam/channel/wcms/es/images/tv/features/oled2023/oledc3/TV-OLED-C3-02-Intro-Visual-Mobile.jpg", "stock"=>10]
?>




<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mi página con Bootstrap</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <!-- Barra de navegación -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Mi Sitio</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenido principal -->
  <div class="container my-5">
    <div class="row">
      <div class="col-md-8">

<?php if ($usuario=="admin"): ?>
<!-- Código si la condición es verdadera -->
    <p>Bienvenido a mi página web. ADMIN</p>
<?php else: ?>
<!-- Código si la condición es falsa -->
    <p>Bienvenido, usuario</p>
<?php endif; ?>
        <h1 class="mb-4">Bienvenido a mi página</h1>
        <p class="lead">Este es un ejemplo de estructura básica usando <strong>HTML</strong> y <strong>Bootstrap 5</strong>.</p>
        <button class="btn btn-primary">Un botón</button>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Caja lateral</h5>
            <p class="card-text">Puedes añadir aquí widgets, información o anuncios.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pie de página -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2025 Mi Sitio Web</p>
  </footer>

  <!-- Bootstrap JS (con Popper incluido) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
