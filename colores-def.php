<?php



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //Capturar cada uno de los colores :  amarillo, verde, azul o rojo
    $valor = $_POST['valor'];

    // echo "<pre>";
    //var_dump($valor);
    //echo "<pre>";


    $mensajes = [
        "prevencion" => [
            "mensaje" => "La prevención de enfermedades de transmisión sexual (ETS) y embarazos no planificados implica el uso de métodos anticonceptivos, como preservativos. También incluye la educación sobre salud sexual, el acceso a servicios médicos y la toma de decisiones informadas. Promueve prácticas sexuales seguras y responsables. Es fundamental para proteger la salud y el bienestar de las personas.",
            "clase" => "warning",
            "img" => "esii.jpg",
           "nombre"=>"Paula Quipildor"
            
        ],
        "respeto" => [
            "mensaje" => "respeto a una vida mas sana, feliz, sin conflictos, ni ataduras, ni censuras",
            "clase" => "warning",
            "img" => "respeto.jpg",
            "nombre"=>"Angel Gugliuzzo"
        ],
        "Perspectiva-genero" => [
            "mensaje" => "Es la herramienta que nos permite entender que los roles, comportamientos y expectativas asociados a lo masculino y femenino son construcciones sociales y culturales, no algo natural o fijo.  ",
            "clase" => "warning", //clase de bootsrap
            "img" => "perspectiva.png",
            "nombre"=>"Carolina Rios"
        ]
        
    ];


    if (array_key_exists($valor, $mensajes)) {      //en la entrada de la funcion, el array debe tener distinto nombre que la variable , en esta funcio n
        $mensaje = $mensajes[$valor]['mensaje']; //estos son cada uno de los registros  de la pildora ['mensaje']
        $clase = $mensajes[$valor]['clase'];  //['clase']
        $imagen = $mensajes[$valor]['img'];
        $nombre = $mensajes[$valor]['nombre'];
    }
}

?>

<?php require "partials/header.php" ?>

<div class="container mt-5"> <!--contenedor margin top a 5 columnas-->
    <div class="col-5 mx-auto">
        <h1 class="mb-4 fs-3"> Palabra: <?= $valor ?> </h1>
        <h2 class="mb-4 fs-3"> Nombre: <?= $nombre?> </h2>

        <div class="alert alert-<?= $clase ?>" role="alert"> <!--en bootstrap, le pongo alerts en la lupita, en la busqueda, y las copio-->
            <?= $mensaje ?>
          
        </div>

<
          <img width="400" src="img/<?= $imagen ?>" alt="imagen">
          <br>
          <a href="index.php" class="mt-3 btn btn-<?= $clase ?>">volver</a>

    </div>
    
</div>


<?php require "partials/footer.php" ?>

