<?php
    namespace controllers;
    // Autoloader
    require_once __DIR__ . "/../vendor/autoload.php";

    use config\JwtConfig;
    use Exception;
    use Firebase\JWT\JWT;
    use models\User;

    class UserController {
        // signUp method
        public static function signUp() {
            // set cors
            static::setCors();

            // check method
            static::checkMethod();

            $inputData = json_decode(file_get_contents("php://input"), true);

            // check jsonerr
            static::checkJsonErr();

            $name = trim($inputData['name'] ?? '');
            $password = $inputData['password'] ?? '';

            // check empty
            static::checkEmpty($name, $password);

            // check passLength
            static::checkPassLen($password);

            $name = filter_var($name, FILTER_SANITIZE_SPECIAL_CHARS);

            try {
                $user = new User($name, $password);
                $isSigned = $user->signUp();

                if ($isSigned) {
                    http_response_code(201);
                    echo json_encode([
                        "status" => "success",
                        "message" => "User registered successfully"
                    ]);
                    exit();
                } else {
                    throw new Exception("Registration failed");
                }

            } catch (Exception $e) {
                http_response_code(409);
                echo json_encode([
                    "status" => "failure",
                    "message" => "Registration failed: " . $e->getMessage()
                ]);
                exit();
            }
        }

        // login method
        public static function login() {
            // set cors
            static::setCors();
            // check method
            static::checkMethod();
            $inputData = json_decode(file_get_contents("php://input"), true);

            // check jsonerr
            static::checkJsonErr();
            $name = trim($inputData['name'] ?? '');
            $password = $inputData['password'] ?? '';

            // check empty
            static::checkEmpty($name, $password);
            $name = filter_var($name, FILTER_SANITIZE_SPECIAL_CHARS);

            try {
                $user = new User($name, $password);
                $currentUser = $user->login();

                if ($currentUser) {
                    // generate a jwt token
                    $issuedAt = time();
                    $expiredAt = $issuedAt + JwtConfig::$expire_time;

                    // payload
                    $payload = [
                        "iss" => JwtConfig::$issuer,
                        "iat" => $issuedAt,
                        "exp" => $expiredAt,
                        "data" => [
                            "id" => $currentUser['id'],
                            "name" => $currentUser['name']
                        ],
                    ];
                    // enode jwt
                    $jwt = JWT::encode($payload, JwtConfig::$secret_key, 'HS256');
                    // insert token in db
                    $expires_at = date("Y-m-d H:i:s", $expiredAt);
                    if($user->insertToken($currentUser['id'], $jwt, $expires_at)) {
                        http_response_code(200);
                        echo json_encode([
                            "status" => "success",
                            "message" => "login successful, use this token to access protected endpoints",
                            "jwt" => $jwt
                        ]);
                    };
                } else {
                    http_response_code(401);
                    echo json_encode([
                        "status" => "failure",
                        "message" => "Invalid name or password",
                    ]);
                    exit();
                }

            } catch(Exception $e) {
                error_log("Login Error: " . $e->getMessage());
                http_response_code(500);
                echo json_encode([
                    "status" => "failure",
                    "message" => "Internal server error"
                ]);
                exit();
            }
        }

        // getUsers
        public static function getUsers() {
            $user = new User();
            $users = $user->getUsers();
            return $users;
        }

        // Helpers 
        // set Cors
        private static function setCors() {
            header("Content-Type: application/json");
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Methods: POST, OPTIONS");
            header("Access-Control-Allow-Headers: Content-Type");
        }

        // check method
        private static function checkMethod() {
            if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
                http_response_code(200);
                exit();
            }

            if ($_SERVER['REQUEST_METHOD'] !== "POST") {
                http_response_code(405);
                echo json_encode([
                    "status" => "failure",
                    "error" => "Only POST method allowed!"
                ]);
                exit();
            }
        }

        // check json error
        private static function checkJsonErr() {
            if (json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode([
                    "status" => "failure",
                    "error" => "Invalid JSON input"
                ]);
                exit();
            }
        }

        // check empty fields
        private static function checkEmpty(string $name, string $password) {
            if (empty($name) || empty($password)) {
                http_response_code(400);
                echo json_encode([
                    "status" => "failure",
                    "error" => "name and password are required!"
                ]);
                exit();
            }
        }

        // check password length
        private static function checkPassLen(string $password) {
            if (strlen($password) < 6) {
                http_response_code(400);
                echo json_encode([
                    "status" => "failure",
                    "message" => "Password must be at least 6 characters"
                ]);
                exit();
            }
        }
    }
?>
