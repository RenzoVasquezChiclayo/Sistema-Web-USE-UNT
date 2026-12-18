<?php headferialaboralgobreg($data); ?>
<?php obj($data); ?>

<style>
    #gallery {
    background: #eaf4fb;
    padding: 17px 0 0 0;
    overflow: hidden;
}

#gallery .container-fluid {
    padding: 0px;
}

.gallery-item {
    overflow: hidden;
    position: relative;
    padding: 0;
    text-align: center;
}

.gallery-item img {
    width: 100%;
    height: auto;
    transition: transform 0.3s ease-in-out;
    border-radius: 8px;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

#gallery .custom-padding {
    padding-left: 60px;
    padding-right: 60px;
}


/*estilo de imagen end */
.fade-down {
    opacity: 0;
    transform: translateY(-50px);
}

.fade-down.visible {
    animation: fadeDown 1.5s ease-in-out forwards;
}

    @keyframes fadeDown {
        0% {
            opacity: 0;
            transform: translateY(-50px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
}

</style>
<section id="gallery">
    <div class="container-fluid custom-padding text-center" data-aos="fade-up">
        <div class="row g-0 d-flex justify-content-center">

            <!-- Título Día 1 -->
            <h2 class="my-4 w-100 text-uppercase fw-bold">Día 1</h2>

            <?php
            $total = count($data['lista']);
            $division = 20; // 

            foreach ($data['lista'] as $index => $item):
                // Mostrar título Día 2 cuando se llega al punto de división
                if ($index == $division) {
                    echo '<h2 class="my-4 w-100 text-uppercase fw-bold">Día 2</h2>';
                }
            ?>

                <div class="col-lg-4 col-md-6 mb-4 px-2">
                    <div class="gallery-item">
                        <a href="<?= media(); ?>/upload/ferialaboralgobreg/<?= $item['archivo'] ?>" data-gall="portfolioGallery" class="gallery-lightbox">
                            <img src="<?= media(); ?>/upload/ferialaboralgobreg/<?= $item['archivo'] ?>" alt="Imagen">
                        </a>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>



<div class="text-center" style="background: #EAF4FB; ">
    <img src="<?= media() ?>/upload/ferialaboralgobreg/barragore.png" class="fade-down"  style="width:100%; max-height: 320px;" alt="">
</div>

<script src="<?= media(); ?>/vendor/glightbox/js/glightbox.min.js"></script>



<script>
    const galleryLightbox = GLightbox({
        selector: '.gallery-lightbox'
    });

    /*animacion mostrar end */
    document.addEventListener("DOMContentLoaded", function () {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.9 // el 30% del elemento debe estar visible
        });

        const target = document.querySelector('.fade-down');
        if (target) {
            observer.observe(target);
        }
    });

</script>

<?php footerferialaboralgobreg($data); ?>
