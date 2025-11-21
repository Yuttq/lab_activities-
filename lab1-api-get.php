<?php
// Get data from API
$url = "https://jsonplaceholder.typicode.com/users";
$data = file_get_contents($url);
$users = json_decode($data, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List from API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .user {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            background: #f9f9f9;
        }
        .user h3 {
            margin-top: 0;
            color: #333;
        }
        .error {
            color: red;
            padding: 10px;
            background: #ffeaea;
        }
    </style>
</head>
<body>
    <h1>User List from API</h1>
    <p>This page shows users fetched from JSONPlaceholder API.</p>

    <?php if (!empty($users)): ?>
        <?php foreach ($users as $user): ?>
            <div class="user">
                <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                <p><strong>Website:</strong> <?php echo htmlspecialchars($user['website']); ?></p>
                <p><strong>Company:</strong> <?php echo htmlspecialchars($user['company']['name']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="error">
            Could not load users. Please check your internet connection.
        </div>
    <?php endif; ?>

    <hr>
    <p><small>Data from: <a href="https://jsonplaceholder.typicode.com/">JSONPlaceholder API</a></small></p>
</body>
</html>