<?php
require_once 'classes/Database.php';
require_once 'classes/Employee.php';

$db = new Database();
$employee = new Employee($db->getConnection());

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = $_GET['id'];
$emp = $employee->getById($id);
if (!$emp) {
    header('Location: index.php');
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'gender' => $_POST['gender'],
        'position' => $_POST['position'],
        'email' => $_POST['email'],
        'section' => $_POST['section']
    ];
    if ($employee->update($id, $data)) {
        header('Location: index.php');
        exit;
    } else {
        $message = 'Error updating employee.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Employee</h2>
    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($emp['first_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($emp['last_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?= $emp['gender']=='Male'?'selected':'' ?>>Male</option>
                <option value="Female" <?= $emp['gender']=='Female'?'selected':'' ?>>Female</option>
                <option value="Other" <?= $emp['gender']=='Other'?'selected':'' ?>>Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Position</label>
            <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($emp['position']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($emp['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Section</label>
            <input type="text" name="section" class="form-control" value="<?= htmlspecialchars($emp['section']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Employee</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>