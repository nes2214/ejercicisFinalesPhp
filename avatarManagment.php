<?php 
session_start();
$pagetitle = "AfegirAvatar";
include './inc/header.php'; 

if(empty($_SESSION['usuario'])){
    header("Location: loginForms.php");
}

if($_SESSION['rol'] != "advanced"){
    header("Location: home.php");
}
?>
<div class="container d-flex justify-content-center mt-5">
    <div class="card shadow p-4" style="max-width: 500px; width: 100%;">
        <h1 class="text-center mb-4">Subida de archivo al servidor</h1>

        <form action="afegirAvatar.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label" for="archivo">Selecciona un archivo:</label>
                <input type="file" class="form-control" name="archivo" id="archivo" required>
            </div>

            <button type="submit" name="btnSubir" value="Subir" class="btn btn-primary w-100">
                Subir archivo
            </button>
        </form>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center mt-3">
                <?= $_GET['error'] ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="container mt-5">
    <h3 class="text-center mb-4">Avatares disponibles</h3>

    <div class="row justify-content-center">

        <?php
        $dir = "files/avatars/";
        $imagenes = glob($dir . "*.{png,jpeg,jpg,PNG,JPG,JPEG}", GLOB_BRACE);

        foreach($imagenes as $img): ?>
            <div class="col-auto">
                <a href="<?= $img ?>" download>
                    <img src="<?= $img ?>" class="mt-3 shadow-sm" width="120" height="120">
                </a>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<?php include './inc/footer.php'; ?>
