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
                $stmt = $conn->prepare("DELETE FROM viajes WHERE id_viaje = $id");
                $stmt->execute();
                
                echo '<div class="viaje">';
                    echo"<h3>Viaje eliminado correctamente!</h3>";
                    echo'<a href="../admin/modificacion.php" style="color: red;">Volver</a>';
                echo "</div>";
                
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




