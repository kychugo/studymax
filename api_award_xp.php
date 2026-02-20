<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$xp = intval($_POST['xp'] ?? 0);
$user_id = $_SESSION['user_id'];

// Basic validation: max 50 XP per call to prevent abuse
if ($xp > 0 && $xp <= 50) {
    $newLevel = addXP($user_id, $xp);
    echo json_encode(['success' => true, 'new_xp' => $xp, 'new_level' => $newLevel]);
} else {
    echo json_encode(['error' => 'Invalid XP']);
}
?>
