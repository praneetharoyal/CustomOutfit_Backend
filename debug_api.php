<?php
header("Content-Type: application/json");
echo json_encode([
    "status" => "debug",
    "post" => $_POST,
    "files" => $_FILES,
    "server" => $_SERVER['REQUEST_METHOD']
]);
?>
