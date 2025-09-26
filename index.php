<?php

    // autoloader
    require_once "Autoloader.php";

    // current route
    $currentRoute = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // remove project folder from uri
    $projectFolder = "/jwtApiPro";
    $request       = str_replace($projectFolder, "", $currentRoute);

    // / is the main route
    if ($request === ""){
        $request = "/";
    }

    // switch request
    switch ($request) {
        // case ( / )
        case "/" : 
            require_once __DIR__ . "/api/home.php";
            break;
        // case ( /signup )
        case "/signup" :
            require_once __DIR__ . "/api/signup.php";
            break;
        // case ( /login )
        case "/login" :
            require_once __DIR__ . "/api/login.php";
            break;
        case "/users":
            require_once __DIR__ . "/api/users.php";
            break;
    }

?>