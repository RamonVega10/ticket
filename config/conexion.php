<?php
    session_start();

    class Conectar{
        protected $dbh;

        protected function Conexion(){
            try {
                //Local
				$conectar = $this->dbh = new PDO("mysql:local=localhost;dbname=ticket","ramon","123");
                //Produccion
               // $conectar = $this->dbh = new PDO("mysql:host=localhost;dbname=ticketicaticom_ticket","ticketicaticom","@Q%k!&zZszjN");
				return $conectar;
			} catch (Exception $e) {
				print "¡Error BD!: " . $e->getMessage() . "<br/>";
				die();
			}
        }

        public function set_names(){
			return $this->dbh->query("SET NAMES 'utf8'");
        }

        public static function ruta(){
            //Local
			return "http://192.168.0.47/ticket/";
            //Produccion
           // return "https://ticket.icati.com.mx/";
		}

    }
?>