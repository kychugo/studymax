<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$db = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle linking to school
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['link_school'])) {
    $school_code = $_POST['school_code'];
    $stmt = $db->prepare("SELECT id FROM schools WHERE school_code = ?");
    $stmt->execute([$school_code]);
    $school = $stmt->fetch();

    if ($school) {
        $stmt = $db->prepare("UPDATE users SET linked_to_school_id = ? WHERE id = ?");
        $stmt->execute([$school['id'], $user_id]);
        $msg = "Successfully linked to school!";
        $user['linked_to_school_id'] = $school['id'];
    } else {
        $msg = "Invalid school code.";
    }
}

$subjects = $db->query("SELECT * FROM subjects")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - StudyMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .subject-card { transition: transform 0.2s; cursor: pointer; }
        .subject-card:hover { transform: scale(1.05); }
        .xp-bar { height: 20px; border-radius: 10px; background-color: #e9ecef; }
        .xp-progress { height: 100%; border-radius: 10px; background-color: #ffc107; transition: width 0.5s; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">StudyMax</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="set_lang.php?lang=en">EN</a>
                <a class="nav-link me-3" href="set_lang.php?lang=zh">中文</a>
                <span class="nav-link text-white"><?php echo __('welcome'); ?>, <?php echo h($user['username']); ?></span>
                <a class="nav-link" href="logout.php"><?php echo __('logout'); ?></a>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <?php if ($msg): ?>
            <div class="alert alert-info"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card p-3 h-100">
                    <h3><?php echo __('progress'); ?></h3>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-warning text-dark me-2"><?php echo __('level'); ?> <?php echo h($user['level']); ?></span>
                        <div class="xp-bar flex-grow-1">
                            <?php
                                $current_level_xp = ($user['level'] - 1) ** 2 * 100;
                                $next_level_xp = ($user['level']) ** 2 * 100;
                                $progress = ($user['xp'] - $current_level_xp) / ($next_level_xp - $current_level_xp) * 100;
                            ?>
                            <div class="xp-progress" style="width: <?php echo $progress; ?>%"></div>
                        </div>
                        <span class="ms-2"><?php echo h($user['xp']); ?> <?php echo __('xp'); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h4><?php echo __('school_link'); ?></h4>
                    <?php if ($user['school_id'] || $user['linked_to_school_id']): ?>
                        <p class="text-success"><i class="bi bi-check-circle"></i> Linked</p>
                    <?php else: ?>
                        <form method="POST">
                            <div class="input-group">
                                <input type="text" name="school_code" class="form-control" placeholder="Code">
                                <button class="btn btn-outline-secondary" type="submit" name="link_school"><?php echo __('link'); ?></button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h2 class="mb-3"><?php echo __('choose_subject'); ?></h2>
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
            <?php foreach ($subjects as $subject): ?>
            <div class="col">
                <div class="card h-100 subject-card text-center" onclick="location.href='subjects/view.php?code=<?php echo $subject['subject_code']; ?>'">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $subject['subject_name_en']; ?></h5>
                        <p class="card-text text-muted"><?php echo $subject['subject_name_zh']; ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
