<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nomada_travel";

echo"<head>";
    echo'<link rel="stylesheet" href="../assets/style.css">';
echo"</head>";

include"../vistas/header.html";
include"../vistas/menu.html";

//solo muestro el menu de admin si es
            session_start();
            if (!isset($_SESSION["sesion_actual"])){}
            if(isset($_SESSION["sesion_actual"])){
                if ($_SESSION["sesion_actual"] == 'admin'){
                    include '../vistas/menu_admin.html';
                }
            } 
            
include"../vistas/menu_categorias.html";


$categoria= trim($_POST["categoria"]);

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $conn->prepare("SELECT * FROM viajes WHERE tipo = '".$categoria."'");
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
        echo'<a href="../vistas/info_viaje.php?id='.$row['id_viaje'].'" style="background-color: #77ceed;
        color: rgb(0, 0, 0);
        padding: 15px 32px;
        text-align: center;
        font-size: 16px;
        width: 200px;"
        >Info</a>';
    echo '</div>';
  }
  
  echo "</section>";
  
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
$conn = null;

?>