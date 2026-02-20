<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$db = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get Overall Leaderboard
$leaderboard = $db->query("SELECT username, xp, level FROM users ORDER BY xp DESC LIMIT 10")->fetchAll();

// Get User's Badges
$stmt = $db->prepare("SELECT b.* FROM badges b JOIN user_badges ub ON b.id = ub.badge_id WHERE ub.user_id = ?");
$stmt->execute([$user_id]);
$my_badges = $stmt->fetchAll();

// Get Available Badges
$all_badges = $db->query("SELECT * FROM badges")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leaderboard & Achievements - StudyMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">StudyMax</a>
        </div>
    </nav>

    <div class="container my-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark"><i class="bi bi-trophy me-2"></i>Global Leaderboard</div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Student</th>
                                    <th>Level</th>
                                    <th>XP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leaderboard as $index => $row): ?>
                                <tr class="<?php echo ($row['username'] === $_SESSION['username']) ? 'table-primary' : ''; ?>">
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo $row['level']; ?></td>
                                    <td><?php echo $row['xp']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-success text-white"><i class="bi bi-patch-check me-2"></i>Your Achievements</div>
                    <div class="card-body">
                        <div class="row row-cols-2 row-cols-md-4 g-3">
                            <?php if (empty($my_badges)): ?>
                                <p class="text-muted">Keep studying to earn badges!</p>
                            <?php endif; ?>
                            <?php foreach ($my_badges as $badge): ?>
                            <div class="col text-center">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-stars text-warning fs-1"></i>
                                    <h6><?php echo $badge['badge_name']; ?></h6>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">All Badges</div>
                    <div class="card-body">
                        <?php foreach ($all_badges as $badge): ?>
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-lock-fill text-muted me-3"></i>
                            <div>
                                <div class="fw-bold"><?php echo $badge['badge_name']; ?></div>
                                <small class="text-muted">Requires <?php echo $badge['xp_required']; ?> XP</small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
