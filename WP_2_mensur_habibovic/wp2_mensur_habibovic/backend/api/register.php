<?php
require_once __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["error" => "No input"]);
    exit;
}

$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$email || !$password) {
    http_response_code(400);
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

// check if exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
$stmt->execute([':username' => $username, ':email' => $email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(["error" => "User already exists"]);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
$res = $stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashed]);

if ($res) {
    echo json_encode(["success" => true, "message" => "User registered"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Could not register user"]);
}
?>