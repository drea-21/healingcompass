<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healing Compass | Minimal Herbal AI</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Professional White Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-compass-fill me-2 fs-3"></i>
                <span>HEALING COMPASS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="healers.php">Healers</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="register.php" class="btn btn-blue btn-sm">Join Now</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Clean Hero Section -->
    <header class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="mb-3 text-primary fw-bold text-uppercase small tracking-widest">Natural Health Platform</div>
                    <h1 class="display-3 mb-4">Discover the Ancient<br><span class="text-primary">Path to Wellness</span></h1>
                    <p class="lead mb-5 fs-5">Effortlessly identify medicinal plants and consult with the world's most trusted traditional healers using our AI-assisted compass.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="plant-recognition.php" class="btn btn-blue px-4 py-3">
                           <i class="bi bi-camera-fill me-2"></i> Identify Plant
                        </a>
                        <a href="healers.php" class="btn btn-outline-blue px-4 py-3">
                            <i class="bi bi-people-fill me-2"></i> Our Healers
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1517191434949-5e937397b204?auto=format&fit=crop&q=80&w=1000" class="img-fluid rounded-4 shadow-lg border-5 border-white border" alt="Healing Herbs">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Visual Services Grid - Visibility Fixed -->
    <section class="py-5 bg-white" id="services">
        <div class="container py-5">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 mb-3">Professional Services</h2>
                    <p class="text-muted">A minimal and integrated approach to traditional botanical medicine.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="plant-card h-100">
                        <i class="bi bi-robot"></i>
                        <h3>Smart AI Chat</h3>
                        <p>Ask Aura about any ailment or herb. Our AI learns from historic traditional records to provide safe, guided advice.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="plant-card h-100">
                        <i class="bi bi-search"></i>
                        <h3>Plant ID</h3>
                        <p>Quickly identify over 1,000+ medicinal plant species by simply uploading or taking a clear photo.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="plant-card h-100">
                        <i class="bi bi-shield-check"></i>
                        <h3>Verified Experts</h3>
                        <p>We only list healers who have been certified by our traditional boards and background-checked for your safety.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Educational Section -->
    <section class="py-5 bg-light border-top">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1543362906-acfc16c67564?auto=format&fit=crop&q=80&w=800" class="img-fluid rounded-4 shadow-sm" alt="Botanical Documentation">
                </div>
                <div class="col-md-6">
                    <h2 class="display-6 mb-4">Cultivating Traditional Knowledge</h2>
                    <p class="mb-4">Healing Compass is more than an app. It is a digital archive of the world's most effective natural treatments, preserved for the next generation.</p>
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-check2-circle text-primary fs-4 me-3"></i>
                            <span class="fw-bold">1,200+ Documented Species</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check2-circle text-primary fs-4 me-3"></i>
                            <span class="fw-bold">450+ Active Certified Healers</span>
                        </div>
                    </div>
                    <a href="register.php" class="btn btn-blue">Start Your Journey</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Clean Footer -->
    <footer class="py-5 bg-white border-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="fw-bold text-primary mb-3">HEALING COMPASS</h4>
                    <p class="text-muted small">Preserving natural wisdom through modern intelligence.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted small mb-0">&copy; 2026 Healing Compass Platform. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Minimal Floating Chat -->
    <div class="position-fixed bottom-0 end-0 m-4">
        <button class="btn btn-blue rounded-circle p-3 shadow-lg" id="chat-btn">
            <i class="bi bi-chat-fill fs-4"></i>
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>


