<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Healing Compass</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-bg">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card">
                    <div class="text-center mb-5">
                        <div class="mb-3 text-primary fs-1">
                            <i class="bi bi-compass-fill"></i>
                        </div>
                        <h2 class="fw-bold text-heading">Sign In</h2>
                        <p class="text-muted small">Access your herbal wisdom profile</p>
                    </div>

                    <form action="controllers/AuthController.php" method="POST">
                        <input type="hidden" name="action" value="login">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-blue w-100 py-3 mb-4 shadow-sm">Sign In to Platform</button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted small mb-0">New to the platform? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create an Account</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

