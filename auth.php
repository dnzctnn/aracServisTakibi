<?php

session_start(['cookie_httponly' => true]);

if (empty($_SESSION['giris'])) {
    header('Location: login.php');
    exit;
}