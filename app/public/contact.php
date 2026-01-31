<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomada Travel Contact</title>
    <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
    <?php include '../vistas/header.html';?>
    <?php include '../vistas/menu.html';?>
        <?php  //solo muestro el menu de admin si es
            session_start();
            if (!isset($_SESSION["sesion_actual"])){}
            if(isset($_SESSION["sesion_actual"])){
                if ($_SESSION["sesion_actual"] == 'admin'){
                    include '../vistas/menu_admin.html';
                }
            }            
        ?>
    
        <div class="contact_container">
            <h2>
                pagina realizada por: egarvel1010@g.educaand.es
            </h2>               
        </div>
       
    <?php include '../vistas/footer.html';?>
    </body>
</html>
