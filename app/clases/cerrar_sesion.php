<?php    


    include "../vistas/header.html";
    include "../vistas/menu.html";
    
        session_start();
        $_SESSION["sesion_actual"] = "";
        //destruimos las variables de sesion
            session_unset();
            session_destroy();                                                 
          
         echo'<div style="display:flex;'
                    . 'flex-direction: row; gap: 35px;'
                    . 'justify-content: center;'
                    . 'align-items: center;'
                    . 'margin: 45px;'
                    . 'background-color: #d4a857;">';
         
         echo"<h2>Se ha cerrado la sesion.</h2>";
         echo'</div>';
     
     include "../vistas/footer.html";
     
?>