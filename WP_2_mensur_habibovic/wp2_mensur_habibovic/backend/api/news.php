<?php
require_once __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Get all news or single by id
    if (isset($_GET['id'])) {
        $stmt = $conn->prepare("SELECT n.*, u.username as author FROM news n LEFT JOIN users u ON n.author_id = u.id WHERE n.id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($row);
    } else {
        $stmt = $conn->query("SELECT n.*, u.username as author FROM news n LEFT JOIN users u ON n.author_id = u.id ORDER BY n.created_at DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows);
    }
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if ($method == 'POST') {
    $title = $input['title'] ?? '';
    $content = $input['content'] ?? '';
    $author_id = $input['author_id'] ?? null;
    if (!$title || !$content) {
        http_response_code(400);
        echo json_encode(["error" => "Missing fields"]);
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO news (title, content, author_id) VALUES (:title, :content, :author_id)");
    $res = $stmt->execute([':title' => $title, ':content' => $content, ':author_id' => $author_id]);
    if ($res) {
        echo json_encode(["success" => true, "id" => $conn->lastInsertId()]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Could not create news"]);
    }
    exit;
}

if ($method == 'PUT') {
    // expect id in query ?id=#
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing id"]);
        exit;
    }
    $id = $_GET['id'];
    $title = $input['title'] ?? '';
    $content = $input['content'] ?? '';
    $stmt = $conn->prepare("UPDATE news SET title = :title, content = :content WHERE id = :id");
    $res = $stmt->execute([':title' => $title, ':content' => $content, ':id' => $id]);
    if ($res) {
        echo json_encode(["success" => true]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Could not update"]);
    }
    exit;
}

if ($method == 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing id"]);
        exit;
    }
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM news WHERE id = :id");
    $res = $stmt->execute([':id' => $id]);
    if ($res) {
        echo json_encode(["success" => true]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Could not delete"]);
    }
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);
?>