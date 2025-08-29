<?php



    require_once '../app/core/SessionManager.php';
    SessionManager::startSession();
    if (!isset($_SESSION['user'])) {

        header('Location:login.php');
        exit();
    }

    echo "estoy en index";

    
?>