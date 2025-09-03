<?php
    session_start();
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "user") !== "admin") {
        header("Location: ../auth/login.php"); exit;
    }
    require_once("../config/db.php");
    
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM bikes WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: view_bikes.php");
    exit;
