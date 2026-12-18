<!DOCTYPE html>

<html lang="en">

<head>   <meta charset="UTF-8">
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
<div class="text-center">
   <img src="<?= media() ?>/upload/ferialaboralempleafest/banner.png" style="width:100%; max-height: 80vh; " alt="">
</div>

<header id="mainHeader" class="header-custom d-flex align-items-center">
    <div class="logo-container">
        <img class="logo-use" src="<?= media(); ?>/archivos/logos/uselogoWhite.png" alt="Logo" />
    </div>

    <div class="titulo-centrado">
        <a href="<?= base_url(); ?>/ferialaboralgobreg" class="menu__linkxv">FERIA LABORAL EMPLEAFEST</a>
    </div>
</header>


<style>
    .header-custom {
        background-color: #102A40;
        padding: 10px 0;
        width: 100%;
        z-index: 999;
        display: flex;
        align-items: center;
        position: relative;
        transition: background-color 0.3s ease-in-out, padding 0.3s;
    }

    /* clase que se activa al hacer scroll */
    .header-custom.down {
        position: fixed;
        top: 0;
        left: 0;
        padding: 8px 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* logo a la izquierda */
    .logo-container {
        padding-left: 30px;
    }

    .logo-use {
        height: 70px;
    }

    /* texto centrado */
    .titulo-centrado {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }

    /* estilo del enlace */
    .menu__linkxv {
        font-size: 24px;
        font-weight: bold;
        color: white;
        text-decoration: none !important;
        background-color: transparent;
        padding: 10px 20px;
        border-radius: 6px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .menu__linkxv:hover {
        background-color: #2A4E6C;
        color: #ffffff;
    }


    .logo-use {
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease-in-out, visibility 0s ease-in-out;
    }

    /* Cuando se aplica .down al header, mostrar el logo */
    .header-custom.down .logo-use {
        opacity: 1;
        visibility: visible;
    }

</style>

<script>
window.addEventListener("scroll", function () {
    const header = document.getElementById("mainHeader");
    header.classList.toggle("down", window.scrollY > 0);
});
</script>


