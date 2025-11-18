<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: /projeto-epis/public/index.php");
    exit;
}
?>
