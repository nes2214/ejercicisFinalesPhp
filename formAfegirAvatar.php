<?php 
session_start();
$pagetitle = "AfegirAvatar";
include './inc/header.php'; 
if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
}
?>
    <h1>Subida de archivo al servidor</h1>

    <form action="afegirAvatar.php" method="post" enctype="multipart/form-data">
        <p>
            <label for="archivo">Selecciona un archivo:</label><br>
            <input type="file" name="archivo" id="archivo" required>
        </p>
     
        <button type="submit" name="btnSubir" value="Subir">Subir archivo</button>
    </form>
    <?php
    if (isset($_GET['error'])) {
    echo "<p style='color:red'>".$_GET['error']."</p>";
}
    ?>
    
<?php
include './inc/footer.php'; 
?>