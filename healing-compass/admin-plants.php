<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch plants
try {
    $stmt = $pdo->query("SELECT * FROM plants ORDER BY created_at DESC");
    $plants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $plants = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Plants | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm mb-2"><i class="bi bi-arrow-left"></i> Dashboard</a>
                <h2 class="fw-bold">Herbal Plant Database</h2>
            </div>
            <button class="btn btn-premium" data-bs-toggle="modal" data-bs-target="#addPlantModal">
                <i class="bi bi-plus-lg me-2"></i> Add New Plant
            </button>
        </div>

        <div class="plant-card p-4">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Plant Name</th>
                            <th>Scientific Name</th>
                            <th>Illness Treated</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plants as $plant): ?>
                        <tr>
                            <td><img src="<?= $plant['plant_image'] ?? 'https://via.placeholder.com/50' ?>" width="40" class="rounded"></td>
                            <td><?= htmlspecialchars($plant['plant_name']) ?></td>
                            <td><i><?= htmlspecialchars($plant['scientific_name']) ?></i></td>
                            <td><?= htmlspecialchars($plant['illness_treated']) ?></td>
                            <td>
                                <span class="badge <?= $plant['is_approved'] ? 'bg-success' : 'bg-warning' ?>">
                                    <?= $plant['is_approved'] ? 'Approved' : 'Pending' ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($plants)): ?>
                            <tr><td colspan="6" class="text-center text-muted">No plants found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for adding plant -->
    <div class="modal fade" id="addPlantModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Add Herbal Plant</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="controllers/PlantController.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Plant Name</label>
                                <input type="text" name="plant_name" class="form-control bg-dark text-white border-secondary" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Scientific Name</label>
                                <input type="text" name="scientific_name" class="form-control bg-dark text-white border-secondary">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Illness Treated</label>
                                <input type="text" name="illness_treated" class="form-control bg-dark text-white border-secondary">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Preparation Method</label>
                                <input type="text" name="preparation_method" class="form-control bg-dark text-white border-secondary">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Plant Image</label>
                                <input type="file" name="plant_image" class="form-control bg-dark text-white border-secondary">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-premium">Save Plant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
