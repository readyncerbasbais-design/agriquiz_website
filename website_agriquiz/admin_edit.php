<?php
require 'db_conn.php';
session_start();

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $username = $_POST['username'];
    $email    = $_POST['email'];

    $sql = "UPDATE users SET
            username='$username',
            email='$email'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: admin_student_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <!-- css link -->
    <link rel="stylesheet" href="css/admin_edit.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-avatar">
                <i class="fas fa-user-edit"></i>
            </div>
            <div>
                <h3>Edit Student</h3>
                <p>Update student information below</p>
            </div>
        </div>

        <div class="form-body">
            <div class="id-pill">
                <i class="fas fa-fingerprint"></i> Student ID: <?= htmlspecialchars($id) ?>
            </div>

            <form method="POST">
                <div class="field-group">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username"
                               value="<?= htmlspecialchars($row['username']) ?>"
                               placeholder="Enter username" required>
                    </div>
                </div>

                <div class="field-group">
                    <label>Email Address</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email"
                               value="<?= htmlspecialchars($row['email']) ?>"
                               placeholder="Enter email address" required>
                    </div>
                </div>

                <div class="form-divider"></div>

                <div class="form-actions">
                    <a href="admin_student_list.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" name="update" class="btn-update">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>