<?php

    class User{

    
        private $base_datos;


        public function __construct($conexion){
            $this->base_datos = $conexion;
        }
    

        public function login($sql, $datos = []) {

            
            $stmt = $this->base_datos->prepare($sql);
            $stmt->execute($datos);
            $user = $stmt->fetch();

            if ($user) {

                $_SESSION['user'] = $user['username'];
                return true;

            }
            return false;
            
        }
    }
?>
