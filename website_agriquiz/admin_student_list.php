<?php
session_start();
require "db_conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email ='" . $email . "' AND password ='" . $password . "'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
    if ($row['role'] == 'admin') {
        $_SESSION['email'] = $email;
    }
    if ($row['role'] == 'user') {
        $_SESSION['email'] = $email;
        header("Location: review_quiz.php");
    } else {
        echo "Invalid email or password!";
    }
}

$add_success = '';
$add_error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $username = trim($_POST['new_username']);
    $email    = trim($_POST['new_email']);
    $password = $_POST['new_password'];
    if (empty($username) || empty($email) || empty($password)) {
        $add_error = "All fields are required.";
    } else {
        $check_sql = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'";
        $check_res = mysqli_query($conn, $check_sql);
        if (mysqli_num_rows($check_res) > 0) {
            $add_error = "A user with that email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins_sql = "INSERT INTO users (username, email, password, role) VALUES (
                '" . mysqli_real_escape_string($conn, $username) . "',
                '" . mysqli_real_escape_string($conn, $email) . "',
                '" . mysqli_real_escape_string($conn, $hashed) . "',
                'user'
            )";
            if (mysqli_query($conn, $ins_sql)) {
                $add_success = "Student account created successfully!";
            } else {
                $add_error = "Database error: " . htmlspecialchars(mysqli_error($conn));
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List — AgriQuiz</title>
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin_student_list.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-seedling"></i></div>
        <h4>AgriQuiz</h4>
    </div>
    <nav>
        <a href="admin_dashboard.php"><i class="fas fa-home"></i> Home</a>
        <a href="admin_student_list.php" class="active"><i class="fas fa-users"></i> Student List</a>
        <a href="admin_preboard_records.php"><i class="fas fa-clipboard-check"></i> Preboard Records</a>
        <a href="review_quiz_adminside.php"><i class="fas fa-book"></i> Review &amp; Quiz</a>
        <a href="admin_analytics.php"><i class="fas fa-chart-line"></i> Performance</a>
    </nav>
</div>

<div class="topbar">
    <div class="topbar-left">
        <button class="btn-hamburger" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-title"><i class="fas fa-users"></i> Student List</div>
    </div>
    <div class="topbar-right">
        <a href="profile.php" class="btn-profile"><i class="fas fa-user-circle"></i><span class="btn-label"> Profile</span></a>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i><span class="btn-label"> Logout</span></a>
    </div>
</div>

<div class="content">
    <div class="page-header">
        <h2><i class="fas fa-users" style="margin-right:8px"></i>Students List</h2>
        <p>Manage and add new students to the AgriQuiz platform.</p>
    </div>

    <?php if ($add_success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($add_success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if ($add_error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($add_error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-header-left">
                <i class="fas fa-table"></i>
                <span>All Students</span>
                <span class="record-count" id="recordCount">Loading...</span>
            </div>
            <div class="table-card-header-right">
                <button class="btn-add-student" id="openAddModal">
                    <i class="fas fa-user-plus"></i><span class="btn-label"> Add Student</span>
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <?php
            $sql = "SELECT * FROM users WHERE role='user'";
            if ($result = mysqli_query($conn, $sql)) {
                if (mysqli_num_rows($result) > 0) {
                    $count = mysqli_num_rows($result);
            ?>
            <script>document.getElementById('recordCount').textContent = '<?= $count ?> record<?= $count !== 1 ? "s" : "" ?>';</script>
            <table class="students-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Password</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td>
                            <div class="student-cell">
                                <div class="avatar"><?= strtoupper(substr($row['username'] ?? 'U', 0, 1)) ?></div>
                                <span><?= htmlspecialchars($row['username'] ?? '') ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                        <td><span style="color:var(--text-muted);font-size:12px">••••••••</span></td>
                        <td class="d-flex justify-content-center align-items-center gap-2">
                            <a href="admin_edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-primary btn-sm d-flex align-items-center justify-content-center rounded" title="Edit"><i class="fas fa-edit"></i></a>
                            <a href="admin_delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm d-flex align-items-center justify-content-center rounded" onclick="return confirm('Are you sure?')" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php
                    mysqli_free_result($result);
                } else {
                    echo '<div class="empty-state"><i class="fas fa-users-slash"></i><p>No student records found.</p></div>';
                }
            } else {
                echo '<div class="error-message">Oops! ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
            }
            mysqli_close($conn);
            ?>
        </div>
    </div>
</div>

<!-- ADD STUDENT MODAL -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentLabel">
                    <i class="fas fa-user-plus me-2"></i>Add New Student
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="add_student" value="1">
                <div class="modal-body">
                    <?php if ($add_error): ?>
                    <div class="alert alert-danger alert-sm">
                        <i class="fas fa-exclamation-circle me-1"></i><?= htmlspecialchars($add_error) ?>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label" for="new_username"><i class="fas fa-user me-1" style="color:var(--green-primary)"></i>Username</label>
                        <input type="text" class="form-control" id="new_username" name="new_username" placeholder="e.g. juan_dela_cruz" value="<?= htmlspecialchars($_POST['new_username'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_email"><i class="fas fa-envelope me-1" style="color:var(--green-primary)"></i>Email Address</label>
                        <input type="email" class="form-control" id="new_email" name="new_email" placeholder="e.g. juan@example.com" value="<?= htmlspecialchars($_POST['new_email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_password"><i class="fas fa-lock me-1" style="color:var(--green-primary)"></i>Password</label>
                        <div class="password-wrap">
                            <input type="password" class="form-control " id="new_password" name="new_password" placeholder="Enter a strong password" required minlength="6">
                            <button type="button" class="toggle-pw" onclick="togglePassword()" title="Show/hide password">
                                <i class="fas fa-eye" id="pwIcon"></i>
                            </button>
                        </div>
                        <div class="form-text" style="font-size:12px;color:var(--text-muted);margin-top:4px">Minimum 6 characters.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="asset/js/bootstrap.min.js" onerror="
  var s=document.createElement('script');
  s.src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js';
  document.head.appendChild(s);
"></script>
<script>
// ── Sidebar toggle ──
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
const toggle  = document.getElementById('sidebarToggle');

function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('active'); }
function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); }
function toggleSidebar(){ sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); }

toggle.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', closeSidebar);
sidebar.querySelectorAll('nav a').forEach(link => {
    link.addEventListener('click', () => { if (window.innerWidth < 768) closeSidebar(); });
});

// ── Add Student Modal ──
const openBtn = document.getElementById('openAddModal');
const modalEl = document.getElementById('addStudentModal');

function openModal() {
    if (typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(modalEl).show();
    }
}
function closeModal() {
    bootstrap.Modal.getInstance(modalEl)?.hide();
}

if (openBtn) openBtn.addEventListener('click', openModal);
<?php if ($add_error): ?>openModal();<?php endif; ?>

function togglePassword() {
    const pw   = document.getElementById('new_password');
    const icon = document.getElementById('pwIcon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        pw.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>