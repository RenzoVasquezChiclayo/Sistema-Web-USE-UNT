<?php headferialaboralxiv($data); ?>

<style>
    /* Gallery Section--------------------------------*/

    #gallery {
        background: #fff;
        padding: 60px 0 0 0;
        overflow: hidden;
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
        padding: 0;
        vertical-align: middle;
        text-align: center;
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

    #galler2 {
        background: #fff;
        padding: 60px 0 0 0;
        overflow: hidden;
    }

    #galler2 .container-fluid {
        padding: 0px;
    }

    #galler2 .galler2-overlay {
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

    #galler2 .galler2-item {
        overflow: hidden;
        position: relative;
        padding: 0;
        vertical-align: middle;
        text-align: center;
    }

    #galler2 .galler2-item img {
        transition: all ease-in-out 0.4s;
        width: 100%;
    }

    #galler2 .galler2-item:hover img {
        transform: scale(1.1);
    }

    #galler2 .galler2-item:hover .galler2-overlay {
        opacity: 1;
        background: rgba(0, 0, 0, 0.7);
    }

    .imgponentes {
        max-width: 100%;
    }
</style>




<section id="gallery">
    <div class="container-fluid text-center" data-aos="fade-up">

        <div class="row g-0 d-flex justify-content-center">

        <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/archivos/ferialaboralxvlll/ponencias/11/egresada_Exito.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/archivos/ferialaboralxvlll/ponencias/11/egresada_Exito.png">
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/grupo_rocio.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/grupo_rocio.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/hortifrut.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/hortifrut.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/aiesec.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/aiesec.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/stracon.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/stracon.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/la_industria.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/la_industria.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/sosa.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/sosa.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/katy.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/katy.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/jp.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/jp.png">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <a href="<?= media(); ?>/upload/ferialaboralxix/gerson.png" data-gall="portfolioGallery" class="gallery-lightbox">
                        <img src="<?= media(); ?>/upload/ferialaboralxix/gerson.png">
                    </a>
                </div>
            </div>           

        </div>
    </div>
</section>





<br><br><br>



<script src="<?= media(); ?>/vendor/glightbox/js/glightbox.min.js"></script>

<script>
    /**
     * Initiate gallery lightbox 
     */
    const galleryLightbox = GLightbox({
        selector: '.gallery-lightbox'
    });
</script>





<?php footerferialaboralxiv($data); ?>