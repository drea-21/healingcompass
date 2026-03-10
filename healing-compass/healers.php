<?php
session_start();
require_once 'config/database.php';

// Fetch healers
try {
    $stmt = $pdo->query("SELECT * FROM healers JOIN users ON healers.user_id = users.id");
    $healers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $healers = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healer Directory | Healing Compass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary border-opacity-25 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-compass-fill me-2 text-success"></i> HEALING COMPASS</a>
            <div class="ms-auto">
                <a href="map.php" class="btn btn-outline-success btn-sm"><i class="bi bi-map me-1"></i> Interactive Map</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-md-8">
                <h2 class="fw-bold mb-3">Our Traditional Healers</h2>
                <p class="text-muted">Verified practitioners specializing in various traditional herbal remedies across the region.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="input-group">
                    <span class="input-group-text bg-black border-secondary text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Search specialization or location...">
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php if (empty($healers)): ?>
                <!-- Sample Healers if DB is empty -->
                <div class="col-md-4">
                    <div class="plant-card p-0 h-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=300&fit=crop" class="w-100" alt="Healer">
                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Mzee Juma</h5>
                            <p class="text-success small mb-3">Bone Health & Joint Specialist</p>
                            <div class="d-flex align-items-center text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill me-2"></i> Nairobi Central
                            </div>
                            <p class="text-muted small">Specializes in ancient Nilotic herbal bone-setting techniques and anti-inflammatory teas.</p>
                            <a href="booking.php?healer_id=1" class="btn btn-premium btn-sm w-100">Book Appointment</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="plant-card p-0 h-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=300&fit=crop" class="w-100" alt="Healer">
                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Mama Rehema</h5>
                            <p class="text-success small mb-3">Maternal Health Specialist</p>
                            <div class="d-flex align-items-center text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill me-2"></i> Mombasa Old Town
                            </div>
                            <p class="text-muted small">Expert in traditional postpartum recovery herbs and prenatal nutrition counseling.</p>
                            <a href="booking.php?healer_id=2" class="btn btn-premium btn-sm w-100">Book Appointment</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="plant-card p-0 h-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop" class="w-100" alt="Healer">
                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Dr. Sifuna</h5>
                            <p class="text-success small mb-3">General Immunity & Wellness</p>
                            <div class="d-flex align-items-center text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill me-2"></i> Eldoret West
                            </div>
                            <p class="text-muted small">Known for potent immune-boosting concoctions made from highland indigenous forest barks.</p>
                            <a href="booking.php?healer_id=3" class="btn btn-premium btn-sm w-100">Book Appointment</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($healers as $healer): ?>
                    <div class="col-md-4">
                        <div class="plant-card p-0 h-100 overflow-hidden">
                            <img src="<?= htmlspecialchars($healer['profile_picture'] ?? 'assets/images/placeholder-healer.jpg') ?>" class="w-100" alt="Healer">
                            <div class="p-4">
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($healer['full_name']) ?></h5>
                                <p class="text-success small mb-3"><?= htmlspecialchars($healer['specialization']) ?></p>
                                <div class="d-flex align-items-center text-muted small mb-3">
                                    <i class="bi bi-geo-alt-fill me-2"></i> <?= htmlspecialchars($healer['location_name']) ?>
                                </div>
                                <p class="text-muted small"><?= htmlspecialchars($healer['description']) ?></p>
                                <a href="booking.php?healer_id=<?= $healer['id'] ?>" class="btn btn-premium btn-sm w-100">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
