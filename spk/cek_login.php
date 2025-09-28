<?php
// Letakkan session_start() di header.php
if (!isset($_SESSION['id_user'])) {
    header("Location: /spk/login.php");
    exit();
}
?>