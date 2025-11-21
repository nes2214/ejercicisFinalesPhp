<?php
session_start();

if (isset($_POST['usuario']) && isset($_POST['pwd'])) {

    $usuario = trim($_POST['usuario']);
    $pwd = trim($_POST['pwd']);

    if (empty($usuario) || empty($pwd)) {
        header("Location: loginForms.php?error=Todos los campos son obligatorios");
        exit();
    }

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

        if ($usuario === $u) {
            $userFound = true;

            if ($pwd === $p) {

                
                $v = $v + 1;

                // Guardar en sesión
                $_SESSION['usuario'] = $u;
                $_SESSION['visitas'] = $v;
                $_SESSION['password'] = $p;
                $_SESSION['rol'] = $r;

                // Actualizar línea del archivo con nuevas visitas
                $lineasActualizadas[] = "$u;$p;$r;$v";

                fclose($fh);

                // Reescribir archivo con todas las líneas actualizadas
                file_put_contents($archivo, implode("\n", $lineasActualizadas) . "\n");

                header("Location: home.php");
                exit();
            } else {
                fclose($fh);
                header("Location: loginForms.php?error=Contraseña incorrecta");
                exit();
            }
        }

        // Si no es el usuario, mantener la línea tal cual
        $lineasActualizadas[] = "$u;$p;$r;$v";
    }

    fclose($fh);

    if (!$userFound) {
        header("Location: loginForms.php?error=El usuario no existe");
        exit();
    }

} else {
    header("Location: loginForms.php?error=Error en el formulario");
    exit();
}
?>
