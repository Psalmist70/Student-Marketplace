<?php

function requireRole($role) {
    if ($_SESSION['role'] != $role) {
        header("Location: ../login.php");
        exit();
    }
}

function requireAnyRole($roles = []) {
    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: ../login.php");
        exit();
    }
}
?>