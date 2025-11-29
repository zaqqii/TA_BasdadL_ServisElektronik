<?php
session_start();

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

function require_admin()
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../index.php");
        exit();
    }
}

function require_teknisi()
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teknisi') {
        header("Location: ../index.php");
        exit();
    }
}
?>