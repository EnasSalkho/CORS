<?php
$allowed_origins = [
  'http://localhost:3002',
  'http://127.0.0.1:5500',
  'https://myfrontend.com'
];
$origion = $_SERVER['HTTP_ORIGIN'] ?? '';
if(in_array($origion, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origion");
    header("Access-Control-Allow-Credentials: true");
    }
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, X-Custom-Header");
    header("Content-Type: application/json;");

// Handle Preflight OPTIONS request
if ($_SERVER ['REQUEST_METHOD' ] === 'OPTIONS' ) {
    // Allowed methods and headers for preflight
    exit(0); // No content for OPTIONS
}
$response = [
    "method" => $_SERVER ['REQUEST_METHOD' ],
    "message" => "Hello from XAMPP PHP backend!" ,
    "timestamp" => time()
];
// Read POST data if POST method
if ($_SERVER ['REQUEST_METHOD' ] === 'POST') {
    // Read raw POST body
    $input = json_decode (file_get_contents ('php://input' ), true);
    $response ['received' ] = $input;
}
echo json_encode ($response );