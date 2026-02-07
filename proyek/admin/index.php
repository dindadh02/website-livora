<?php
session_start();


if (!empty($_SESSION['admin_login'])) {
    header("Location: dashboard.php");
    exit;
}


header("Location: login.php");
exit;
