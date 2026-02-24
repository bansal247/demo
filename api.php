<?php

// Allow cross-origin requests (VERY IMPORTANT)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Capture output of index.php
ob_start();
include("index.php");
$html = ob_get_clean();

// Return as JSON
echo json_encode([
    "success" => true,
    "html" => $html
]);