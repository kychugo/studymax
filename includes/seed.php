<?php
require_once 'config.php';
require_once 'functions.php';

// Only allow seeding if the database is empty or via a specific trigger
$db = getDBConnection();
$count = $db->query("SELECT COUNT(*) FROM roles")->fetchColumn();
if ($count > 0 && !isset($_GET['force'])) {
    die("Database already seeded.");
}

// Seed Badges
$badges = [
    ['Early Bird', 'Join StudyMax', 0],
    ['Math Whiz', 'Earn 500 XP in Mathematics', 500],
    ['AI Explorer', 'Use the AI Chatbot 10 times', 100],
    ['High Achiever', 'Reach Level 10', 1000]
];

foreach ($badges as $badge) {
    $stmt = $db->prepare("INSERT INTO badges (badge_name, badge_description, xp_required) VALUES (?, ?, ?)");
    $stmt->execute($badge);
}

// Create Admin User
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $db->prepare("SELECT id FROM roles WHERE role_name = 'admin'");
$stmt->execute();
$role_id = $stmt->fetchColumn();
$db->prepare("INSERT INTO users (username, password, role_id) VALUES ('admin', ?, ?)")->execute([$admin_pass, $role_id]);

echo "Seeding completed!";
?>
