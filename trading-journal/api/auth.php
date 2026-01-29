<?php
session_start();
require_once __DIR__ . "/../includes/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

if ($action === "register") {
    if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
        echo json_encode(["status" => "error", "message" => "Champs manquants"]);
        exit;
    }

    $password = password_hash($data['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );
        $stmt->execute([$data['username'], $data['email'], $password]);
        echo json_encode(["status" => "ok"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Utilisateur existant"]);
    }
}

if ($action === "login") {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($data['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        echo json_encode(["status" => "ok"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}