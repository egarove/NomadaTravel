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
        
    <main>
        <div style="display: flex; flex-direction: column;">
            <h2 style="font-size: 35px;">Sobre nosotros</h2>
            <div style="padding: 15px; background-color: white;">
            <h2 style="color: #77ceed; font-family: 'Segoe UI';">Bienvenidos a Nómada Travel, tu agencia de viajes dedicada a convertir 
            cada aventura en una experiencia inolvidable. Nos apasiona explorar el 
            mundo y queremos que tú también descubras destinos únicos, llenos de 
            cultura, naturaleza y emociones. Nuestro equipo se encarga de planificar 
            cada detalle de tu viaje, ofreciendo rutas personalizadas, seguridad y 
            comodidad. Ya sea que busques una escapada relajante, una aventura llena 
            de adrenalina o un viaje cultural, en Nómada Travel hacemos que cada momento 
            cuente. Déjate llevar, nosotros nos ocupamos del resto. Tu próxima aventura 
            comienza aquí.
            </h2>
            </div>
        </div>
        
        <img class="ft_descripcion" src="../assets/ft_descripcion.png"> 
        
    </main>
    <section>
        <?php include '../vistas/listarViajesDestacados.php';?>
    </section>    
    <?php include '../vistas/footer.html';?>
    <?php  $conn = null; ?>
    </body>
</html>
