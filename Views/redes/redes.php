<!-- views/redes_sociales.php -->

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redes Sociales</title>
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body {
      background-image: url('<?= media(); ?>/img/fondop.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
    }

    .camp {
      color: white;
    }

    .icon-link {
      transition: transform 0.2s ease;
      border-radius: 7px;
      border: 1px solid white;
      padding: 6px 12px;
      background-color: rgba(255, 255, 255, 0.05); /* Fondo blanco muy transparente */
      backdrop-filter: blur(1px); /* Opcional: desenfoque detrás para más estilo */
      min-width: 250px; /* Tamaño mínimo para todos */
      text-align: center;
      justify-content: center; /* Centra el ícono + texto horizontalmente */
    }

    .icon-link:hover {
      transform: scale(1.05);
    }


     @media (orientation: landscape) {
      #log {
        min-width: 200px;
        margin-top: 130px;

      }
      #sig{
        margin-top: 160px;
      }
    } 
  </style>

  <!-- Bootstrap y Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

  <div class="container">
    <div class="row align-items-center justify-content-center">
      
      <!-- Columna de la imagen -->
      <div id="log" class="col-md-5 text-center mb-5 mb-md-0">
        <img src="<?= media(); ?>/img/redes.jpg" class="img-fluid rounded shadow" alt="Imagen" style="max-height: 450px;">
      </div>

      <!-- Columna con redes sociales centradas -->
      <div class="col-md-6 d-flex flex-column align-items-center justify-content-center text-white">
        <h2 id="sig" class="mb-4 fw-bold" style="padding: 0px 20px;">Síguenos en:</h2>
        
        <a href="https://use-dpa.unitru.edu.pe/" class="icon-link d-flex align-items-center text-white text-decoration-none mb-3 fs-1">
          <i class="bi bi-globe me-3"></i> Sitio Web
        </a>
        <a href="https://www.linkedin.com/in/use-unt" class="icon-link d-flex align-items-center text-white text-decoration-none mb-3 fs-1">
          <i class="bi bi-linkedin me-3"></i> LinkedIn
        </a>
        <a href="https://www.facebook.com/use.unt" class="icon-link d-flex align-items-center text-white text-decoration-none mb-3 fs-1">
          <i class="bi bi-facebook me-3"></i> Facebook
        </a>
        <a href="https://www.instagram.com/use.unt/" class="icon-link d-flex align-items-center text-white text-decoration-none mb-3 fs-1">
          <i class="bi bi-instagram me-3"></i> Instagram
        </a>
        <a href="https://www.tiktok.com/@use.unt" class="icon-link d-flex align-items-center text-white text-decoration-none mb-3 fs-1">
          <i class="bi bi-tiktok me-3"></i> TikTok
        </a>
        <a href="https://www.youtube.com/channel/UCXyJxRPtWA72esjZKAQdeOw" class="icon-link d-flex align-items-center text-white text-decoration-none mb-3 fs-1">
          <i class="bi bi-youtube me-3"></i> YouTube
        </a>
        
      </div>

    </div>
  </div>

</body>
</html>
