<?php 


include './inc/header.php'; 
?>
    <h2>Iniciar sesión</h2>

    <?php 
    if (isset($_GET['error'])) {
        echo "<p style='color:red'>".$_GET['error']."</p>";
    }
    ?>

<form action="login.php" method="POST">
    <label>Usuario:</label><br>
    <input type="text" name="usuario"><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="pwd"><br><br>

    <button type="submit">Entrar</button>
</form>

<?php
include './inc/footer.php'; 
?>