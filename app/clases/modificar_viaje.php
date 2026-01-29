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
    flex-direction: column;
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
                  echo '<form action="../clases/procesar_modificacion.php" method="POST">';  
                  echo '<div class="viaje">'; 
                      echo '<img src="'. $row['imagen'] .'" class="foto_viaje">';
                      echo '<h3>ID</h3><input type="text" name="id" value="'.$id.'" required>';
                      echo '<h3>Titulo</h3><input type="text" name="titulo" value="'.$row['titulo'].'" required>';
                      echo '<h3>Descripcion</h3><textarea name="descripcion" rows="20" cols="30">'.$row['descripcion'].'"</textarea>';
                      echo '<h3>Inicio</h3><input type="text" name="inicio" value="'.$row['fecha_inicio'].'" required>';
                      echo '<h3>Final</h3><input type="text" name="final" value="'.$row['fecha_fin'].'" required>';
                      echo '<h3>Precio</h3><input type="text" name="precio" value="'.$row['precio'].'">';
                      if($row['destacado']==1){
                            echo'<h3>Destacado</h3><select name="destacado">';
                               echo'<option value="1" selected>Destacado</option>';
                              echo'<option value="0">No Destacado</option>';
                            echo'</select>';
                      }
                      if($row['destacado'] ==0){
                            echo'<h3>Destacado</h3><select name="destacado">';
                               echo'<option value="1">Destacado</option>';
                              echo'<option value="0" selected>No Destacado</option>';
                            echo'</select>';
                      }
                      if($row['tipo'] == 'Urbano'){
                            echo'<h3>Categoria</h3><select name="categoria">';
                               echo'<option value="Montaña">Montaña</option>';
                              echo'<option value="Urbano" selected>Urbano</option>';
                              echo'<option value="Playa">Playa</option>';
                            echo'</select>';
                      }
                      if($row['tipo'] == 'Playa'){
                            echo'<h3>Categoria</h3><select name="categoria">'; 
                               echo'<option value="Montaña">Montaña</option>';
                              echo'<option value="Urbano">Urbano</option>';
                              echo'<option value="Playa" selected>Playa</option>';
                            echo'</select>';
                      }
                      if($row['tipo'] == 'Montaña'){
                            echo'<h3>Categoria</h3><select name="categoria">';
                               echo'<option value="Montaña" selected>Montaña</option>';
                              echo'<option value="Urbano">Urbano</option>';
                              echo'<option value="Playa">Playa</option>';
                            echo'</select>';
                      }
                      
                      echo '<h3>Plazas</h3><input type="text" name="plazas" value="'.$row['plazas'].'">';
                      echo"<br>";
                      echo'<input type="submit" value="Guardar" style="font-size: 20px; color: black; background-color: #47ff3d">';
                  echo '</div>';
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




