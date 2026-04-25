<?php
session_start();
include_once "config.php";

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Admin check
if ($_SESSION['isAdmin'] != 1) {
    header("Location: dashboard.php");
    exit;
}

// DELETE FUNCTION
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND username != ?");
    $stmt->bind_param("is", $delete_id, $_SESSION['username']);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_dashboard.php");
    exit;
}

// FETCH USERS
$result = $conn->query("SELECT * FROM users ORDER BY id ASC");

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">

        <h3 class="mb-3">
            Admin Dashboard - Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!
        </h3>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Profile</th>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $id = 1;
                    $users = $result->fetch_all(MYSQLI_ASSOC);

                    foreach ($users as $data) {

                        $username = $data['username'];
                        $email = $data['email'];
                        $role = $data['isAdmin'];
                        $profile = $data['profile_pic'];

                        $peranan = $role ? "Admin" : "User";

                        // Optional: random colors (nice touch)
                        $colors = ['#0d6efd','#198754','#dc3545','#ffc107','#6f42c1'];
                        $bg = $colors[array_rand($colors)];
                    ?>

                    <tr>

                        <!-- PROFILE -->
                        <td>
                            <?php if (!empty($profile) && file_exists("uploads/" . $profile)): ?>

                                <!-- USER IMAGE -->
                                <img src="uploads/<?= $profile ?>" width="50" height="50"
                                     style="border-radius:50%; object-fit:cover;">

                            <?php else: ?>

                                <!-- WORD STYLE AVATAR -->
                                <div style="
                                    width:50px;
                                    height:50px;
                                    border-radius:50%;
                                    background-color:<?= $bg ?>;
                                    color:white;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-weight:bold;
                                    font-size:18px;
                                    text-transform:uppercase;
                                ">
                                    <?= strtoupper(substr($username, 0, 1)) ?>
                                </div>

                            <?php endif; ?>
                        </td>

                        <td><?= $id ?></td>
                        <td><?= htmlspecialchars($username) ?></td>
                        <td><?= htmlspecialchars($email) ?></td>
                        <td><?= $peranan ?></td>

                        <td>
                            <a href="edit-profile.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-primary">
                                Edit
                            </a>

                            <a href="admin_dashboard.php?delete_id=<?= $data['id'] ?>"
                               class="btn btn-sm btn-danger mt-1"
                               onclick="return confirm('Delete this user?')">
                               Delete
                            </a>
                        </td>

                    </tr>

                    <?php
                        $id++;
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>