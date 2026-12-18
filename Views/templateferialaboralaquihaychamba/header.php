<!DOCTYPE html>

<html lang="en">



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

    *:before,

    *::after {

        box-sizing: border-box;

        margin: 0px;

        padding: 0px;

        font-weight: 800;



    }



    body,

    html {

        overflow-x: hidden;

        /* background-image: linear-gradient(90deg, #0170b8, #0170b8);   */

        background-color: #ffffff;

    }



    :root {

        --azul: #003366;

        --celeste: #3b8acf;

        --enlaceNavegador: #ffffff; /* color fondo al inicio */

        --enlaceScroll: #e6ad09;    /* color fondo al hacer scroll */

        --textoNormal: #003366;

        --textoScroll: #ffffff;



    }



    .texto_azul {

        color: var(--azul);

    }



    .nav-barxv {

        padding: 10px;

        display: block;

        color: cornsilk;

        cursor: pointer;

        font-size: 15px;

        width: 100%;



    }



    .menuxv,

    .submenuxv {

        list-style: none;

        padding: 0;

        margin: 0;



    }



    .menu__itemxv {

        /* padding-top: 60px; */

    }



    .menu__itemxv:hover {

        background-color: #2A4E6C;

        padding: 0px 20px;

        border-radius: 3px;



    }



    /* barra de menu poner color */

    .menuxv {

        display: none;

        width: 100%;

        /*ddd*/

        margin-left: -100%;

    }



    .mostrarxv {

        display: block;

        height: 100%;

        transition: all 0.3s;

        margin-left: 0;

        overflow: visible;

    }



    /* color de letras*/

    .menu__linkxv {

        display: block;

        padding: 20px 0px;

        font-size: 28px;

        text-decoration: none;

        color: --blue;

        font-weight: 900;

        color: var(--textoNormal);

    }



    .menu__linkxv:hover {

        text-decoration: none;

        color: #ffffff;

        font-size: 25px;



    }



    .submenuxv {

        height: 0;

        overflow: hidden;

        transition: all 0.3s;

    }



    .submenuxv .menu__linkxv {

        background: var(--celeste);

        padding-left: 60px;

    }



    .naveg {

        display: flex;

        width: 100%;

        flex-direction: column;

        

    }



    /* .logoweb {

        display: none;

    } */



    @media(min-width:1024px) {

        .nav-barxv {

            display: none;

        }



        .naveg {

            display: flex;

            width: 100%;

            flex-direction: row;

            justify-content: end;

        }



        .menuxv {

            margin-left: 0;

            overflow: visible;

            display: flex;

        }



        .container-submenuxv {

            position: relative;

        }



        .submenuxv {

            position: absolute;

            top: 20px;

            width: 200px;

            /*ancho de sub enlace*/

            overflow: visible;

            z-index: 1000;

            opacity: 0;

            visibility: hidden;

        }



        .container-submenuxv:hover .submenuxv {

            opacity: 1;

            visibility: visible;

        }



        .submenuxv {

            position: absolute;

            top: 60;

        }



        /* .logoweb {

            display: block;

        } */

    }





    header {

        z-index: 999;

        background: linear-gradient(to bottom,

                var(--enlaceNavegador),

                var(--enlaceNavegador));

        width: 100%;

        justify-content: space-between;

        align-items: center;

        /* transition: 0.6s; */

        transition: background-color 0.3s ease-in-out;

        background: linear-gradient(to bottom, #F1F1F1, #EAF4FB);

        /* border: 2px solid red; Borde visible  */



    }

     



    header.down{

        background: #102A40;

        position: fixed;

        top: 0;

        left: 0;

        margin: 0px auto;

        padding: 9px 0;

        z-index: 9999;

        

    }



    header .brand {

        color: rgb(82, 8, 201);

        font-size: 10px;

        font-weight: 700;

        text-transform: uppercase;

        letter-spacing: 2px;

    }



    header .menu__itemxvp0 {

        padding-top: 0px;

    }



    .menu .menu__link .enlacesDown {

        color: var(--celeste);

    }



    .titulos {

        color: #ffc107;

    }





    header.down .menu__linkxv {

    color: var(--textoScroll);

    font-size: 25px;

}



</style>





<div class="text-center">

    <img src="<?= media() ?>/archivos/ferialaboralaquihaychamba/home_banner.png" style="width:100%; max-height: 80vh; " alt="">

</div>

<header class="d-flex justify-content-around">



                <div class="logo-container col-4" >

                    <img class="logo-use" src="<?= media(); ?>/archivos/logos/uselogoWhite.png" style="height: 70px;"  alt="Logo">

                </div>



        <nav class="main-navxv col-4" >

            <ul class="menuxv" id="menuxv">

                <div class="naveg">

                    <li class="menu__itemxv"><a href="<?= base_url(); ?>/ferialaboralaquihaychamba" class="menu__linkxv">Feria Laboral: Aquí hay Chamba</a></li>

                </div>

            </ul>

        </nav>

        <div class="col-4"></div>

</header>





<style>

    /*logo use */

.logo-use {

    height: 70px;

    transition: all 0.3s ease-in-out;

    opacity: 0;

    visibility: hidden;

}



header.down .logo-use {

    opacity: 1;

    visibility: visible;

}

    /* */

    .conten {

        max-width: 1250px;

        margin: 0 auto;

    }



    .titulo {

        font-size: 40px;

        font-weight: 900;

    }



    .underline {

        color: var(--azul);

        display: inline-block;

        position: relative;

    }



    .underline:after {

        content: "";

        position: absolute;

        width: 100%;

        transform: scaleX(1);

        height: 5px;

        bottom: 0;

        left: 0;

        background: linear-gradient(90deg, rgba(231, 249, 7, 1) 19%, rgba(15, 196, 233, 1) 32%);

        transform-origin: bottom right;

        transition: transform 0.6s ease-out;

    }



    .underline:hover:after {

        background: linear-gradient(90deg, rgba(231, 249, 7, 1) 57%, rgba(15, 196, 233, 1) 76%);

        transform-origin: bottom left;

    }



    /* .logos_empresa {

        max-width: 200px;

        padding: 20px;

    } */

    header.down {

    position: fixed;

    top: 0;

    left: 0;

    width: 100%;

    background-color: #102A40; /* tu color preferido */

    padding: 10px 0;

    z-index: 9999;

    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);

}

</style>