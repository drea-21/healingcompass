<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Healing Compass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .sidebar-link {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s;
            border-radius: 10px;
            margin-bottom: 5px;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: var(--gradient-primary);
            color: white;
        }
        .sidebar-link i {
            margin-right: 15px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-4">
                <div class="d-flex align-items-center mb-5">
                    <i class="bi bi-compass-fill fs-2 text-success me-2"></i>
                    <span class="fw-bold fs-5">HEALING COMPASS</span>
                </div>
                
                <a href="dashboard.php" class="sidebar-link active">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <?php if ($role === 'admin'): ?>
                    <a href="admin-users.php" class="sidebar-link">
                        <i class="bi bi-people"></i> Manage Users
                    </a>
                    <a href="admin-plants.php" class="sidebar-link">
                        <i class="bi bi-leaf"></i> Manage Plants
                    </a>
                    <a href="admin-logs.php" class="sidebar-link">
                        <i class="bi bi-journal-text"></i> AI Logs
                    </a>
                <?php endif; ?>

                <?php if ($role === 'healer'): ?>
                    <a href="my-appointments.php" class="sidebar-link">
                        <i class="bi bi-calendar-check"></i> Appointments
                    </a>
                    <a href="edit-profile.php" class="sidebar-link">
                        <i class="bi bi-person-badge"></i> Healer Profile
                    </a>
                <?php endif; ?>

                <a href="plant-recognition.php" class="sidebar-link">
                    <i class="bi bi-camera"></i> Plant ID
                </a>
                <a href="map.php" class="sidebar-link">
                    <i class="bi bi-map"></i> Healer Map
                </a>
                <a href="healers.php" class="sidebar-link">
                    <i class="bi bi-search"></i> Find Healers
                </a>

                <div class="mt-5 border-top border-secondary pt-4">
                    <a href="controllers/AuthController.php?action=logout" class="sidebar-link text-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-25">
                    <h1 class="h2">Dashboard <span class="fs-6 text-muted ms-2">Welcome back, <?= htmlspecialchars($username) ?> (<?= ucfirst($role) ?>)</span></h1>
                </div>

                <!-- Stats Cards -->
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="plant-card p-4">
                            <h6 class="text-muted">Total Plants</h6>
                            <h2 class="fw-bold mb-0">124</h2>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> +12 this month</small>
                        </div>
                    </div>
                    <?php if ($role === 'healer'): ?>
                    <div class="col-md-3">
                        <div class="plant-card p-4">
                            <h6 class="text-muted">Pending Bookings</h6>
                            <h2 class="fw-bold mb-0">5</h2>
                            <small class="text-warning">Action required</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-3">
                        <div class="plant-card p-4">
                            <h6 class="text-muted">Verified Healers</h6>
                            <h2 class="fw-bold mb-0">48</h2>
                            <small class="text-muted">In your region</small>
                        </div>
                    </div>
                </div>

                <!-- Main Section -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="plant-card p-4 mb-4">
                            <h5 class="fw-bold mb-4">Quick Actions</h5>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <a href="plant-recognition.php" class="btn btn-premium w-100 py-4 d-flex flex-column align-items-center">
                                        <i class="bi bi-camera fs-1 mb-2"></i>
                                        Identify a Plant
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="map.php" class="btn btn-outline-light w-100 py-4 d-flex flex-column align-items-center">
                                        <i class="bi bi-geo-alt fs-1 mb-2"></i>
                                        Find Nearby Healer
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="plant-card p-4">
                            <h5 class="fw-bold mb-4">Recent Herbal Discoveries</h5>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Plant Name</th>
                                            <th>Usage</th>
                                            <th>Identified On</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recent-plants">
                                        <tr>
                                            <td><div class="d-flex align-items-center"><img src="https://images.unsplash.com/photo-1596131397999-bb013f9eee17?w=100" width="40" height="40" class="rounded me-2"> Aloe Vera</div></td>
                                            <td>Skin Burns, Digestion</td>
                                            <td>2026-03-09</td>
                                            <td><button class="btn btn-sm btn-outline-success">View</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="plant-card p-4 h-100">
                            <h5 class="fw-bold mb-4">AI Assistant (Aura)</h5>
                            <div id="dashboard-chat" class="d-flex flex-column h-100 overflow-hidden" style="max-height: 400px;">
                                <div id="dashboard-chat-messages" class="flex-grow-1 overflow-auto p-3 mb-3">
                                    <div class="bg-success bg-opacity-10 p-2 rounded small mb-2">
                                        Ask me about any herbal remedy or healer!
                                    </div>
                                </div>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Ask Aura...">
                                    <button class="btn btn-success"><i class="bi bi-send"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
