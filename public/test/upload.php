<?php
// Start session
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $debug = [];
    $debug['FILES'] = $_FILES;
    $debug['POST'] = $_POST;
    
    if (isset($_FILES['test_file']) && $_FILES['test_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/test/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['test_file']['name']);
        $uploadPath = $uploadDir . $fileName;
        
        $debug['upload_dir'] = $uploadDir;
        $debug['upload_path'] = $uploadPath;
        $debug['is_dir'] = is_dir($uploadDir);
        $debug['is_writable'] = is_writable($uploadDir);
        
        if (move_uploaded_file($_FILES['test_file']['tmp_name'], $uploadPath)) {
            $debug['success'] = true;
            $debug['file_url'] = '/uploads/test/' . $fileName;
        } else {
            $debug['success'] = false;
            $debug['move_error'] = error_get_last();
        }
    } else {
        $debug['success'] = false;
        $debug['error'] = 'No file uploaded or upload error occurred.';
    }
    
    $_SESSION['debug'] = $debug;
    header('Location: /test/upload.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Test</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <style>
        .debug-info {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-family: monospace;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>File Upload Test</h1>
        
        <?php if (isset($_SESSION['debug'])): ?>
            <div class="debug-info">
                <h3>File Upload Debug Information</h3>
                <pre><?php print_r($_SESSION['debug']); unset($_SESSION['debug']); ?></pre>
            </div>
        <?php endif; ?>
        
        <form action="/test/upload.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="test_file">Test File</label>
                <input type="file" id="test_file" name="test_file" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Upload</button>
            </div>
        </form>
    </div>
</body>
</html>
