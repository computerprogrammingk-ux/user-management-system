<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);

    if (empty($name) || $age === false || $age <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid name or age."]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, age, status) VALUES (:name, :age, 0)");
        $stmt->execute(['name' => $name, 'age' => $age]);

        $lastId = $pdo->lastInsertId();
        echo json_encode(["success" => true, "message" => "User added successfully.", "id" => $lastId, "name" => $name, "age" => $age, "status" => 0]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>
