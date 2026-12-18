<?php head($data); ?>

<?php obj($data);

$obj = new HomeModel();
$obj2 = new HomeModel();

$perfiles = $obj->listaRepositorio();
$primero = $obj2->selectprimerRepositorio();

$n = 1;

?>


<style>
    .libro {
        display: none;
    }

    @media(min-width:994px) {
        .pdfview {
            /* Centrado */
            margin: auto;
            display: block;
            /* Tamaño */
            min-width: 100%;
            height: 58rem;
            /* Mejorar aspecto */
            border-radius: 10px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        .libro {
            display: block;
        }
    }


    @media(min-width:1024px) {

        .pdfview {
            /* Centrado */
            margin: auto;
            display: block;
            /* Tamaño */
            width: 100%;
            height: 50rem;
            /* Mejorar aspecto */
            border-radius: 10px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        .libro {
            display: block;
        }
    }

    .bg-azul-uso {
    background-color: #191E62 !important;
    color: white;   
    }
    .list_informacion {
    max-height: 650px; 
    overflow-y: auto;
    }

    /* Scroll personalizado (Chrome, Edge, etc.) */
    .list_informacion::-webkit-scrollbar {
    width: 12px;
    }

    .list_informacion::-webkit-scrollbar-thumb {
    background-color: #191E62; /* azul oscuro */
    border-radius: 5px;
    width: 8px;
    }

    .list_informacion::-webkit-scrollbar-track {
    background-color: #FFD700; /* amarillo */
    border-radius: 5px;
    }

</style>

<br>



<div class="row text-center" style="max-width: 1600px; margin:auto">

 
    <div class="col-12  col-lg-4">
        <br><br>
        <div class="col-md-10  m-auto">
            <h3 class="blueoscuro">Repositorio</h3>
        </div>

        <div class="row">
            <!-- <div class="col-md-10  m-auto itemY list_informacion">
                <?php foreach ($perfiles as $key => $fila) { ?>
                    <a class="col-md-12 ml-2  mb-1 btn btn-outline-warning p-2 m-2  d-flex justify-content-center" onclick="verArchivo('<?php echo $fila['filename'] ?>');">
                        <div class="col-11 col-md-9">
                            <h5 class=""><?php echo $fila['nombre'] ?></h5>                      
                        </div>                 
                    </a>
                <?php } ?>
                
            </div> -->
            <div class="col-md-10 m-auto itemY list_informacion">
                <?php
                $grupos = [
                '2025' => $data['repos2025'] ?? [],
                '2024' => $data['repos2024'] ?? [],
                '2023' => $data['repos2023'] ?? [],
                '2022' => $data['repos2022'] ?? [],
                '2021' => $data['repos2021'] ?? [],
                ];
                ?>

                <div id="accordionRepo">
                <?php foreach ($grupos as $anio => $repos) { ?>
                    <?php if (!empty($repos)) { ?>
                    <div class="card mb-3">
                        <div class="card-header  bg-azul-uso" id="heading<?= $anio ?>">
                        <h5 class="mb-0">
                            <button class="btn btn-link text-white" data-toggle="collapse" data-target="#collapse<?= $anio ?>" aria-expanded="true" aria-controls="collapse<?= $anio ?>">
                            📁 Documentos <?= $anio ?>
                            </button>
                        </h5>
                        </div>

                        <div id="collapse<?= $anio ?>" class="collapse <?= $anio == date('Y') ? 'show' : '' ?>" aria-labelledby="heading<?= $anio ?>" data-parent="#accordionRepo">
                        <div class="card-body">
                            <?php foreach ($repos as $fila) { ?>
                            <a class="btn btn-outline-warning btn-block mb-2 text-left" onclick="verArchivo('<?= $fila['filename'] ?>');">
                                <?= $fila['nombre'] ?>
                            </a>
                            <?php } ?>
                        </div>
                        </div>
                    </div>
                    <?php } ?>
                <?php } ?>
                </div>

            </div>



        </div>

        <br>


    </div>

    <div class="col-8 libro" id="elid">
        <br>
        <?php foreach ($primero as $key => $fila) { ?>
            <object class="pdfview" type="application/pdf" id="video_id" data="<?= media(); ?>/upload/repositorio/<?php echo $fila['filename'] ?>"></object>
        <?php } ?>
    </div>

</div>




<?php footer($data); ?>

<script>
    function verArchivo(a) {
        var b = a;
        let newUrl = `<?= media(); ?>/upload/repositorio/${b}`;
        let newUrl2 = `https://docs.google.com/viewer?url=https://use-dpa.unitru.edu.pe/INTRANET/archivos/base/${b}`;
        $("#video_id").attr("data", newUrl);
    }
</script>