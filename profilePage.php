<?php
session_start();
$pagetitle = "PageProfile";
include './inc/header.php'; 

if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
    exit();
}
?>
<div class="container d-flex justify-content-center mt-5">
    <div class="card shadow p-4 mb-3">
        <h1 class="text-center mb-4">Profile Page</h1>
        <form action="" method="post">
            <div class="mb-3">
                <label><strong> Usuari: </strong><?php echo $_SESSION['usuario']?> </label> <br>
            </div>
            <div class="mb-3">
                <label><strong> Password: </strong>
                    <input type="password" name="pwd" value="<?php echo $_SESSION['password']?>">
                </label> <br>
            </div>
            <div class="mb-3">
                <label> <strong> Rol: </strong> <?php echo $_SESSION['rol'] ?></label><br>
            </div>
            <div class="mb-3">
                <label><strong> Visits: </strong> <?php echo $_SESSION['visitas'] ?></label><br>
            </div>
            
            <button type="submit" class="btn btn-success w-100">Cambiar Contraseña</button>
            <button type="submit" class="btn btn-danger w-100 mt-4">Logout</button>
            
        </form>
    </div>

</div>
< <?php 
    if (isset($_GET['error'])) {
        echo "<p style='color:red'>".$_GET['error']."</p>";
    }
    ?> <?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['pwd']) || $_POST['pwd'] === "") {
        header("Location: profilePage.php?error=Debes introducir una contraseña");
        exit();
    }

    $archivo = "files/users.txt";

    if (!file_exists($archivo)) {
        header("Location: loginForms.php?error=No hay usuarios registrados");
        exit();
    }

    $fh = fopen($archivo, "r");
    $lineasActualizadas = [];
    $userFound = false;

    while (($linea = fgets($fh)) !== false) {

        $linea = trim($linea);
        if ($linea === "") continue;

        list($u, $p, $r, $v) = explode(";", $linea);

        if ($_SESSION['usuario'] === $u) {
            $p = $_POST['pwd'];
            $userFound = true;

            $_SESSION['password'] = $p;
        }

        $lineasActualizadas[] = "$u;$p;$r;$v";
    }

    fclose($fh);

    if (!$userFound) {
        header("Location: loginForms.php?error=El usuario no existe");
        exit();
    }

   
    file_put_contents($archivo, implode("\n", $lineasActualizadas) . "\n");
    header("Location: profilePage.php");
    exit();
}
?> <?php include './inc/footer.php'; ?>