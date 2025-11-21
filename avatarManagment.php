<?php 
session_start();
$pagetitle = "Avatar Managment";
include './inc/header.php'; 

if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
}
?>
<div class="container">
    
<?php
$dir = "files/avatars/";
// Buscar todos los archivos de imagen en el directorio
$imagenes = glob($dir . "*.{jpeg,jpg,PNG,JPG,JPEG}", GLOB_BRACE);

foreach($imagenes as $img): ?>
            <a href="<?= $img ?>" download>
                <img src="<?= $img ?>" width="120" alt="">
            </a> 
<?php endforeach; ?>
</div>

<?php
include './inc/footer.php'; 
?>