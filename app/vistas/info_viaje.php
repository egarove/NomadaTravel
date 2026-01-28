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
    
    <?php include '../vistas/header.html';?>
    <?php include '../vistas/menu.html';?>
       
    <div style="display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    background-color: #d4a857;
    padding: 50px;
    margin-top: 20px;
    margin-bottom: 20px;
    margin-left: 80px;
    margin-right: 80px">
        
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "nomada_travel";

            $id = trim($_GET['id'] ?? '');    
            
        if ($id == ''){
            echo"<p>ID no existe</p>";
        }
        else{            
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $stmt = $conn->prepare("SELECT * FROM viajes WHERE id_viaje = $id");
                $stmt->execute();

                // set the resulting array to associative
                $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
                while ($row = $stmt->fetch()) {
                    echo'<div style="background-color: #77ceed; display: flex; flex-direction: column">';
                        echo'<h3 style="font-size: 25px;">'.$row['titulo'].'</h3>';
                        echo'<div style="background-color: white; display: flex; flex-direction: row;">';
                            echo'<div style="display: flex; flex-direction: column;">';
                                echo'<p style="margin: 25px; font-size: 25px;">'.$row['descripcion'].'</p>';
                                //fila con datos: categoria y fechas
                                echo'<div style="margin: 20px; display: flex; flex-direction: row; gap: 50px;">';
                                    echo'<p style="margin: 5px; background-color: #77ceed; border-radius: 10px; padding: 20px; font-size: 25px;">'.$row['tipo'].'</p>';
                                    echo'<div><p style="font-size: 25px;">Inicio: '.$row['fecha_inicio'].'</p></div>';
                                    echo'<div><p style="font-size: 25px;">Fin: '.$row['fecha_fin'].'</p></div>';
                                echo'</div>';       
                                //fila con plazas y precio
                                echo'<div style="margin: 20px; display: flex; flex-direction: row; gap: 250px; height: 100px;">';
                                    echo'<p style="margin: 5px; margin-bottom: 0px; background-color: #77ceed; border-radius: 10px; font-size: 35px; padding: 20px;">'.$row['plazas'].'plazas</p>';
                                    echo'<p style="margin: 5px; margin-bottom: 0px; background-color: red; border-radius: 10px; font-size: 35px; color: white; padding: 20px;">'.$row['precio'].'€</p>';
                                echo'</div>';
                            echo'</div>';
                            echo'<img src="'.$row['imagen'].'" style="with: 500px; height: 500px">';
                        echo'</div>';
                    echo'</div>';
                    //
                }
            } catch(PDOException $e) {
                echo "Error: " . $e->getMessage();
                }            
        }            
        $conn = null;
        ?>
    </div>    
        
    <?php include '../vistas/footer.html';?>
    <?php  $conn = null; ?>
    </body>
</html>




