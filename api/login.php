<?php

    use controllers\UserController;

    // Autoloader
    require_once "Autoloader.php";

    echo UserController::login();

?>