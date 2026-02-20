<?php
require_once 'config.php';

/**
 * Call Zhipu AI (GLM-4.7-Flash) API
 */
function callAI($messages, $temperature = 0.7) {
    $apiKey = ZHIPU_AI_API_KEY;
    $url = ZHIPU_AI_URL;

    $data = [
        'model' => 'glm-4.7-flash',
        'messages' => $messages,
        'temperature' => $temperature,
        'max_tokens' => 4096
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        return ['error' => curl_error($ch)];
    }
    curl_close($ch);

    return json_decode($response, true);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check user role
 */
function hasRole($roleName) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $roleName;
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * HTML Escape Helper
 */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Translation Helper
 */
function __($key) {
    static $lang_data = null;
    if ($lang_data === null) {
        $lang_file = dirname(__FILE__) . '/lang.json';
        $lang_data = json_decode(file_get_contents($lang_file), true);
    }

    $lang = $_SESSION['lang'] ?? 'en';
    return $lang_data[$lang][$key] ?? $key;
}

/**
 * Add XP to user
 */
function addXP($userId, $amount) {
    $db = getDBConnection();
    $stmt = $db->prepare("UPDATE users SET xp = xp + ? WHERE id = ?");
    $stmt->execute([$amount, $userId]);

    // Check for level up (simple logic: level = floor(sqrt(xp/100)) + 1)
    $stmt = $db->prepare("SELECT xp FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $xp = $stmt->fetchColumn();

    $newLevel = floor(sqrt($xp / 100)) + 1;

    $stmt = $db->prepare("UPDATE users SET level = ? WHERE id = ?");
    $stmt->execute([$newLevel, $userId]);

    return $newLevel;
}
?>
