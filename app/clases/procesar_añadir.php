<?php    


    include "../vistas/header.html";
    include "../vistas/menu.html";
    include "../vistas/menu_admin.html";

    //compruebo que se hayan introducido los datos
    $imagen = $_FILES['imagen']['name'];
    $target_file = '../assets/ft_viajes/'.$imagen;
    move_uploaded_file($_FILES['imagen']['tmp_name'],$target_file);
    
    
    $titulo= trim($_POST["titulo"] ?? '');
    $inicio= trim($_POST["inicio"] ?? '');
    $final= trim($_POST["final"] ?? '');
    $precio= trim($_POST["precio"] ?? '');
    $descripcion= trim($_POST["descripcion"] ?? '');
    $destacado= trim($_POST["destacado"] ?? 0);
    $categoria= trim($_POST["categoria"] ?? '');
    $plazas= trim($_POST["plazas"] ?? 0);
    
    if (!empty($titulo) && !empty($inicio) && !empty($final) && !empty($precio) && !empty($descripcion) 
        && (($destacado==1) || ($destacado==0)) && !empty($categoria) && (($plazas>=0)) && !empty($imagen)
            ) {
        
        //acceso a la base de datos
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "nomada_travel";

        try {
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //para manejar excepciones
          
          $sql = "INSERT INTO viajes (imagen, titulo, fecha_inicio, fecha_fin, precio, descripcion, destacado, tipo, plazas)
        VALUES ('$target_file', '$titulo', '$inicio', '$final', $precio,
                '$descripcion', $destacado, '$categoria', $plazas)";
          
          $conn->exec($sql);
          
          echo'<div style="display: flex; justify-content: center; align-items: center;">';
            echo'<h4 style="font-size: 35px">El viae se ha añadido correctamente!</h4>';
          echo'</div>';
          
          
          
        } catch(PDOException $e) {
          echo $sql . "<br>" . $e->getMessage();
        }

        $conn = null;
        
        
     } else{
         echo"el formulario no se relleno correctamente";echo"<br>";
         
         //si no se han encontrado no hay navegacion
     }echo"<br>";
     
     include "../vistas/footer.html";
     
?>