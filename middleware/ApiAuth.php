<?php

    namespace middleware;
    require_once __DIR__ . '/../vendor/autoload.php';

    use config\Database;
    use config\JwtConfig;
    use Exception;
    use Firebase\JWT\JWT;
    use Firebase\JWT\Key;

    class ApiAuth {
        private static string $table = "jwt_tokens";

        public function check() {
            $headers = getallheaders();
            $authHeader = $headers['Authorization'] ?? '';
            if (!$authHeader) {
                http_response_code(401);
                echo json_encode([
                    "status"=>"failure",
                    "message"=>"Authorization header missing"
                ]);
                exit();
            }

            list($jwt) = sscanf($authHeader, "Bearer %s");
            // check jwt 
            try {
                $decoded = JWT::decode($jwt, new Key(JwtConfig::$secret_key, "HS256"));
                // access granted
                if($decoded) {
                    return true;
                }
                return false;
            } catch (Exception $e) {
                http_response_code(401);
                echo json_encode([
                    "status" => "failure",
                    "message" => "Access Denied : " . $e->getMessage()
                ]);
                exit();
            }

        }
    }
?>
