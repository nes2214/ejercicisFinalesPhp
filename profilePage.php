<?php
session_start();
$pagetitle = "PageProfile";
include './inc/header.php'; 

if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
}
?>

<form action="" method="post">
    <label for="">Usuari: <?php echo $_SESSION['usuario']?> </label> <br>

    <label for="">Password:
        <input type="password" name="pwd" value=<?php echo $_SESSION['password']?>>
    </label> <br>
    <label for="">Rol: <?php echo $_SESSION['rol']?></label><br>
    <label for="">Visits: <?php echo $_SESSION['visitas'] ?></label><br>
    <button type="submit">Cambiar Contraseña</button>
</form>


<?php


    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        if(isset($_POST['pwd'])){
            $_SESSION['password'] = $_POST['pwd'];
            header("Location: profilePage.php");

             $archivo = "files/users.txt";

                if (!file_exists($archivo)) {
                    header("Location: loginForms.php?error=No hay usuarios registrados");
                    exit();
                }

                $fh = fopen($archivo, "r");
                $userFound = false;
                $lineasActualizadas = [];

                while (($linea = fgets($fh)) !== false) {

                            $linea = trim($linea);
                            if ($linea === "") continue;

                            list($u, $p, $r, $v) = explode(";", $linea);
                            $p = $_POST['pwd'];
                    


                            // Actualizar línea del archivo con nuevas visitas
                            $lineasActualizadas[] = "$u;$p;$r;$v";
                            

                            // Reescribir archivo con todas las líneas actualizadas
                            file_put_contents($archivo, implode("\n", $lineasActualizadas) . "\n");
                            fclose($fh);
                            header("Location: profilePage.php");
                            exit();
                        
                        
                            
                }
        }

    

   

    if (!$userFound) {
        header("Location: loginForms.php?error=El usuario no existe");
        exit();
    }
        }


    

?>
<?php
include './inc/footer.php'; 
?>