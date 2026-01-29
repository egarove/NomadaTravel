<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomada Modify</title>
    <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
       
    <div style="display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-color: #d4a857;
    padding: 50px;
    margin-top: 20px;
    margin-bottom: 20px;
    ">
        <a href="../public/index.php" style="color: black; background-color: white; margin: 30px; padding: 5px;">Volver</a>
        
        <?php  //solo muestro el formulario si es admin
            session_start();
            if(isset($_SESSION["sesion_actual"])){
                if ($_SESSION["sesion_actual"] == 'admin'){
                    ?>
                    <div style="background-color: white; display: flex; justify-content: center; align-items: center;">
        
                    <form action="../clases/procesar_añadir.php" method="POST" enctype="multipart/form-data">
                                 <div class="viaje">
                                     <h3>Imagen</h3><input type="file" name="imagen" style="font-size: 12px;"/>
                                     <h3>Titulo</h3><input type="text" name="titulo" required>
                                     <h3>Descripcion</h3><textarea name="descripcion" rows="20" cols="30"></textarea>
                                     <h3>Inicio</h3><h3>aaaa-mm-dd</h3><input type="text" name="inicio" required>
                                     <h3>Final</h3><h3>aaaa-mm-dd</h3><input type="text" name="final" required>
                                     <h3>Precio</h3><input type="text" name="precio" required>
                                           <h3>Destacado</h3><select name="destacado">
                                              <option value="1" selected>Destacado</option>
                                             <option value="0">No Destacado</option>
                                           </select>
                                           <h3>Categoria</h3><select name="categoria">
                                              <option value="Montaña">Montaña</option>
                                             <option value="Urbano" selected>Urbano</option>
                                             <option value="Playa">Playa</option>
                                           </select>      

                                     <h3>Plazas</h3><input type="text" name="plazas">
                                     <br>
                                     <input type="submit" value="Añadir" style="font-size: 20px; color: black; background-color: #47ff3d">
                                 </div> 
                       </div>
                    <?php
                }
                }       
                if (!isset($_SESSION["sesion_actual"]) || ($_SESSION["sesion_actual"] == '')){
                    echo'<h3>Acceso denegado</h3>';
                }
            ?>
        
        
    </div>
    </body>
</html>






<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

