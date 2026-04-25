<?php
session_start();
include_once "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// If admin, redirect to admin dashboard
if ($_SESSION['isAdmin'] == 1) {
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch only current user's data
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h3 class="mb-3">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h3>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= $user['isAdmin'] ? 'Admin' : 'User' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <a href="edit-profile-user.php" class="btn btn-primary">Edit Profile</a>
    </div>
</div>

<?php include 'footer.php'; ?>