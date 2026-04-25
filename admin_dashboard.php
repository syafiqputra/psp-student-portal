<?php
session_start();
include_once "config.php";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Check if user is admin (only admin can access this page)
if ($_SESSION['isAdmin'] != 1) {
    header("Location: dashboard.php");
    exit;
}

// DELETE FUNCTION - Handles delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // Delete user but don't let admin delete themselves
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND username != ?");
    $stmt->bind_param("is", $delete_id, $_SESSION['username']);
    $stmt->execute();
    $stmt->close();
    
    // Redirect back to admin dashboard
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch all users from database
$result = $conn->query("SELECT * FROM users ORDER BY id ASC");

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <!-- Welcome message with admin username -->
        <h3 class="mb-3">Admin Dashboard - Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h3>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id = 1;
                    $users = $result->fetch_all(MYSQLI_ASSOC);

                    // Loop through each user and display in table
                    foreach ($users as $data) {
                        $username = $data['username'];
                        $email = $data['email'];
                        $role = $data['isAdmin'];

                        // Convert role number to text
                        if ($role) {
                            $peranan = "Admin";
                        } else {
                            $peranan = "User";
                        }
                    ?>
                        <tr>
                            <td><?= $id ?></td>
                            <td><?= htmlspecialchars($username) ?></td>
                            <td><?= htmlspecialchars($email) ?></td>
                            <td><?= $peranan ?></td>
                            <td>
                                <!-- Edit button -->
                                <a href="edit-profile.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                
                                <!-- Delete button  -->                                
                                    <a href="admin_dashboard.php?delete_id=<?= $data['id'] ?>" 
                                       class="btn btn-sm btn-danger mt-1"
                                       onclick="return confirm('Delete this user?')">Delete</a>                                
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