<?php
require_once __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["error" => "No input"]);
    exit;
}

$identifier = trim($data['identifier'] ?? '');
$password = $data['password'] ?? '';

if (!$identifier || !$password) {
    http_response_code(400);
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = :ident OR email = :ident LIMIT 1");
$stmt->execute([':ident' => $identifier]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid credentials"]);
    exit;
}

// Simple response (in production use JWT or sessions)
echo json_encode(["success" => true, "user" => ["id" => $user['id'], "username" => $user['username'], "email" => $user['email']]]);
?>