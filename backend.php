<?php
$allowed_origins = [
     // مسموح لكلا البورتين الوصول للباك لجلب البيانات بينما لو غيرنا لبورت آخر مثلا 4000 لن يسمح له بالوصول
  "http://localhost:3000", 
  "http://127.0.0.1:5500"  // Live Server على VS Code
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
} else {
    header("Access-Control-Allow-Origin: 'null'");
}

header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// Handle Preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, X-Custom-Header");
    exit(0);
}

$response = [
    "method" => $_SERVER['REQUEST_METHOD'],
    "message" => "Hello from PHP backend with dynamic CORS!",
    "timestamp" => time()
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $response['received'] = $input;
}

echo json_encode($response);
