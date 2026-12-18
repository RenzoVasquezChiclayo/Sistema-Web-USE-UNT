

<?php obj($data); ?>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" integrity="sha512-L7MWcK7FNPcwNqnLdZq86lTHYLdQqZaz5YcAgE+5cnGmlw8JT03QB2+oxL100UeB6RlzZLUxCGSS4/++mNZdxw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="theme-color" content="#009688">
    <link rel="shortcut icon" href="<?= media(); ?>/images/use.ico">
    <title><?= $data['page_tag'] ?></title>
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/main.css">
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/style.css">
    <!-- <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/summernote.min.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> -->
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/vendor/glightbox/css/glightbox.min.css">
</head>
<style>
/*estilo de imagen end */
 .fade-down {
    opacity: 0;
    transform: translateY(-50px);
} 

</style>
    <div class="row m-auto">
            <img class="img-fluid" style="width: 100%; display: block;" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/fondo_fxx.gif"  />
    </div>
    <div class="col-12 text-center" style="margin: 6px 0px;" >
        <div class="row d-flex justify-content-around logos" >
            <div class="col-2 col-md-3 logos_empresa"> <img class="img-fluid" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/logoVa.png"></div>

            <div class="col-2 col-md-3 logos_empresa"> <img class="img-fluid" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/logoDpa.png"></div>
            
            <div class="col-2 col-md-3 logos_empresa" style="margin-right: -110px;"> <img class="img-fluid" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/logoUse.png"></div>
            <a scrollto href="<?= base_url(); ?>/ferialaboralxx/ferialaboralxxh" class="col-2 col-md-3  imagif">
            
            <div> <img class="img-fluid" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/ingresa.gif"></div>
            </a>
        </div>
    </div>
<script src="<?= media(); ?>/vendor/glightbox/js/glightbox.min.js"></script>

<style>
.imagif {
  /* display: flex; */
  justify-content: center;  /* Centra horizontalmente */
  align-items: center;      /* Centra verticalmente */           
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
  gap: 10px;
  align-items: center;
  max-width: 1000px;
  height: 90px auto; 
  margin: 0 auto;
  /* border: 4px solid red; */
}
.logos_empresa{
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
  gap: 10px;
  align-items: center;
  max-width: 1000px;
  margin: 0 auto;
  height: 90px auto; 
  /* border: 4px solid  red; */
}
</style>

<?php footerferialaboralxx($data); ?>