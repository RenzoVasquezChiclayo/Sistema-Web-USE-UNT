<!-- views/redes_sociales.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redes Sociales</title>
    <style>
        body {
            /* background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQa62LWkt_X82lvPaqy_qtUbH5XskV8tvatRq9OsNZRTgSAfLHlszjxyL3H&s=10'); */


            background-image: url('<?= media(); ?>/img/fondo1.jpg');

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat; 
        }
        @media (min-width: 768px) {
            body {
                background-image: url('<?= media(); ?>/img/fondo1.jpg');
                }
                }
                /* Imagen de fondo para pantallas pequeñas (teléfonos) */
        @media (max-width: 767px) {
            body{
                background-image: url('<?= media(); ?>/img/fondo1.jpg');
                }
                }  

    .camp{ color: white;

    }          
    </style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

<div class="container vh-100 d-flex align-items-center justify-content-center">
  <div class="row w-100 align-items-center">
    <!-- Columna de la imagen -->
    <div class="col-md-4 text-center mb-4 mb-md-0">
      <img src="<?= media(); ?>/img/redes.jpg" class="img-fluid" alt="Imagen" style="max-height: 400px;">
    </div>

    <!-- Columna con bloques en vertical -->
    <div class="col-md-8">
      <div class="d-flex flex-column justify-content-center h-100">
        <div class="mb-3 p-3 border rounded bg-light">
          <h1 class="camp">0%</h1>
          <h5>Bloque 1</h5>
        </div>
        <div class="mb-3 p-3 border rounded bg-light">
          <h1 class="camp">20</h1>
          <h5>Bloque 2</h5>
        </div>
        <div class="mb-3 p-3 border rounded bg-light">
          <h1 class="camp">33</h1>
          <h5>Bloque 3</h5>
        </div>
        <div class="mb-3 p-3 border rounded bg-light">
          <h1 class="camp">50</h1>
          <h5>Bloque 4</h5>
        </div>
        <div class="mb-3 p-3 border rounded bg-light">
          <h1 class="camp">100%</h1>
          <h5>Bloque 5</h5>
        </div>
      </div>
    </div>
  </div>
</div>

</body>

</html>
