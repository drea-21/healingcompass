<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$healer_id = $_GET['healer_id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | Healing Compass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white hero d-flex align-items-center min-vh-100">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="plant-card p-5">
                    <h3 class="fw-bold mb-4">Request Appointment</h3>
                    <p class="text-muted small mb-4">Select your preferred date and time for a consultation. The healer will review and confirm your request.</p>
                    
                    <form action="controllers/BookingController.php" method="POST">
                        <input type="hidden" name="healer_id" value="<?= htmlspecialchars($healer_id) ?>">
                        <div class="mb-3">
                            <label class="form-label">Consultation Date</label>
                            <input type="date" name="date" class="form-control bg-dark text-white border-secondary" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Preferred Time</label>
                            <select name="time" class="form-select bg-dark text-white border-secondary" required>
                                <option value="09:00">09:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="14:00">02:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="16:00">04:00 PM</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Short Description of Ailment (Optional)</label>
                            <textarea name="notes" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-premium w-100 py-3 mb-3">Submit Booking Request</button>
                        <a href="healers.php" class="btn btn-outline-secondary w-100">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
