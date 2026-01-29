<?php    


    include "../vistas/header.html";
    include "../vistas/menu.html";

    //compruebo que se hayan introducido los datos
    $user_name= trim($_POST["user"] ?? '');
    $user_password= trim($_POST["password"] ?? '');
    
    if (!empty($user_name) && !empty($user_password)) {
        
        //acceso a la base de datos
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "nomada_travel";

        try {
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $stmt->execute([$user_name]);


            // set the resulting array to associative
            $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
            while ($row = $stmt->fetch()) { 
                
                if ($row['contraseña'] == $user_password){ //si las credenciales son correctas
                    
                    echo'<div style="display:flex;'
                    . 'flex-direction: column; gap: 20px;'
                    . 'justify-content: center;'
                    . 'align-items: center;'
                    . 'margin: 45px;'
                    . 'padding: 50px;'
                    . 'background-color: #d4a857;">';
                    
                    //creo la sesion
                    session_start();
                    $_SESSION["sesion_actual"] = "admin";                    
                    
                    
                    echo"<h2>Inicio de sesión exitoso!</h2>";
                    include "../vistas/menu_admin.html";
                    echo'</div>';
                }
                else{
                    echo'<div style="display:flex;'
                    . 'flex-direction: row; gap: 35px;'
                    . 'justify-content: center;'
                    . 'align-items: center;'
                    . 'margin: 45px;'
                    . 'background-color: #d4a857;">';
                    
                    echo "Credenciales incorrectas";
                    echo'</div>';
                }                  
            }
          
          
          
        } catch(PDOException $e) {
          echo $sql . "<br>" . $e->getMessage();
        }

        $conn = null;
        
        
     } else{
         echo'<div style="display:flex;'
                    . 'flex-direction: row; gap: 35px;'
                    . 'justify-content: center;'
                    . 'align-items: center;'
                    . 'margin: 45px;'
                    . 'background-color: #d4a857;">';
         
         echo"<h2>Acceso denegado</h2>";
         echo'</div>';
     }echo"<br>";
     
     include "../vistas/footer.html";
     
?>