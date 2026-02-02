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
                
                <div style="display:flex; justify-content:center; align-items:center; min-height:60vh;">

                    <form action="../clases/procesar_admin_login.php" method="POST"
                          style="background:#f5faff; padding:30px; width:300px;
                                 border-radius:10px;
                                 display:flex; flex-direction:column; gap:10px;
                                 font-family:Arial, sans-serif;">

                        <h3 style="text-align:center; margin-bottom:10px;">Iniciar sesión</h3>

                        <label style="font-size:14px;">Usuario</label>
                        <input type="text" name="user" required
                               style="padding:8px; border-radius:6px; border:1px solid #ccc;">

                        <label style="font-size:14px;">Contraseña</label>
                        <input type="password" name="password" required
                               style="padding:8px; border-radius:6px; border:1px solid #ccc;">

                        <input type="submit" value="Entrar"
                               style="margin-top:10px; padding:10px;
                                      background:#77ceed; border:none;
                                      border-radius:6px; font-size:16px;
                                      cursor:pointer;">
                    </form>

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




