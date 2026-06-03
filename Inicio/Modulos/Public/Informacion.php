<?php

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Vitecream</title>
    <link rel="stylesheet" href="../../../Inicio/assets/Css/Informacion.css">
    <link rel="stylesheet" href="../../../Inicio/assets/Css/header_y_footer_publico.css">

</head>

<body>

   <!-- se agrega el menu general-->
  
 <?php include("../../../Inicio/assets/header_publico.php"); ?>


    <!-------------------------------------------------------------------------------------------------------------------------------->
    <section class=" seccion-1">
        <h1>Que es vitiligo?</h1>

        <p class="descripcion">El vitiligo es una enfermedad cutánea crónica y no contagiosa caracterizada por la
            pérdida de pigmento (melanina), lo que provoca manchas blancas en la piel. Aunque no tiene cura, los
            tratamientos incluyen cremas con corticoides,inhibidores de calcineurina, fototerapia
            (luz ultravioleta) y cirugía para repigmentar la piel</p>

    </section>
    <!--------------------------------------------------------------------------------------------------------------------------->
    <!-- En esta seccion se colocan los videos-->
    <!-------------------------------------------------------------------------------------------------------------------------------->
    
    <h2>Videos</h2>
    <section class="seccion-2">

        
      <br>
        <div class="video ">
          <iframe width="560" height="315" src="https://www.youtube.com/embed/NtayaHd8gQ8?si=CBlBL10-M5wZzZPz" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        <p class="Titulo_videos">video1</p>
        </div>


        <div class="video">
            <p class="Titulo_videos">video2</p>
           <iframe width="560" height="315" src="https://www.youtube.com/embed/mE_LmOEMNgU?si=OSwsvrIsuaNvrdWc" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

        </div>


        <div class="video">

          <iframe width="560" height="315" src="https://www.youtube.com/embed/V1OaWBBWsi4?si=ctvzk7E3f9Pmiu4h" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <p class="Titulo_videos">video3</p>
        </div>
 <br>
    </section>
    <!-------------------------------------------------------------------------------------------------->

    <!-- En esta seccion se pone  la precentacion en pdf-->
    <!--------------------------------------------------------------------------------------------------->
    <section class="seccion-3">

        <h3>Presentacion</h3>
        <embed src="../../../Inicio/assets/Pdf/Vitiligo.pdf" type="application/pdf" class="presentacion" >

    </section>
    <!-------------------------------------------------------------------------------------------------->

  <!-- se agrega el pie general-->
 
 <?php include("../../../Inicio/assets/footer.php"); ?>
    <!-------------------------------------------------------------------------------------------------->
   


</body>

</html>