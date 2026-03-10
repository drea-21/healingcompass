<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Recognition | Healing Compass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-4">
                    <a href="dashboard.php" class="btn btn-outline-light btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
                    <h2 class="fw-bold mb-0">Plant Recognition</h2>
                </div>

                <div class="plant-card p-4 mb-4 text-center">
                    <h5 class="mb-4">Snap or Upload a Photo</h5>
                    
                    <div id="camera-container" class="mb-4 bg-black rounded-4 overflow-hidden position-relative" style="height: 350px; display: none;">
                        <video id="video" width="100%" height="100%" autoplay playsinline></video>
                        <button id="capture-btn" class="btn btn-premium position-absolute bottom-0 start-50 translate-middle-x mb-3">
                            <i class="bi bi-camera-fill me-2"></i> Capture
                        </button>
                    </div>

                    <canvas id="canvas" style="display:none;"></canvas>

                    <div id="upload-container">
                        <div class="mb-4 p-5 border border-2 border-dashed border-secondary rounded-4" id="drop-zone">
                            <i class="bi bi-cloud-upload fs-1 text-muted mb-3 d-block"></i>
                            <p class="text-muted">Drag & Drop or Click to Upload</p>
                            <input type="file" id="file-input" hidden accept="image/*">
                            <button class="btn btn-outline-success" onclick="document.getElementById('file-input').click()">Select Image</button>
                        </div>
                        <button class="btn btn-premium px-5" id="open-camera">
                            <i class="bi bi-camera-fill me-2"></i> Use Camera
                        </button>
                    </div>
                </div>

                <div id="results-container" style="display: none;">
                    <div class="plant-card p-4">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <img id="result-img" src="" class="img-fluid rounded-4 mb-3 mb-md-0">
                            </div>
                            <div class="col-md-8">
                                <div class="badge bg-success mb-2">98% Confidence</div>
                                <h3 id="result-name" class="fw-bold">Identifying...</h3>
                                <p id="result-scientific" class="text-muted italic mb-3"></p>
                                <hr class="border-secondary opacity-25">
                                <div id="result-info">
                                    <h6>Medicinal Uses:</h6>
                                    <p class="small text-muted" id="result-uses"></p>
                                    <h6>Preparation:</h6>
                                    <p class="small text-muted" id="result-prep"></p>
                                </div>
                                <div class="d-flex gap-2 mt-4">
                                    <button class="btn btn-success btn-sm">Save to My Flora</button>
                                    <button class="btn btn-outline-light btn-sm">Find Healers for this</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="loading-spinner" class="text-center py-5" style="display: none;">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-3">Analyzing plant features with AI...</p>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/recognition.js"></script>
</body>
</html>
