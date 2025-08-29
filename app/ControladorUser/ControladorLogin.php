<?php

    include_once'../app/Modelos/User.php';
    include_once'../app/Config/Config.php';

    class ControladorLogin{

     
        public function __construct(){

        }

        public function login_main(){
           
            return include_once'../app/View/login.php';
        }
        public function validar_usuario(){

            try {

                if ($_SERVER["REQUEST_METHOD"] !== "POST") {
                    throw new Exception("Método no permitido");
                }

                $username = $_POST['username'] ?? '';
                $password = $_POST['password'] ?? '';
                $datos = [$username, md5($password)];
            
                if (!$username || !$password) {
                    throw new Exception("Campos incompletos");
                }
                $base_datos = new Config();
                $conexion = $base_datos->conectar();

                $user = new User($conexion);
               
                $sql = "SELECT * FROM usuarios WHERE username = ? AND password = ?";

                if ($user->login($sql, $datos)) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        "status" => "success",
                        "message" => "Login exitoso",
                        "user" => $username
                    ]);
                } else {
                    header('Content-Type: application/json');
                    echo json_encode([
                    "status" => "error",
                    "message" => "Credenciales incorrectas"
                    ]);
                }
            } catch (Exception $e) {
                header('Content-Type: application/json');
                echo json_encode([
                "status" => "error",
                "message" => "Error en el servidor",
                "error" => $e->getMessage()
                ]);
            }
        }

    
    }
?>


