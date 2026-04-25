<?php
session_start();
include_once "config.php";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get current user's ID from session
$edit_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_username, $new_email, $edit_id);
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $new_username;
        $success = true;
    } else {
        $error = "Tidak Berjaya!";
    }
    $stmt->close();
}

// Fetch current user data
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $edit_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

include 'header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <form method="post" action="" class="form-control">
            <h3 class="text-body-secondary mb-3">Edit Profile</h3>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <div class="mb-3">
                <label for="username">Username</label>
                <input type="text" required class="form-control" name="username" 
                       value="<?= htmlspecialchars($user['username']) ?>">
            </div>
            
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" required class="form-control" name="email" 
                       value="<?= htmlspecialchars($user['email']) ?>">
            </div>
            
            <button type="submit" class="btn btn-primary mt-3 w-100 mb-3">Update</button>
            <div>
                <a href="dashboard.php">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>

<?php if (isset($success) && $success): ?>
<script>
    Swal.fire('Berjaya!', '', 'success');
    setTimeout(function() {
        window.location.href = 'dashboard.php';
    }, 1500);
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>