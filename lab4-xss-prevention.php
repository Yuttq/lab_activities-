<?php
session_start();

if (!isset($_SESSION['comments'])) {
    $_SESSION['comments'] = [];
}

if ($_POST) {
    $name = $_POST['name'];
    $comment = $_POST['comment'];
    
    if (!empty($name) && !empty($comment)) {
        $_SESSION['comments'][] = [
            'name' => $name,
            'comment' => $comment,
            'time' => date('Y-m-d H:i:s')
        ];
    }
}

// Clear comments if requested
if (isset($_GET['clear'])) {
    $_SESSION['comments'] = [];
    header('Location: lab4-xss-prevention.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>XSS Demo</title>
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
        input, textarea {
            padding: 8px;
            width: 100%;
            border: 1px solid #ddd;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .comment {
            border: 1px solid #ddd;
            padding: 10px;
            margin: 10px 0;
        }
        .unsafe {
            background: #ffe6e6;
            border-color: red;
        }
        .safe {
            background: #e6ffe6;
            border-color: green;
        }
        .info {
            background: #e6f3ff;
            padding: 15px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>XSS Demo - Comment System</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>Your Name:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Your Comment:</label>
            <textarea name="comment" required></textarea>
        </div>
        <button type="submit">Post Comment</button>
        <a href="?clear=1" style="margin-left: 10px;">Clear All Comments</a>
    </form>

    <div class="info">
        <h3>Try these XSS attacks:</h3>
        <p><strong>Name:</strong> &lt;script&gt;alert('XSS')&lt;/script&gt;</p>
        <p><strong>Comment:</strong> &lt;img src=x onerror=alert('Hacked')&gt;</p>
        <p>See how the unsafe version executes the script!</p>
    </div>

    <h2>Unsafe Display (Vulnerable to XSS)</h2>
    <?php foreach ($_SESSION['comments'] as $comment): ?>
        <div class="comment unsafe">
            <strong>Name:</strong> <?php echo $comment['name']; ?><br>
            <strong>Comment:</strong> <?php echo $comment['comment']; ?><br>
            <small>Posted: <?php echo $comment['time']; ?></small>
        </div>
    <?php endforeach; ?>

    <h2>Safe Display (XSS Protected)</h2>
    <?php foreach ($_SESSION['comments'] as $comment): ?>
        <div class="comment safe">
            <strong>Name:</strong> <?php echo htmlspecialchars($comment['name']); ?><br>
            <strong>Comment:</strong> <?php echo htmlspecialchars($comment['comment']); ?><br>
            <small>Posted: <?php echo htmlspecialchars($comment['time']); ?></small>
        </div>
    <?php endforeach; ?>
</body>
</html>