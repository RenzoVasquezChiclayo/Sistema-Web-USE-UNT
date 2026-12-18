<?php headexpoferiaxvlll($data); ?>

<?php obj($data);


?>


<style>
    .contenedorxv2 {
        margin: 0 auto;
        text-align: center;
        max-width: 1900px;
        padding: 0 15px;
    }
</style>



<style>
    /* Gallery Section--------------------------------*/

    #gallery {
        background: #fff;
        padding: 20px 0 0 0;
        overflow: hidden;
        background-color: #E9EEF6;
    }

    #gallery .container-fluid {
        padding: 0px;
    }

    #gallery .gallery-overlay {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 1;
        transition: all ease-in-out 0.4s;
    }

    #gallery .gallery-item {
        overflow: hidden;
        position: relative;
        padding: 10px; /* Añadido */
        margin-bottom: 20px; /* Separación vertical */
        background-color: white; /* Opcional: para darle una tarjeta blanca si quieres ese efecto */
        border-radius: 8px; /* Suaviza bordes */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05); /* Sombra suave */
    }

    #gallery .gallery-item img {
        transition: all ease-in-out 0.4s;
        width: 100%;
    }

    #gallery .gallery-item:hover img {
        transform: scale(1.1);
    }

    #gallery .gallery-item:hover .gallery-overlay {
        opacity: 1;
        background: rgba(0, 0, 0, 0.7);
    }
</style>

<div class="contenedorxv2">

    <section id="gallery">
        <div class="container-fluid text-center" data-aos="fade-up">
            <div class="row g-0 d-flex justify-content-center">
                <?php for ($i = 0; $i < count($data['lista_galeria']); $i++) { ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <a href="<?= media(); ?>/upload/exporiaxvll/<?php echo $data['lista_galeria'][$i]['archivo'] ?>" data-gall="portfolioGallery" class="gallery-lightbox">
                                <img src="<?= media(); ?>/upload/exporiaxvll/<?php echo $data['lista_galeria'][$i]['archivo'] ?>">
                            </a>
                            <br>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

</div>



<script src="<?= media(); ?>/vendor/glightbox/js/glightbox.min.js"></script>

<script>
    /**
     * Initiate gallery lightbox 
     */
    const galleryLightbox = GLightbox({
        selector: '.gallery-lightbox'
    });
</script>
<!-- Swiper JS  -->


<!-- 




    <div class="lens-gallery">
        <div class="main-image-container">
            <img id="mainImage" src="<?= media(); ?>/upload/exporiaxvll/<?= $data['lista_galeria'][0]['archivo'] ?>" alt="Imagen principal">
            <div class="nav-arrow left" onclick="changeImage(-1)">&#10094;</div>
            <div class="nav-arrow right" onclick="changeImage(1)">&#10095;</div>
            <div class="image-fade-overlay" id="fadeOverlay"></div>
        </div>
            <div class="thumbnails-container">
                <div class="thumb-header">
                    <h4><strong>Feria laboral Aquí hay chambita</strong></h4>
                    <p>Selecciona una imagen para visualizarla en grande.</p>
                </div>
            <div class="thumb-grid">
                <?php for ($i = 0; $i < count($data['lista_galeria']); $i++) { ?>
                <img class="thumbnail" src="<?= media(); ?>/upload/exporiaxvll/<?= $data['lista_galeria'][$i]['archivo'] ?>" 
                    onclick="showImage(<?= $i ?>)" data-index="<?= $i ?>">
                <?php } ?>
            </div>
            </div>
    </div>


<style>
.lens-gallery {
  display: flex;
  max-width: 100%;
  height: 90vh;
  overflow: hidden;
  padding-bottom: 15px;
}

.main-image-container {
  position: relative;
  width: 70%;
  /* background: black; */
  border-radius: 10px; 
  /* height: 100vh; */
  overflow: hidden;
  background-color: black;
}

.main-image-container img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  background-color: #000; 
  border-radius: 10px;

  transition: opacity 0.5s ease;
  z-index: 1;
  position: relative;
}

.nav-arrow {
  position: absolute;
  top: 50%;
  font-size: 3rem;
  color: white;
  cursor: pointer;
  user-select: none;
  z-index: 2;
}

.nav-arrow.left { left: 10px; transform: translateY(-50%); }
.nav-arrow.right { right: 10px; transform: translateY(-50%); }

.thumbnails-container {
  width: 30%;
  max-height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: #E9EEF6;
  padding: 20px;
  overflow-y: auto;
  box-sizing: border-box;
}

/* Texto superior */
.thumb-header {
  margin-bottom: 15px;
  /* min-width: 50px;*/
  margin-bottom: 70px; 
}

.thumb-header h4 {
  margin: 0;
  font-size: 2.0 rem;
  font-weight: bold;
  /* color: white; */
  color: black;

}

.thumb-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr); /* 2 columnas */
  gap: 10px;
}




.thumb-header p {
  margin: 5px 0 0 0;
  font-size: 0.95rem;
  color: #555;
  /* color: white; */
}



.thumbnail-wrapper {
  width: 100%;
  aspect-ratio: 1 / 1; /* Mantiene cuadrado */
  overflow: hidden;
}

.thumbnail {
  width: 100%;
  height: auto;
  border-radius: 6px;
  cursor: pointer;
  object-fit: contain; /* Mostrar imagen completa sin recortar */
  transition: transform 0.2s ease;
}

.thumbnail:hover {
  transform: scale(1.03);
  z-index: 1;
}


/* Capa oscura que hace el efecto de fade */
.image-fade-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: black;
  opacity: 0;
  z-index: 2;
  transition: opacity 0.5s ease;
  pointer-events: none;
}


.main-image-container img.animate-move {
  animation: moveIn 0.4s ease;
}

@keyframes moveIn {
  from {
    transform: translateX(20px);
    opacity: 0.7;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}
/*mobile
@media (max-width: 768px) {
  .lens-gallery {
    flex-direction: column;
  }

  .main-image-container,
  .thumbnails-container {
    width: 100%;
    height: auto;
  }

  .thumbnail {
    width: 100px;
    height: auto;
  }
}*/
</style>


<script>
  const images = <?= json_encode(array_column($data['lista_galeria'], 'archivo')) ?>;
  let currentIndex = 0;

  function showImage(index, force = false) {
    if (index < 0 || index >= images.length || index === currentIndex) return;

    const mainImage = document.getElementById('mainImage');
    const fadeOverlay = document.getElementById('fadeOverlay');

    // 1. Activar desvanecimiento oscuro
    fadeOverlay.style.opacity = 1;

    // 2. Luego de medio segundo, cambiar la imagen y desvanecer nuevamente
    setTimeout(() => {
      mainImage.src = "<?= media(); ?>/upload/exporiaxvll/" + images[index];
      currentIndex = index;

      // 3. Desvanecer nuevamente la capa negra
      fadeOverlay.style.opacity = 0;
    }, 500);
  }

  function changeImage(step) {
    const mainImage = document.getElementById('mainImage');
    
    mainImage.classList.add('animate-move');
    setTimeout(() => {
        mainImage.classList.remove('animate-move');
    }, 400);


    nextIndex = (currentIndex + step + images.length) % images.length;
    showImage(nextIndex, true);
  }
</script>
 -->



<?php footerexpoferiaxvll($data); ?>