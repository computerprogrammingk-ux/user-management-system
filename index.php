<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>User Management System</h1>

        <form id="userForm" class="user-form">
            <input type="text" id="name" placeholder="Name" required>
            <input type="number" id="age" placeholder="Age" required min="1">
            <button type="submit">Add User</button>
        </form>

        <h2>User List</h2>
        <table id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once __DIR__ . 
'/config/database.php';
                try {
                    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
                    while ($row = $stmt->fetch()) {
                        echo "<tr data-id=\"" . $row["id"] . "\">";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                        echo "<td>" . $row["age"] . "</td>";
                        echo "<td class=\"status-cell\" data-status=\"" . $row["status"] . "\">" . ($row["status"] == 1 ? "Active" : "Inactive") . "</td>";
                        echo "<td><button class=\"toggle-btn\">Toggle</button></td>";
                        echo "</tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan=\"5\">Error loading users: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
