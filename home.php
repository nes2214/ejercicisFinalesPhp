<?php
session_start();
if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
}

$pagetitle = "Avatar Managment";
include './inc/header.php'; 

?>
<div class="container  mt-5">
    
<?php
$dir = "files/avatars/";
// Buscar todos los archivos de imagen en el directorio $dir y busca los archivos que tengan la extensión jpeg, jpg, PNG, JPG, JPEG aixó es pot fer 
// grácies a qee he posat GLOB_BRACE
$imagenes = glob($dir . "*.{png,jpeg,jpg,PNG,JPG,JPEG}", GLOB_BRACE);

foreach($imagenes as $img): ?>
            <a href="<?= $img ?>" download>
                <img src="<?= $img ?>" width="120" height="120" alt="">
            </a> 
<?php endforeach; ?>
</div>

<?php
include './inc/footer.php'; 
?>