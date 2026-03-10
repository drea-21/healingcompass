<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join | Healing Compass</title>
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

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="auth-card">
                    <div class="text-center mb-5">
                        <div class="mb-3 text-primary fs-1">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h2 class="fw-bold text-heading">Create Account</h2>
                        <p class="text-muted small">Join a community of herbal healers and seekers</p>
                    </div>

                    <form action="controllers/AuthController.php" method="POST">
                        <input type="hidden" name="action" value="register">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="username" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Create Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">I want to join as a:</label>
                            <select name="role" class="form-select form-control" required>
                                <option value="user">General User (Seeking health advice)</option>
                                <option value="healer">Traditional Healer (Offering services)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-blue w-100 py-3 mb-4 shadow-sm">Initialize My Profile</button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted small mb-0">Already registered? <a href="login.php" class="text-primary fw-bold text-decoration-none">Sign In Instead</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
