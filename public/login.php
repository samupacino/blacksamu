<?php
    require_once '../app/core/SessionManager.php';
    include_once'../app/ControladorUser/ControladorLogin.php';
    
    SessionManager::startSession();
    
    $controlador = new ControladorLogin();

    if(isset($_GET['login'])){
      
      $controlador->validar_usuario();

    }else{

      $controlador->login_main();

      return;

    }
?>





