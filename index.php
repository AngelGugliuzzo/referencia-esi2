<?php require "partials/header.php" ?>

<div class="container mt-5"> 
    <div class="col-5 mx-auto">
        <h1 class="text-center fs-4"> BIENVENIDOS A LA CLASE DE ESI: LOS RETROGAMERS </h1>         
    </div>   
</div>


<div class="container mt-5"> <!--contenedor margin top a 5 columnas-->
    <div class="col-5 mx-auto">
         <div class="text-center">
        
        <form action="colores-def.php" method="POST">
    <label for="valor">Elegir palabras</label>
    <select name="valor" id="valor">
        <option value="respeto">Respeto</option>
        <option value="prevencion">Prevencion</option>
        <option value="Perspectiva-genero">Perspectiva de Genero</option>
       <!-- <option value="rojo">Rojo</option>-->
    </select>
    <input type="submit" value="Ver" class="btn btn-warning">
    
       
        <div>
    </div>
    
</div>


<div class="container mt-5"> <!--contenedor margin top a 5 columnas-->
    <div class="col-5 mx-auto">
         <div class="text-center">

              <a href="creditos.php" class="btn btn-warning">Creditos </a>
              <a target="_blank" href="https://github.com/AngelGugliuzzo/referencia-es" class="btn btn-warning">GITHUB </a>

              
        <div>
    </div>
    
</div>
 

<!--<form action="colores-def.php" method="POST">
    <label for="valor">Elegir palabras</label>
    <select name="valor" id="valor">
        <option value="respeto">Respeto</option>
        <option value="prevencion">Prevencion</option>
        <option value="azul">Azul</option>
        <option value="rojo">Rojo</option>
    </select>
    <input type="submit" value="Ver" class="btn btn-warning">
    <a href="creditos.php" class="btn btn-warning">Creditos </a>-->
    <!--button type="button" class="btn btn-warning">Warning</button>-->
    <!--<button type="button" class="btn">Base class</button>-->


</form>



<?php require "partials/footer.php" ?>