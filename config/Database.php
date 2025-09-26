<?php

    namespace config;

    use Exception;
    use PDO;
    use PDOException;

    class Database {
        private static $dbname = "jwt_tutorial";
        private static $htname = "localhost";
        private static $dbuser = "root";
        private static $dbpass = "";
        private static $conn = null;

        public static function dbConnect() {
            if (static::$conn === null) {
                try {
                    $dsn = "mysql:host=" . static::$htname . 
                            ";dbname=" . static::$dbname . 
                            ";charset=utf8mb4";
                    
                    static::$conn = new PDO($dsn, static::$dbuser, static::$dbpass);
                    static::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    static::$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                    static::$conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
                    
                } catch (PDOException $e) { // More specific catch
                    error_log("Database connection failed: " . $e->getMessage());
                    throw new Exception("Database connection failed");
                }
            }
            return static::$conn;
        }
        
        // disconnect method
        public static function disconnect() {
            static::$conn = null;
        }
    }

?>