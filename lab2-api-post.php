<?php
if ($_POST) {
    $title = $_POST['title'] ?? '';
    $body = $_POST['body'] ?? '';
    $userId = $_POST['userId'] ?? 1;
    
    // Data to send
    $postData = array(
        'title' => $title,
        'body' => $body,
        'userId' => $userId
    );
    
    // Method 1: Using cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://jsonplaceholder.typicode.com/posts');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $result = json_decode($response, true);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send POST Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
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
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <h1>Send POST Request to API</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" value="Test Post Title" required>
        </div>
        
        <div class="form-group">
            <label>Body:</label>
            <textarea name="body" required>This is the body content of our test post.</textarea>
        </div>
        
        <div class="form-group">
            <label>User ID:</label>
            <input type="number" name="userId" value="1" required>
        </div>
        
        <button type="submit">Send POST Request</button>
    </form>

    <?php if (isset($result)): ?>
        <div class="result">
            <h3>Response from API:</h3>
            <p><strong>Status:</strong> <?php echo $httpCode; ?> OK</p>
            <p><strong>Post ID:</strong> <?php echo $result['id'] ?? 'N/A'; ?></p>
            <p><strong>Title:</strong> <?php echo htmlspecialchars($result['title'] ?? ''); ?></p>
            <p><strong>Body:</strong> <?php echo htmlspecialchars($result['body'] ?? ''); ?></p>
            <p><strong>User ID:</strong> <?php echo $result['userId'] ?? ''; ?></p>
        </div>
    <?php endif; ?>
</body>
</html>