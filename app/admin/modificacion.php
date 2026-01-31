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
    <?php session_start(); ?>
    <?php if(isset($_SESSION["sesion_actual"])){
                if ($_SESSION["sesion_actual"] == 'admin'){
                    include '../vistas/menu_admin.html';
                    echo'<section>';
                    include '../vistas/modificarViajes.php';
                    echo'</section>';
                }
          }
          if(!isset($_SESSION["sesion_actual"]) || ($_SESSION["sesion_actual"] == '')){
              echo' <div style="display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                background-color: #d4a857;
                padding: 50px;
                margin-top: 20px;
                margin-bottom: 20px;
                ">';
              echo'<h3 style="font-size: 25px;">Acceso denegado</h3>';
              echo'</div>';
          }
          ?>    
       
    <?php include '../vistas/footer.html';?>
    </body>
</html>
