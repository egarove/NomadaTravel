<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nomada_travel";

echo"<head>";
    echo'<link rel="stylesheet" href="../assets/style.css">';
echo"</head>";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $conn->prepare("SELECT * FROM viajes WHERE destacado = 1");
  $stmt->execute();

  echo"<section>";
  
  // set the resulting array to associative
  $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
  while ($row = $stmt->fetch()) { 
    echo '<div class="viaje">'; 
        echo '<img src="'. $row['imagen'] .'" class="foto_viaje">';
        echo '<h3>' . $row['titulo'] . '</h3>';
        echo '<h3 class="duracion">Inicio: ' . $row['fecha_inicio'] . '</h3>';
        echo '<h3 class="duracion">Fin: ' . $row['fecha_fin'] . '</h3>';
        echo '<h3 class="precio">Precio: ' . $row['precio'] . '€</h3>';
    echo '</div>';
  }
  
  echo "</section>";
  
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
$conn = null;

?>