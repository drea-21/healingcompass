<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// --- CONFIGURATION ---
define('GEMINI_API_KEY', 'AIzaSyBr-o4q_auOwJ92YuZnrg_Ti9F39UHI53Y'); 
define('USE_MOCK_AI', false); // Activated!

$data = json_decode(file_get_contents('php://input'), true);
$query = $data['query'] ?? '';

if (empty($query)) {
    echo json_encode(['reply' => 'I am here to help. What herbal wisdom are you seeking today?']);
    exit;
}

try {
    // 1. FETCH CONVERSATION HISTORY (Memory)
    // We fetch the last 5 interactions to give the AI "Memory"
    $history = [];
    $userId = $_SESSION['user_id'] ?? null;
    
    // Using simple approach: if user is logged in, use user_id, otherwise no history for guests (unless we add session_id)
    if ($userId) {
        $historyStmt = $pdo->prepare("SELECT query, response FROM ai_logs WHERE user_id = ? AND action_type = 'chatbot' ORDER BY timestamp DESC LIMIT 5");
        $historyStmt->execute([$userId]);
        $logs = array_reverse($historyStmt->fetchAll(PDO::FETCH_ASSOC));
        
        foreach ($logs as $log) {
            $history[] = ['role' => 'user', 'parts' => [['text' => $log['query']]]];
            $history[] = ['role' => 'model', 'parts' => [['text' => $log['response']]]];
        }
    }

    // 2. DATABASE RETRIEVAL (Local Knowledge)
    $stmt = $pdo->prepare("SELECT * FROM plants WHERE plant_name LIKE ? OR illness_treated LIKE ? LIMIT 2");
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm]);
    $localContext = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $contextString = "";
    if ($localContext) {
        $contextString = "LOCAL DATABASE INFO: ";
        foreach ($localContext as $p) {
            $contextString .= "({$p['plant_name']}: treats {$p['illness_treated']}, prep: {$p['preparation_method']}). ";
        }
    }

    // 3. AI GENERATION with Gemini
    $systemInstruction = "You are Aura, the Healing Compass AI. You are an expert in Traditional Medicine. 
                          Context from our database: [$contextString]. 
                          Remember previous parts of this conversation. 
                          If info isn't in context, use your vast knowledge but always advise seeing our healers. 
                          Keep answers concise and helpful.";

    // Format for Gemini API
    $contents = $history;
    // Add current query with system instruction prepended to ensure persona stays
    $currentText = "Context/Instruction: $systemInstruction \n\n User Question: $query";
    $contents[] = ['role' => 'user', 'parts' => [['text' => $currentText]]];

    $reply = callGemini($contents);

    // 4. LOG THE INTERACTION (For future memory)
    $logStmt = $pdo->prepare("INSERT INTO ai_logs (user_id, action_type, query, response) VALUES (?, 'chatbot', ?, ?)");
    $logStmt->execute([$userId, $query, $reply]);

    echo json_encode(['reply' => $reply]);

} catch (Exception $e) {
    echo json_encode(['reply' => "The connection to the ancestors is weak. (Error: " . $e->getMessage() . ")"]);
}

/**
 * Google Gemini API Call
 */
function callGemini($contents) {
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=' . GEMINI_API_KEY;
    
    $data = ['contents' => $contents];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        throw new Exception(curl_error($ch));
    }
    
    $result = json_decode($response, true);
    curl_close($ch);

    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        return $result['candidates'][0]['content']['parts'][0]['text'];
    } else {
        // Handle potential safety blocks or errors
        return "I cannot answer that right now, but a traditional healer might have the wisdom you seek. Error: " . ($result['error']['message'] ?? 'Unknown API response');
    }
}
?>


