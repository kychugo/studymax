<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireLogin();
if (!hasRole('teacher')) {
    header('Location: ../dashboard.php');
    exit();
}

$db = getDBConnection();
$teacher_school_id = $_SESSION['school_id'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $db->prepare("SELECT id FROM roles WHERE role_name = 'student'");
    $stmt->execute();
    $role_id = $stmt->fetchColumn();

    $stmt = $db->prepare("INSERT INTO users (username, password, role_id, school_id) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $password, $role_id, $teacher_school_id])) {
        $msg = "Student registered successfully!";
    }
}

$students = $db->prepare("SELECT * FROM users WHERE school_id = ? AND role_id = (SELECT id FROM roles WHERE role_name = 'student')");
$students->execute([$teacher_school_id]);
$students = $students->fetchAll();

$school = $db->prepare("SELECT * FROM schools WHERE id = ?");
$school->execute([$teacher_school_id]);
$school = $school->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - StudyMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">StudyMax Teacher: <?php echo h($school['school_name']); ?></span>
            <a href="../logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    <div class="container">
        <?php if ($msg): ?>
            <div class="alert alert-info"><?php echo h($msg); ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">Register New Student</div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="col-md-5">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add_student" class="btn btn-success w-100">Add Student</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">My Students</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>XP</th>
                            <th>Level</th>
                            <th>Joined At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo h($student['username']); ?></td>
                            <td><?php echo h($student['xp']); ?></td>
                            <td><?php echo h($student['level']); ?></td>
                            <td><?php echo h($student['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
