<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php'; // Uses $pdo and BASE_URL

$id = $_GET['id'] ?? null;
$project = [
    'id' => '',
    'title' => '',
    'description' => '',
    'category' => '',
    'image_url' => ''
];
$page_title = "Add New Project";
$action = "project_form.php";

if ($id) {
    // Fetch existing record with PDO
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($project) {
        $page_title = "Edit Project";
        $action = "project_form.php?id=" . $id;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get text data
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $current_image_url = $_POST['current_image_url']; // Get the old image path
    
    // Start with the current image path as default
    $image_url_to_save = $current_image_url;

    try {
        // --- NEW FILE UPLOAD LOGIC ---
        
        // Check if a new file was uploaded
        if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] == UPLOAD_ERR_OK) {
            $file = $_FILES['project_image'];
            
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = mime_content_type($file['tmp_name']);

            if (in_array($fileType, $allowedTypes)) {
                $uploadDir = '../uploads/projects/'; // A new folder for project images
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Create a unique file name
                $fileName = uniqid() . '-' . basename($file['name']);
                $dbPath = 'uploads/projects/' . $fileName; // Path to store in DB
                $fullUploadPath = '../' . $dbPath;       // Full server path to move file

                if (move_uploaded_file($file['tmp_name'], $fullUploadPath)) {
                    // Successfully uploaded new file, set it as the one to save
                    $image_url_to_save = $dbPath;
                    
                    // If this is an edit and there was an old image, delete it
                    if ($id && !empty($current_image_url) && file_exists('../' . $current_image_url)) {
                        unlink('../' . $current_image_url);
                    }
                } else {
                    throw new Exception("Failed to move uploaded file. Check folder permissions.");
                }
            } else {
                throw new Exception("Invalid file type. Only JPG, PNG, and GIF are allowed.");
            }
        }
        // --- END FILE UPLOAD LOGIC ---
        
        // Now, run the database query using $image_url_to_save
        if ($id) {
            // Update
            $sql = "UPDATE projects SET title = ?, description = ?, category = ?, image_url = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $category, $image_url_to_save, $id]);
        } else {
            // Insert
            $sql = "INSERT INTO projects (title, description, category, image_url) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $category, $image_url_to_save]);
        }
        
        header("Location: manage_projects.php");
        exit;

    } catch (Exception $e) { // Catch any errors from file upload or DB
        $error = "Error: " . $e->getMessage();
    }
}
$pdo = null; // Close connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fc; }
        .container { padding-top: 2rem; max-width: 800px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $page_title; ?></h1>
            <a href="manage_projects.php" class="btn btn-secondary">Back to Projects</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <form action="<?php echo $action; ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                    </div>
                     <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($project['category']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="project_image" class="form-label">Project Image</label>
                        <input type="file" class="form-control" id="project_image" name="project_image" accept="image/png, image/jpeg, image/gif">
                        
                        <input type="hidden" name="current_image_url" value="<?php echo htmlspecialchars($project['image_url']); ?>">
                        
                        <?php if (!empty($project['image_url'])): ?>
                            <div class="mt-2">
                                <small class="text-muted">Current Image:</small><br>
                                <img src="<?php echo BASE_URL . '/' . htmlspecialchars($project['image_url']); ?>" alt="Current Project Image" style="max-height: 100px; border-radius: 5px; background: #eee;">
                            </div>
                        <?php endif; ?>
                        <small class="form-text text-muted">Upload a new image (JPG, PNG, GIF). If left blank, the current image will be kept.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($project['description']); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Project</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>