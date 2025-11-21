<?php
$calc_result = '';
$file_result = '';

// Calculator handling
if (isset($_POST['calculate'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];
    
    try {
        switch ($operation) {
            case 'add':
                $result = $num1 + $num2;
                $calc_result = "Result: $num1 + $num2 = $result";
                break;
            case 'subtract':
                $result = $num1 - $num2;
                $calc_result = "Result: $num1 - $num2 = $result";
                break;
            case 'multiply':
                $result = $num1 * $num2;
                $calc_result = "Result: $num1 × $num2 = $result";
                break;
            case 'divide':
                if ($num2 == 0) {
                    throw new Exception("Cannot divide by zero!");
                }
                $result = $num1 / $num2;
                $calc_result = "Result: $num1 ÷ $num2 = $result";
                break;
            default:
                throw new Exception("Invalid operation");
        }
    } catch (Exception $e) {
        $calc_result = "Error: " . $e->getMessage();
    }
}

// File reader handling
if (isset($_POST['readfile'])) {
    $filename = $_POST['filename'];
    
    try {
        if (!file_exists($filename)) {
            throw new Exception("File '$filename' not found!");
        }
        
        $content = file_get_contents($filename);
        if ($content === false) {
            throw new Exception("Could not read file!");
        }
        
        $file_result = "<h4>File content:</h4><pre>" . htmlspecialchars($content) . "</pre>";
    } catch (Exception $e) {
        $file_result = "Error: " . $e->getMessage();
    }
}

// Create test file if it doesn't exist
if (!file_exists('test.txt')) {
    file_put_contents('test.txt', "This is a test file.\nIt contains sample text.\nYou can edit this file.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exception Handling Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .calculator, .file-reader {
            border: 1px solid #ddd;
            padding: 20px;
            margin: 20px 0;
        }
        .form-group {
            margin: 10px 0;
        }
        label {
            display: inline-block;
            width: 100px;
        }
        input, select {
            padding: 5px;
        }
        button {
            padding: 8px 15px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .success {
            color: green;
            padding: 10px;
            background: #e6ffe6;
        }
        .error {
            color: red;
            padding: 10px;
            background: #ffe6e6;
        }
    </style>
</head>
<body>
    <h1>Exception Handling Demo</h1>

    <div class="calculator">
        <h2>Simple Calculator</h2>
        <form method="POST">
            <div class="form-group">
                <label>Number 1:</label>
                <input type="number" name="num1" value="<?php echo $_POST['num1'] ?? 10; ?>" required>
            </div>
            <div class="form-group">
                <label>Operation:</label>
                <select name="operation" required>
                    <option value="add" <?php echo ($_POST['operation'] ?? '') == 'add' ? 'selected' : ''; ?>>+ Add</option>
                    <option value="subtract" <?php echo ($_POST['operation'] ?? '') == 'subtract' ? 'selected' : ''; ?>>- Subtract</option>
                    <option value="multiply" <?php echo ($_POST['operation'] ?? '') == 'multiply' ? 'selected' : ''; ?>>× Multiply</option>
                    <option value="divide" <?php echo ($_POST['operation'] ?? '') == 'divide' ? 'selected' : ''; ?>>÷ Divide</option>
                </select>
            </div>
            <div class="form-group">
                <label>Number 2:</label>
                <input type="number" name="num2" value="<?php echo $_POST['num2'] ?? 2; ?>" required>
            </div>
            <button type="submit" name="calculate">Calculate</button>
            <button type="submit" name="calculate" onclick="document.querySelector('[name=num2]').value=0">Test Division by Zero</button>
        </form>

        <?php if ($calc_result): ?>
            <div class="<?php echo strpos($calc_result, 'Error:') === false ? 'success' : 'error'; ?>">
                <?php echo $calc_result; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="file-reader">
        <h2>File Reader</h2>
        <form method="POST">
            <div class="form-group">
                <label>Filename:</label>
                <input type="text" name="filename" value="<?php echo $_POST['filename'] ?? 'test.txt'; ?>" style="width: 300px;" required>
            </div>
            <button type="submit" name="readfile">Read File</button>
            <button type="submit" name="readfile" onclick="document.querySelector('[name=filename]').value='nonexistent.txt'">Test File Not Found</button>
        </form>

        <?php if ($file_result): ?>
            <div class="<?php echo strpos($file_result, 'Error:') === false ? 'success' : 'error'; ?>">
                <?php echo $file_result; ?>
            </div>
        <?php endif; ?>

        <p><strong>Available files:</strong> test.txt, lab1-api-get.php, lab2-api-post.php, etc.</p>
    </div>
</body>
</html>