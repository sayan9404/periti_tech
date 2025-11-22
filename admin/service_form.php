<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php'; // Uses $pdo

$id = $_GET['id'] ?? null;
$service = [
    'id' => '',
    'icon' => '',
    'title' => '',
    'description' => '',
    'features' => '["Feature 1", "Feature 2", "Feature 3"]' // Default example
];
$page_title = "Add New Service";
$action = "service_form.php";

if ($id) {
    // Fetch existing record with PDO
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($service) {
        $page_title = "Edit Service";
        $action = "service_form.php?id=" . $id;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $icon = $_POST['icon'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    // Process features list
    $features_array = array_map('trim', explode("\n", str_replace("\r", "", $_POST['features'])));
    $features_json = json_encode(array_filter($features_array)); // array_filter removes empty lines
    
    try {
        if ($id) {
            // Update existing record
            $sql = "UPDATE services SET icon = ?, title = ?, description = ?, features = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$icon, $title, $description, $features_json, $id]);
        } else {
            // Insert new record
            $sql = "INSERT INTO services (icon, title, description, features) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$icon, $title, $description, $features_json]);
        }
        header("Location: manage_services.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Decode features JSON for display in textarea
$features_text = "";
if (!empty($service['features'])) {
    $features_array = json_decode($service['features'], true);
    if (is_array($features_array)) {
        $features_text = implode("\n", $features_array);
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
            <a href="manage_services.php" class="btn btn-secondary">Back to Services</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <form action="<?php echo $action; ?>" method="POST">
                    <div class="mb-3">
                        <label for="icon" class="form-label">Emoji (e.g., 📐 or 🧾)</label>
                        <input type="text" class="form-control" id="icon" name="icon" value="<?php echo htmlspecialchars($service['icon']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($service['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="features" class="form-label">Features (One per line)</label>
                        <textarea class="form-control" id="features" name="features" rows="5"><?php echo htmlspecialchars($features_text); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Service</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>