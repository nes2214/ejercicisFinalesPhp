<?php
session_start();
session_destroy();
header("Location: home.php?success=Sesión cerrada");
exit();
