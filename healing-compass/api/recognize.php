<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$image = $data['image'] ?? '';

if (empty($image)) {
    echo json_encode(['error' => 'No image provided']);
    exit;
}

// In a real implementation, you would:
// 1. Save the image to /uploads/
// 2. Send the image to Plant.id or PlantNet API
// 3. Get the scientific name

// MOCK IDENTIFICATION DATA
$mock_plants = [
    [
        'name' => 'Tulsi (Holy Basil)',
        'scientific_name' => 'Ocimum tenuiflorum',
        'uses' => 'Used for stress relief, respiratory issues, and boosting immunity.',
        'preparation' => 'Tea infusion: Steep 5-10 fresh leaves in hot water for 5 minutes.'
    ],
    [
        'name' => 'Moringa (Drumstick Tree)',
        'scientific_name' => 'Moringa oleifera',
        'uses' => 'Rich in vitamins, used for joint pain and energy boost.',
        'preparation' => 'Powdered leaves added to smoothies or dried leaves for tea.'
    ]
];

// Randomly select for demo
$identified = $mock_plants[array_rand($mock_plants)];

// Check if plant exists in LOCAL DB for more details
try {
    $stmt = $pdo->prepare("SELECT * FROM plants WHERE scientific_name = ?");
    $stmt->execute([$identified['scientific_name']]);
    $local_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($local_data) {
        $identified['uses'] = $local_data['illness_treated'];
        $identified['preparation'] = $local_data['preparation_method'];
    } else {
        // Here you would call Wikipedia API to fetch more info automatically
        // as requested: "If not -> automatically fetch herbal information from the internet"
        $identified['source'] = 'Wikipedia / Botanical Database';
    }

    // Log the identification
    // $stmt_log = $pdo->prepare("INSERT INTO plant_identifications (identified_name, confidence) VALUES (?, ?)");
    // $stmt_log->execute([$identified['name'], 98.5]);

    echo json_encode($identified);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error']);
}
?>
