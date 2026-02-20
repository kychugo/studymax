<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$topic = $_POST['topic'] ?? '';
$subject_id = $_POST['subject_id'] ?? '';
$subject_name = $_POST['subject_name'] ?? '';

if ($topic && $subject_id) {
    $prompt = "Generate 3 multiple-choice questions for the HKDSE $subject_name subject on the topic: $topic.
    Return the response ONLY as a JSON array of objects. Each object should have:
    'question': the question text,
    'options': an array of 4 strings,
    'correct': index of the correct option (0-3),
    'explanation': a brief explanation of why that answer is correct.
    Respond in the language that matches the topic provided (English or Traditional Chinese).";

    $messages = [
        ['role' => 'system', 'content' => "You are a HKDSE question generator. Output valid JSON only."],
        ['role' => 'user', 'content' => $prompt]
    ];

    $response = callAI($messages, 0.3); // Lower temperature for more structured output

    if (isset($response['choices'][0]['message']['content'])) {
        $content = $response['choices'][0]['message']['content'];
        // Strip potential markdown code blocks
        $content = preg_replace('/^```json\s*|\s*```$/i', '', trim($content));
        $questions = json_decode($content, true);

        if ($questions) {
            echo json_encode(['questions' => $questions]);
        } else {
            echo json_encode(['error' => 'Failed to parse AI JSON', 'raw' => $content]);
        }
    } else {
        echo json_encode(['error' => 'AI Error']);
    }
} else {
    echo json_encode(['error' => 'Missing data']);
}
?>
