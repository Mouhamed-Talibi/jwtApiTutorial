<?php

    header("Content-type: appolication:json");

    http_response_code(200);
    echo json_encode([
        "Project" => "Random Token Based Api",
        "Owner" => "Mohamed Talibi",
        "Description" => "I made this project to learn and understand how JWT APis work",
        "How_To_Use" => "Login or signup if you have no account and get a token to access api",
    ]);

?>