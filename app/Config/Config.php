<?php
    class Config{

        private $dsn = 'mysql:dbname=PlataformaDB;host=localhost';
        private $usuario = 'root';
        private $contraseña = 'samuellujan1989';
        // tabla --- usuarios

        public function __construct(){
  
        }
     
        public function conectar(){
            $mensaje;
            try{

                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ];
                return $conexion = new PDO($this->dsn,$this->usuario,$this->contraseña,$options);

            }catch(PDOException $e){

                header('Content-Type: application/json');
                echo json_encode([
                    "status" => "error",
                    "message" => "Error de conexión a la base de datos",
                    "error" => $e->getMessage()
                ]);
                exit;
            }
            
        }
    }

?>