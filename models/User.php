<?php

    // User class
    namespace models;

    use config\Database;
    use Exception;

    class User {
        private static $table = "users";
        private static $api_table = "jwt_tokens";

        private ?string $name;
        private ?string $password;

        public function __construct(?string $name = null, ?string $password = null) {
            $this->name = $name;
            $this->password = $password;
        }

        private static function getConnection() {
            return Database::dbConnect();
        }

        // Sign up method
        public function signUp() {
            try {
                $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);

                $query = "INSERT INTO " . static::$table . " (name, password) VALUES(:name, :password)";
                $stmt = static::getConnection()->prepare($query);
                $stmt->bindParam(":name", $this->name);
                $stmt->bindParam(":password", $hashedPassword);

                return $stmt->execute();
            } catch (Exception $e) {
                error_log("Signup Failed: " . $e->getMessage());
                throw new Exception("Failed to sign up");
            }
        }

        // Login method
        public function login() {
            try {
                $query = "SELECT * FROM " . static::$table . " WHERE name = :name LIMIT 1";
                $stmt = static::getConnection()->prepare($query);
                $stmt->bindParam(":name", $this->name);
                $stmt->execute();

                $user = $stmt->fetch();

                if ($user && password_verify($this->password, $user['password'])) {
                    return $user;
                }

                return false;
            } catch (Exception $e) {
                error_log("Login Failed: " . $e->getMessage());
                throw new Exception("User not found");
            }
        }

        // Insert API token
        public function insertToken(int $userId, string $token, string $expiresAt) {
            try {
                $query = "INSERT INTO " . static::$api_table . " (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)";
                $stmt = static::getConnection()->prepare($query);
                $stmt->bindParam(":user_id", $userId);
                $stmt->bindParam(":token", $token);
                $stmt->bindParam(":expires_at", $expiresAt);

                return $stmt->execute();
            } catch (Exception $e) {
                error_log("Inserting token error: " . $e->getMessage());
                throw new Exception("Failed to insert token");
            }
        }

        // Find user by name
        public static function findUser(string $name) {
            try {
                $query = "SELECT * FROM " . static::$table . " WHERE name = :name LIMIT 1";
                $stmt = static::getConnection()->prepare($query);
                $stmt->bindParam(":name", $name);
                $stmt->execute();

                return $stmt->fetch();
            } catch (Exception $e) {
                error_log("Find user error: " . $e->getMessage());
                throw new Exception("Failed to find user");
            }
        }

        // getUsers
        public function getUsers() {
            try {
                $query = "SELECT * FROM " . static::$table;
                $stmt = static::getConnection()->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll();
            } catch (Exception $e) {
                error_log("Failed to get users " . $e->getMessage());
                throw new Exception("Failed to get users");
            }
        }
    }


?>