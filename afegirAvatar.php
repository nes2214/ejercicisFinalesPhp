
   

<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){


    if (isset($_POST['btnSubir'])) {
    if (is_uploaded_file($_FILES['archivo']['tmp_name'])) {
        $nombre = $_FILES['archivo']['name'];     
        $tipo = $_FILES['archivo']['type'];
        
        $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'images/png'];
        if (in_array($tipo, $tiposPermitidos)) {

               
                $destino = "files/avatars/" . $nombre;
                if (move_uploaded_file($_FILES['archivo']['tmp_name'], $destino)) {
                    header("Location: avatarManagment.php");
                    
                    
                    
                } else {
                    header("Location: formAfegirAvatar.php?error=No se ha podido guardar" );
                }
                

        }else{
            header("Location: formAfegirAvatar.php?error=No se ha podido guardar" );
        }
    }
    
}
    
    



}

