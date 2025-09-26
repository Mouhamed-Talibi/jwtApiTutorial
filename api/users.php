<?php

use controllers\UserController;
use middleware\ApiAuth;

    // Autoloader
    require_once "Autoloader.php";

    header("Content-Type: application/json");
    $auth = new ApiAuth();
    if($auth->check()) {
        // return users
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => UserController::getUsers()
        ]);
    } else {
        // failure
        http_response_code(491);
        echo json_encode([
            "status" => "failure",
            "message" => "Access Denied, You need token to access this resource"
        ]);
        exit();
    }

?>