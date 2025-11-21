<?php 
include './inc/header.php'; 
?>

<?php 
if (isset($_GET['error'])) {
    echo "<div class='alert alert-danger text-center w-50 mx-auto'>".$_GET['error']."</div>";
}
?>

<div class="container d-flex justify-content-center mt-5">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4">Iniciar sesión</h2>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario:</label>
                <input type="text" class="form-control" name="usuario" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña:</label>
                <input type="password" class="form-control" name="pwd" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>

<?php
include './inc/footer.php'; 
?>
