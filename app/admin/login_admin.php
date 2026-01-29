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
        
        <?php  //solo muestro el menu de admin si es
            session_start();
            if (!isset($_SESSION["sesion_actual"]) || ($_SESSION["sesion_actual"] == '')){
                ?>
                
                <div style="display: flex; justify-content: center; align-items: center;">
       
                    <div style="display: flex;
                    flex-direction: row;
                    justify-content: center;
                    align-items: center;
                    background-color: #77ceed;
                    padding: 50px;
                    margin-top: 20px;
                    margin-bottom: 20px;
                    width: 350px;">

                        <form action="../clases/procesar_admin_login.php" method="POST" 
                               style="display: flex; flex-direction: column; gap: 15px;">

                            <h3>Usuario:</h3>
                            <input type="text" name="user" required>
                            <h3>Contraseña</h3>
                            <input type="password" name="password" required>
                            <br>
                            <input type="submit" value="Iniciar Sesion" style="font-size: 20px; color: black; background-color: #47ff3d">
                        </form>

                    </div>    
                </div>
        
                <?php
            }
            if(isset($_SESSION["sesion_actual"])){
                if ($_SESSION["sesion_actual"] == 'admin'){
                    include '../vistas/menu.html';
                    include '../vistas/menu_admin.html';
                    echo'<div style="display:flex;'
                    . 'flex-direction: column; gap: 20px;'
                    . 'justify-content: center;'
                    . 'align-items: center;'
                    . 'margin: 45px;'
                    . 'padding: 50px;'
                    . 'background-color: #d4a857;">';
                    
                    echo"<h2>Usted ya esta identificado como administrador!</h2>";
                }
            }            
        ?>        
        
    </body>
</html>




