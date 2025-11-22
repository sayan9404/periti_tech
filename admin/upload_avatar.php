<?php
session_start();
header('Content-Type: application/json');

// --- Database Connection ---
// !! REPLACE with your actual database connection details !!
$db_host = '127.0.0.1'; // Or 'localhost'
$db_name = 'my_project_db';
$db_user = 'root'; // Your DB username
$db_pass = ''; // Your DB password

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}
// ---------------------------


// Check if user is logged in
if (empty($_SESSION['loggedin']) || empty($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'User not authenticated.']);
    exit;
}

// Check if a file was uploaded
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
    $file = $_FILES['avatar'];
    
    // --- File Validation ---
    $allowed_types = ['image/jpeg', 'image/png'];
    $max_size = 2 * 1024 * 1024; // 2 MB

    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG and PNG are allowed.']);
        exit;
    }

    if ($file['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'File is too large. Maximum size is 2 MB.']);
        exit;
    }

    // --- Process and Move File ---
    $upload_dir = 'uploads/avatars/'; // Make sure this directory exists and is writable
    
    // Ensure the directory exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Create a unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = $_SESSION['username'] . '_' . time() . '.' . $extension;
    $new_filepath = $upload_dir . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $new_filepath)) {
        // --- Update Database ---
        try {
            // **SECURITY NOTE**: It's better to update by user_id if you store it in the session
            // But based on your schema, we'll use 'username'
            $stmt = $pdo->prepare("UPDATE users SET avatar_url = ? WHERE username = ?");
            $stmt->execute([$new_filepath, $_SESSION['username']]);

            // Update the session variable
            $_SESSION['avatar_url'] = $new_filepath;

            // Success!
            echo json_encode(['success' => true, 'new_url' => $new_filepath]);
            exit;

        } catch (PDOException $e) {
            // Database update failed, try to delete the just-uploaded file
            unlink($new_filepath);
            echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $e->getMessage()]);
            exit;
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file. Check directory permissions.']);
        exit;
    }

} else {
    // Handle other upload errors
    $error_message = 'No file uploaded or an error occurred.';
    if (isset($_FILES['avatar'])) {
        $error_message = 'Upload error code: ' . $_FILES['avatar']['error'];
    }
    echo json_encode(['success' => false, 'message' => $error_message]);
    exit;
}
?>