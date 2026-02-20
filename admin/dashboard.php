<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireLogin();
if (!hasRole('admin')) {
    header('Location: ../dashboard.php');
    exit();
}

$db = getDBConnection();

// Handle Teacher Registration
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_teacher'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $school_id = $_POST['school_id'];

    $stmt = $db->prepare("SELECT id FROM roles WHERE role_name = 'teacher'");
    $stmt->execute();
    $role_id = $stmt->fetchColumn();

    $stmt = $db->prepare("INSERT INTO users (username, password, role_id, school_id) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $password, $role_id, $school_id])) {
        $msg = "Teacher added successfully!";
    }
}

// Handle School Addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_school'])) {
    $school_name = $_POST['school_name'];
    $school_code = $_POST['school_code'];

    $stmt = $db->prepare("INSERT INTO schools (school_name, school_code) VALUES (?, ?)");
    if ($stmt->execute([$school_name, $school_code])) {
        $msg = "School added successfully!";
    }
}

$schools = $db->query("SELECT * FROM schools")->fetchAll();
$teachers = $db->query("SELECT u.*, s.school_name FROM users u JOIN schools s ON u.school_id = s.id WHERE u.role_id = (SELECT id FROM roles WHERE role_name = 'teacher')")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - StudyMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">StudyMax Admin</span>
            <a href="../logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    <div class="container">
        <?php if ($msg): ?>
            <div class="alert alert-info"><?php echo h($msg); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Add School</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>School Name</label>
                                <input type="text" name="school_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>School Code</label>
                                <input type="text" name="school_code" class="form-control" required>
                            </div>
                            <button type="submit" name="add_school" class="btn btn-primary">Add School</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Add Teacher</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>School</label>
                                <select name="school_id" class="form-control" required>
                                    <?php foreach ($schools as $school): ?>
                                        <option value="<?php echo h($school['id']); ?>"><?php echo h($school['school_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" name="add_teacher" class="btn btn-success">Add Teacher</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Manage Teachers</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>School</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $teacher): ?>
                        <tr>
                            <td><?php echo h($teacher['username']); ?></td>
                            <td><?php echo h($teacher['school_name']); ?></td>
                            <td><button class="btn btn-sm btn-danger">Delete</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
