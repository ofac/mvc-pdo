<?php 
    class Database {
        protected static $connection = null;
        
        public static function connect() {
            if (self::$connection === null) {
                try {
                    $host = '127.0.0.1';
                    $dbnm = 'pokeadso';
                    $user = 'root';
                    $pass = '';
                    
                    self::$connection = new PDO(
                        "mysql:host=$host;dbname=$dbnm;charset=utf8mb4",
                        $user,
                        $pass,
                        [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                        ]
                    );
                } catch (PDOException $e) {
                    die("Connection error: " . $e->getMessage());
                }
            }
            return self::$connection;
        }
    }