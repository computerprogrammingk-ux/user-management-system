<?php
require_once __DIR__ . 
'/../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid user ID."]);
        exit;
    }

    try {
        // Get current status
        $stmt = $pdo->prepare("SELECT status FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if (!$user) {
            echo json_encode(["success" => false, "message" => "User not found."]);
            exit;
        }

        $newStatus = ($user['status'] == 0) ? 1 : 0;

        // Update status
        $stmt = $pdo->prepare("UPDATE users SET status = :status WHERE id = :id");
        $stmt->execute(['status' => $newStatus, 'id' => $id]);

        echo json_encode(["success" => true, "message" => "Status updated successfully.", "newStatus" => $newStatus]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>
