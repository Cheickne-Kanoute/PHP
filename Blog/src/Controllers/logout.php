<?php
    require_once __DIR__ . '/../Models/admin.php';
    $admin = new admin();
    $admin->logout();
    header("Location: ../views/user/login.php");
    exit();
