<?php    


    include "../vistas/header.html";
    include "../vistas/menu.html";

    //compruebo que se hayan introducido los datos
    $titulo= trim($_POST["titulo"] ?? '');
    $inicio= trim($_POST["inicio"] ?? '');
    $final= trim($_POST["final"] ?? '');
    $precio= trim($_POST["precio"] ?? '');
    $id= trim($_POST["id"] ?? '');
    $descripcion= trim($_POST["descripcion"] ?? '');
    
    if (!empty($titulo) && !empty($inicio) && !empty($final) && !empty($precio) && !empty($id) && !empty($descripcion)) {
        
        //creo la sesion una vez confirmados los datos
        session_start();
        
        $_SESSION["titulo"] = $titulo;
        $_SESSION["inicio"] = $inicio;
        $_SESSION["final"] = $final;
        $_SESSION["precio"] = $precio;
        $_SESSION["id"] = $id;
        $_SESSION["descripcion"] = $descripcion;
        
        //acceso a la base de datos
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "nomada_travel";

        try {
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //para manejar excepciones
          $sql = "UPDATE viajes SET titulo='".$titulo."', fecha_inicio='".$inicio."', fecha_fin='".$final."', descripcion='".$descripcion."' WHERE id_viaje=".$id.";"; //separar con comas
          
          $conn->exec($sql);
          
          echo'<div style="display: flex; justify-content: center; align-items: center;">';
            echo'<h4 style="font-size: 35px">La modificacion se ha realizado correctamente!</h4>';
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