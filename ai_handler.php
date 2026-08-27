<?php
require 'config.php';

header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$user_query = $input['query'] ?? '';
$history = $input['history'] ?? [];

if (empty($user_query)) {
    echo json_encode(['error' => 'No query provided']);
    exit();
}

// 1. Fetch Context from Timeline (Optimized: Latest topic per subject)
$timeline_context = "Latest Topics per Subject:\n";
$res = $conn->query("
    SELECT t1.subject, t1.tuition_date, t1.description, t1.keywords 
    FROM timeline t1
    INNER JOIN (
        SELECT subject, MAX(tuition_date) as latest_date 
        FROM timeline 
        GROUP BY subject
    ) t2 ON t1.subject = t2.subject AND t1.tuition_date = t2.latest_date
    ORDER BY t1.tuition_date DESC
");
while($row = $res->fetch_assoc()) {
    $timeline_context .= "- [LATEST] In {$row['subject']} (on {$row['tuition_date']}): {$row['description']}. Keywords: {$row['keywords']}\n";
}

// Also add a few previous sessions for general context (limited)
$res_extra = $conn->query("SELECT tuition_date, subject, description FROM timeline ORDER BY tuition_date DESC LIMIT 10");
$timeline_context .= "\nRecent Class History (for other queries):\n";
while($row_e = $res_extra->fetch_assoc()) {
    $timeline_context .= "- {$row_e['tuition_date']} | {$row_e['subject']}: {$row_e['description']}\n";
}

$knowledge_context = "Common FAQs and Knowledge:\n";
$res_k = $conn->query("SELECT question, answer FROM ai_knowledge");
while($row_k = $res_k->fetch_assoc()) {
    $knowledge_context .= "Q: {$row_k['question']} | A: {$row_k['answer']}\n";
}

// 2. Format History for Prompt
$history_text = "CONVERSATION HISTORY:\n";
foreach($history as $msg) {
    $role = ($msg['role'] == 'user') ? "STUDENT" : "BKP AI";
    $history_text .= "$role: {$msg['text']}\n";
}

// 3. Fetch API Key from settings
$api_res = $conn->query("SELECT setting_value FROM settings WHERE setting_key='gemini_api_key'");
$db_api_key = ($api_res && $api_res->num_rows > 0) ? $api_res->fetch_row()[0] : 'YOUR_GEMINI_API_KEY_HERE';

// 4. Construct System Prompt
$system_prompt = "You are 'BKP AI Assistant', a helpful and professional teaching assistant for BKP Sir's Tuition. 
Your goal is to help students with questions about the tuition schedule, subjects covered, and general educational queries.
Always be polite, encouraging, and clear.
When asked about 'latest topics' or 'every paper', make sure to check the context for EVERY distinct subject mentioned (AI, TOC, Microprocessor, Graphics, etc.) and provide the most recent topic for each.
Format your lists using bullet points for readability.

CONVERSATION HISTORY:
$history_text

CONTEXT FROM TUITION LOGS:
$timeline_context

CONTEXT FROM CUSTOM KNOWLEDGE:
$knowledge_context

CURRENT STUDENT QUESTION:
$user_query";

// 5. Send to Gemini API
$api_key = $db_api_key; 

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $api_key;

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $system_prompt]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.7,
        "maxOutputTokens" => 800,
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Fix for XAMPP/Localhost SSL issues
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    if ($api_key == 'YOUR_GEMINI_API_KEY_HERE') {
        echo json_encode(['response' => "Hello! I'm BKP AI. To start chatting, please ask the Admin to add the Gemini API Key in the settings."]);
    } else {
        // Log the error for the admin to see in the browser console
        echo json_encode([
            'error' => 'API Error',
            'debug_info' => $response, // This will show the actual error message from Google
            'http_code' => $http_code
        ]);
    }
    exit();
}

$resp_data = json_decode($response, true);
$bot_response = $resp_data['candidates'][0]['content']['parts'][0]['text'] ?? "I'm sorry, I couldn't process that.";

// 5. Save Interaction (for learning)
$stmt = $conn->prepare("INSERT INTO ai_interactions (user_query, bot_response) VALUES (?, ?)");
$stmt->bind_param("ss", $user_query, $bot_response);
$stmt->execute();
$interaction_id = $conn->insert_id;
$stmt->close();

echo json_encode([
    'response' => $bot_response,
    'interaction_id' => $interaction_id
]);
?>
