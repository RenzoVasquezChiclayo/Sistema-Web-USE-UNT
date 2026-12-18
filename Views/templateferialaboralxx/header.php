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
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
    }

    :root {

        --colorMenu: #ffffff;
        --colorFondoSubMenu: #000000c2;
        --colorSubMenu: #ffffff;
        --colorBarraEnlace: #ff0000;
        /*sub menu*/
        --colorsubmenubg: #ffffff;
        --colorTextoEnlacesySubEnlaces: #12377b;
        /*HeaderPrincipal*/
        --texroBarra: #ffffff;
        --barra: #12377b;
        --enlaceNavegador: rgb(25, 30, 98);
        --enlaceNavegadorHover: #ffc107;
        /*HeaderSecundario*/

        --primario: #ffc107;
        --secundario: #0097a7;
        --gris: #757575;
        --oscuro: #212121;
        --textoNagadorHover: #b36036;

        --amarillo-mostaza: #e6ad09;
        --azul-claro: #0a2fff;
        --azul-medio: #12377b;
        --azul-oscuro: white;
        --blanco: #ffffff;
    }
    .mostaza {
  color: var(--amarillo-mostaza);
}
.blueclaro {
  color: var(--azul-claro);
}
.bluemedio {
  color: var(--azul-medio);
}
.blueoscuro {
  color: var(--azul-oscuro);
}
.blanco {
  color: var(--blanco);
}

.bgbluemedio{
  background-color:  var(--azul-medio);;  
}

    .nav-barxv {

        padding: 20px;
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
        background-color: var(--azul-oscuro);
        color: #ffffff;
        font-weight: 900;
    }

    /* barra de menu poner color */
    .menuxv {
        display: none;
        padding: 20px;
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
        display: inline-block;
        padding: 20px;
        font-size: 23px;
        text-decoration: none;
        color: black;
    }

    .menu__linkxv:hover {
        /* background-color: #12377b; */
        text-decoration: none;
        color: #0084F3;
    }

    .submenuxv {
        height: 0;
        overflow: hidden;
        transition: all 0.3s;
    }

    .submenuxv .menu__linkxv {
        background: #333;
        padding-left: 50px;
    }

    .naveg {
        display: flex;
        width: 100%;
        flex-direction: column;
    }

    .logoweb {
        display: none;
    }

    @media(min-width:1024px) {
        .nav-barxv {
            display: none;
        }

        .naveg {
            display: flex;
            width: 100%;
            flex-direction: row;
            justify-content: start;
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

        .logoweb {
            display: block;
        }
    }
/* barra de opciones */
    .menu__linkxv.active {
    border-bottom: 4px solid #1B1E3F;
    padding-bottom: 5px;
    color: #1B1E3F;
    }

</style>

<?php
  $actual = explode("/", $_GET['url'])[1] ?? 'ferialaboralxxh';
?>

<body>
    <span id="btnMenuExpoferiaxv" class="nav-barxv text-right">
        <div class="row">
            <div class="col-6 text-left">
                <img class="logo" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/logoUse.png" style="height: 60px;">
            </div>

            <div class="col-6 text-right">
                <h2><i class="fas fa-bars text-dark"> </i></h2>
            </div>

        </div>

    </span>

    <nav class="main-navxv">
        <ul class="menuxv" id="menuxv">
            <img class="logoweb" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/logoUse.png" style="height: 60px;">
            <div class="naveg" style="margin-left: 20px;">
                <li class="menu__itemxv">
                    <a href="<?= base_url(); ?>/ferialaboralxx/ferialaboralxxh" 
                    class="menu__linkxv <?= ($actual == 'ferialaboralxxh') ? 'active' : '' ?>">
                    Feria laboral XX
                    </a>
                </li>
                <li class="menu__itemxv">
                    <a href="<?= base_url(); ?>/ferialaboralxx/nosotros" 
                    class="menu__linkxv <?= ($actual == 'nosotros') ? 'active' : '' ?>">
                    Nosotros
                    </a>
                </li>
                <li class="menu__itemxv">
                    <a href="<?= base_url(); ?>/ferialaboralxx/ponencias" 
                    class="menu__linkxv <?= ($actual == 'ponencias') ? 'active' : '' ?>">
                    Ponentes
                    </a>
                </li>
                <li class="menu__itemxv">
                    <a href="<?= base_url(); ?>/ferialaboralxx/galeria" 
                    class="menu__linkxv <?= ($actual == 'galeria') ? 'active' : '' ?>">
                    Galeria
                    </a>
                </li>
            </div>

        </ul>
    </nav>
    
<script>
    const btnMenuExpoferiaXV = document.querySelector("#btnMenuExpoferiaxv");
    const menu = document.querySelector("#menuxv");


    btnMenuExpoferiaXV.addEventListener("click", function() {
        menu.classList.toggle("mostrarxv");
    });
    const subMenuBtn = document.querySelectorAll(".submenu-btnxv");
    for (let i = 0; i < subMenuBtn.length; i++) {
        subMenuBtn[i].addEventListener("click", function() {
            if (window.innerWidth < 1024) {
                const subMenu = this.nextElementSibling;
                const height = subMenu.scrollHeight;

                if (subMenu.classList.contains("desplegarxv")) {
                    subMenu.classList.remove("desplegarxv");
                    subMenu.removeAttribute("style");
                } else {
                    subMenu.classList.add("desplegarxv");
                    subMenu.style.height = height + "px";
                }

            }
        });
    }
</script>