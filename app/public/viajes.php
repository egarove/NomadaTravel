<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomada Travel Home</title>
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
        
        <?php include"../vistas/menu_categorias.html"; ?>
    
    <section>
        <?php include '../vistas/listarAllViajes.php';?>
    </section>    
    <?php include '../vistas/footer.html';?>
    <?php  $conn = null; ?>
    </body>
</html>
