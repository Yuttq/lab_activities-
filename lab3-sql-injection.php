<?php
// Database setup with PDO
try {
    $pdo = new PDO("sqlite:users.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT,
        password TEXT
    )");
    
    // Add sample users if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO users (username, password) VALUES ('admin', 'password123')");
        $pdo->exec("INSERT INTO users (username, password) VALUES ('john', 'johnpass')");
        $pdo->exec("INSERT INTO users (username, password) VALUES ('jane', 'janepass')");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$vulnerable_result = '';
$secure_result = '';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // VULNERABLE VERSION - SQL Injection possible
    try {
        $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $stmt = $pdo->query($sql);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $vulnerable_result = "VULNERABLE: Login successful! Welcome " . $user['username'];
        } else {
            $vulnerable_result = "VULNERABLE: Login failed!";
        }
    } catch (Exception $e) {
        $vulnerable_result = "VULNERABLE: Error - " . $e->getMessage();
    }
    
    // SECURE VERSION - Prepared statement
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $secure_result = "SECURE: Login successful! Welcome " . $user['username'];
        } else {
            $secure_result = "SECURE: Login failed!";
        }
    } catch (Exception $e) {
        $secure_result = "SECURE: Error - " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input {
            padding: 8px;
            width: 200px;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .vulnerable {
            background: #ffe6e6;
            padding: 15px;
            margin: 10px 0;
            border: 1px solid red;
        }
        .secure {
            background: #e6ffe6;
            padding: 15px;
            margin: 10px 0;
            border: 1px solid green;
        }
        .info {
            background: #e6f3ff;
            padding: 15px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>SQL Injection Demo</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <?php if ($_POST): ?>
        <div class="vulnerable">
            <h3>Vulnerable Version:</h3>
            <p><?php echo $vulnerable_result; ?></p>
        </div>
        
        <div class="secure">
            <h3>Secure Version:</h3>
            <p><?php echo $secure_result; ?></p>
        </div>
    <?php endif; ?>
