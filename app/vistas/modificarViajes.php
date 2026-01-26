<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nomada_travel";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $conn->prepare("SELECT * FROM viajes");
  $stmt->execute();

  // set the resulting array to associative
  $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
  while ($row = $stmt->fetch()) { 
    echo '<div class="viaje">'; 
        echo '<img src="'. $row['imagen'] .'" class="foto_viaje">';
        echo '<h3>' . $row['titulo'] . '</h3>';
        echo '<h3 class="duracion">Inicio: ' . $row['fecha_inicio'] . '</h3>';
        echo '<h3 class="duracion">Fin: ' . $row['fecha_fin'] . '</h3>';
        echo '<h3 class="precio">Precio: ' . $row['precio'] . '€</h3>';
        
        echo'<a href="../clases/modificar_viaje.php?id='.$row['id_viaje'].'" style="background-color: #3ADF4D;
        color: rgb(0, 0, 0);
        padding: 15px 32px;
        text-align: center;
        font-size: 16px;
        width: 200px;"
        >Modificar</a>';
        
        echo'<a href="../clases/procesar_eliminar.php?id='.$row['id_viaje'].'" style="background-color: #eb4034;
        color: rgb(0, 0, 0);
        padding: 15px 32px;
        text-align: center;
        font-size: 16px;
        width: 200px;"
        >Eliminar</a>';
       
    echo '</div>';
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
$conn = null;

?>