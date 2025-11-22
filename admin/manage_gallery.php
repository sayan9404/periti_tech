<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php'); // Assuming login.php is in the same folder
    exit;
}
require_once '../config.php'; // Uses $pdo and BASE_URL


$message = '';
$message_type = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['galleryFile'])) {
    if (isset($_FILES['galleryFile']) && $_FILES['galleryFile']['error'] == UPLOAD_ERR_OK) {
        
        $uploadDir = '../uploads/gallery/'; // Adjusted path
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $file = $_FILES['galleryFile'];
        $title = isset($_POST['title']) ? trim($_POST['title']) : null;
        $fileType = $file['type'];

        // Allowed types
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm'];

        if (in_array($fileType, $allowedTypes)) {
            // Create unique name
            $fileName = uniqid() . '-' . basename($file['name']);
            $dbPath = 'uploads/gallery/' . $fileName; // Relative path for DB

            if (move_uploaded_file($file['tmp_name'], '../' . $dbPath)) {
                // Insert into database
                $stmt = $pdo->prepare("INSERT INTO gallery (file_name, file_path, file_type, title) VALUES (?, ?, ?, ?)");
                $stmt->execute([$fileName, $dbPath, $fileType, $title]);
                $message = 'File uploaded successfully!';
                $message_type = 'success';
            } else {
                $message = 'Failed to move uploaded file.';
                $message_type = 'danger';
            }
        } else {
            $message = 'Invalid file type. Allowed: JPG, PNG, GIF, MP4, WebM.';
            $message_type = 'danger';
        }
    } else {
        $message = 'No file uploaded or an error occurred.';
        $message_type = 'danger';
    }
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = $_POST['item_id'];
    
    // Get file path to delete from server
    $stmt = $pdo->prepare("SELECT file_path FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();

    if ($item) {
        if (file_exists('../' . $item['file_path'])) {
            unlink('../' . $item['file_path']); // Delete the file
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Item deleted successfully!';
        $message_type = 'success';
    }
}

// Fetch all gallery items
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
$galleryItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        
        /* Style from manage_projects.php for image/video thumbnails */
        .project-img-thumb { 
            width: 100px; 
            height: 60px; 
            object-fit: cover; 
            border-radius: 0.375rem; 
            background: #eee; 
        }

        .video-thumb {
            width: 100px; 
            height: 60px; 
            border-radius: 0.375rem; 
            background: #212529; /* Dark background for video icon */
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .table-responsive {
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .action-buttons {
            min-width: 90px;
        }
        
        .navbar-brand {
            font-weight: 600;
        }

        /* Style for the preview image/video inside the modal */
        .upload-preview {
            width: 100%;
            max-height: 250px; /* Increased height for modal */
            object-fit: contain;
            margin-top: 15px;
            border-radius: 5px;
            display: none;
            background: #f1f1f1;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand text-primary" href="#">
                <i class="fas fa-images me-2"></i>Gallery Management
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>
                    
                     <li class="nav-item">
                        <a class="nav-link active" href="manage_gallery.php">
                            <i class="fas fa-images me-1"></i> Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Are you sure you want to logout?')">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 fw-bold mb-0">Manage Gallery</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-plus me-2"></i>Add New Item
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-semibold">
                    All Gallery Items (<?php echo count($galleryItems); ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-4">Preview</th>
                                <th scope="col">Title</th>
                                <th scope="col">File Type</th>
                                <th scope="col">Uploaded At</th>
                                <th scope="col" class="text-center action-buttons">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($galleryItems)): ?>
                                <tr>
                                    <td colspan="5" class="text-center p-4">
                                        <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">No gallery items found. Upload one to get started!</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($galleryItems as $item): ?>
                                <tr>
                                    <td class="px-4">
                                        <?php if (strpos($item['file_type'], 'image/') === 0): ?>
                                            <img src="../<?php echo htmlspecialchars($item['file_path']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                 class="project-img-thumb shadow-sm">
                                        <?php elseif (strpos($item['file_type'], 'video/') === 0): ?>
                                            <div class="video-thumb shadow-sm" title="Video File">
                                                <i class="fas fa-video fa-lg"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-medium">
                                        <?php echo htmlspecialchars($item['title'] ? $item['title'] : 'N/A'); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-25 text-secondary-emphasis">
                                            <?php echo htmlspecialchars($item['file_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($item['uploaded_at'])); ?>
                                    </td>
                                    <td class="text-center action-buttons">
                                        <form action="manage_gallery.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');" class="d-inline">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete Item">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="manage_gallery.php" method="POST" enctype="multipart/form-data" id="uploadForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadModalLabel">Upload New Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="galleryTitle" class="form-label">Title (Optional)</label>
                            <input type="text" class="form-control" id="galleryTitle" 
                                   name="title" placeholder="e.g., Site Inspection">
                        </div>
                        <div class="mb-3">
                            <label for="galleryFileUpload" class="form-label">Image or Video File</label>
                            <input type="file" class="form-control" id="galleryFileUpload" 
                                   name="galleryFile"
                                   accept="image/jpeg, image/png, image/gif, video/mp4, video/webm" required>
                            <div class="form-text">Accepted formats: JPG, PNG, GIF, MP4, WebM. Max size: 10MB.</div>
                            
                            <img id="previewImage" class="upload-preview" alt="Preview">
                            <video id="previewVideo" class="upload-preview" controls style="display:none;"></video>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" style="background-color: #78ABA8; border: none;">
                            <i class="fas fa-upload me-2"></i>Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <script>
        // File upload preview
        document.getElementById('galleryFileUpload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            const previewImage = document.getElementById('previewImage');
            const previewVideo = document.getElementById('previewVideo');
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';
                    previewVideo.style.display = 'none';
                    previewVideo.src = ''; // Clear video source
                };
                reader.readAsDataURL(file);
            } else if (file.type.startsWith('video/')) {
                previewVideo.src = URL.createObjectURL(file);
                previewVideo.style.display = 'block';
                previewImage.style.display = 'none';
                previewImage.src = ''; // Clear image source
            } else {
                 // Hide both if file type is not recognized
                 previewImage.style.display = 'none';
                 previewVideo.style.display = 'none';
            }
        });

        // Form validation
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('galleryFileUpload');
            const file = fileInput.files[0];
            
            if (file && file.size > 10 * 1024 * 1024) { // 10MB limit
                e.preventDefault();
                alert('File size exceeds 10MB limit. Please choose a smaller file.');
            }
        });

        // Clear preview when modal is closed
        const uploadModal = document.getElementById('uploadModal');
        uploadModal.addEventListener('hidden.bs.modal', function (event) {
            document.getElementById('previewImage').style.display = 'none';
            document.getElementById('previewImage').src = '';
            document.getElementById('previewVideo').style.display = 'none';
            document.getElementById('previewVideo').src = '';
            document.getElementById('uploadForm').reset(); // Reset the form fields
        });
    </script>
    
    <?php $pdo = null; // Close connection ?>
</body>
</html>