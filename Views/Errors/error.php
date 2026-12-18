<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Error 404</title>

</head>
<body class="err">
<!-- M0,280 C360,50 1080,300 1440,20; -->
 <!-- M0,280 C360,50 1300,300 1440,20; -->
  <img src="<?= media(); ?>/images/404.jpg" alt="Error 404" class="error404">

  <!-- <h1>404</h1> -->
  <p> <strong>La página que buscas no fue encontrada.</strong></p>

  <div class="line-container">
    <svg viewBox="0 0 1440 300" preserveAspectRatio="none">
      <path fill="none" stroke="#E3D822" stroke-width="5">
        <animate attributeName="d" dur="4s" repeatCount="indefinite"
          values="
                  M0,320 C360,100 1080,400 1440,-40;
                  M0,280 C360,100 1080,320 1440,0;
                  M0,0 C360,320 1080,70 1440,330;
                  M0,20 C360,310 1080,20 1440,360;
                  M0,320 C360,100 1080,400 1440,-40;
                "
        />
      </path>
    </svg>
  </div>
  <a href="<?=base_url()?>" class="cursor-circle" title="Ir al inicio"></a>
<style>

  .cursor-circle {
  width: 90px;
  height: 90px;
  background-image: url('<?= media(); ?>/images/use.ico'); 
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  border: 4px solid #E3D822;
  border-radius: 50%;
  position: fixed;
  top: 0;
  left: 0;
  
  z-index: 9999;
  transform: translate(-50%, -50%);
  transition: transform 0.1s ease-out;
   cursor: pointer; 
}
    .err{
      margin: 0;
      background-color: #007aff;
      color: white;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
      position: relative;
    }

    h1 {
      font-size: 10rem;
      margin: 0;
      z-index: 2;
      color: #ffffff;

    }

    p {
      margin-top: 20px;
      font-size: 2rem;
      color: #D7ECF6;
      z-index: 2;
    }

    .line-container {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      z-index: 1;
      pointer-events: none;
    }

    svg {
      width: 100%;
      height: 100%;
    }
    .error404 {
    max-width: 500px; 
    height: auto;
    margin-top: -15px; 
    z-index: 2;
    }
    @media (max-width: 500px) {
  .error404 {
    max-width: 200px;
  }
}
  </style>
  <script>
  const circle = document.querySelector('.cursor-circle');

  document.addEventListener('mousemove', e => {
    circle.style.left = `${e.clientX}px`;
    circle.style.top = `${e.clientY}px`;
  });
</script>
</body>
</html>
