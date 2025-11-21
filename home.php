<?php
session_start();
if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
}


$pagetitle = "Home";
include './inc/header.php'; 
?>
    <h1>Hola</h1>



<?php
include './inc/footer.php'; 
?>