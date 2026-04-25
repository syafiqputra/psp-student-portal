<?php
session_start();
include_once "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Redirect admin
if ($_SESSION['isAdmin'] == 1) {
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch user (include profile_pic)
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">

        <!-- PROFILE PIC / AVATAR -->
        <div class="text-center mb-3">
            <?php if (!empty($user['profile_pic']) && file_exists("uploads/" . $user['profile_pic'])): ?>

                <!-- REAL IMAGE -->
                <img src="uploads/<?= $user['profile_pic'] ?>" width="100" height="100"
                     style="border-radius:50%; object-fit:cover;">

            <?php else: ?>

                <!-- WORD STYLE AVATAR -->
                <div style="
                    width:100px;
                    height:100px;
                    border-radius:50%;
                    background-color:#0d6efd;
                    color:white;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-weight:bold;
                    font-size:32px;
                    margin:auto;
                    text-transform:uppercase;
                ">
                    <?= strtoupper(substr($user['username'], 0, 1)) ?>
                </div>

            <?php endif; ?>
        </div>

        <h3 class="mb-3 text-center">
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!
        </h3>

        <div class="table-responsive">
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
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

        <div class="text-center">
            <a href="edit-profile-user.php" class="btn btn-primary">Edit Profile</a>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>