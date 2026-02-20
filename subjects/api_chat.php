<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$message = $_POST['message'] ?? '';
$subject_id = $_POST['subject_id'] ?? '';
$subject_name = $_POST['subject_name'] ?? '';

if ($message && $subject_id) {
    $messages = [
        ['role' => 'system', 'content' => "You are an expert tutor for the HKDSE $subject_name subject. Provide helpful, accurate, and concise explanations in the language the student uses (English or Traditional Chinese). Focus on the HKDSE syllabus."],
        ['role' => 'user', 'content' => $message]
    ];

    $response = callAI($messages);

    if (isset($response['choices'][0]['message']['content'])) {
        $reply = $response['choices'][0]['message']['content'];

        // Save to DB
        $db = getDBConnection();
        $stmt = $db->prepare("INSERT INTO messages (user_id, subject_id, role, content) VALUES (?, ?, 'user', ?)");
        $stmt->execute([$_SESSION['user_id'], $subject_id, $message]);

        $stmt = $db->prepare("INSERT INTO messages (user_id, subject_id, role, content) VALUES (?, ?, 'assistant', ?)");
        $stmt->execute([$_SESSION['user_id'], $subject_id, $reply]);

        echo json_encode(['reply' => $reply]);
    } else {
        echo json_encode(['error' => 'AI Error', 'details' => $response]);
    }
} else {
    echo json_encode(['error' => 'Missing data']);
}
?>
