<?php
session_start();
include_once "config.php";

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Determine user
if (isset($_GET['id']) && $_SESSION['isAdmin'] == 1) {
    $edit_id = $_GET['id'];
} else {
    $edit_id = $_SESSION['user_id'];
}

// FETCH USER DATA
$stmt = $conn->prepare("SELECT username, email, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $edit_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// HANDLE FORM SUBMIT
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_username = $_POST['username'];
    $new_email = $_POST['email'];

    $profile_pic = $user['profile_pic']; // default existing

    // CHECK FILE UPLOAD
    if (!empty($_FILES['profile']['name'])) {

        $file = $_FILES['profile'];
        $filename = $file['name'];
        $tmp = $file['tmp_name'];
        $size = $file['size'];

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png'];

        // VALIDATION
        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG files allowed!";
        } elseif ($size > 2000000) {
            $error = "File too large! Max 2MB.";
        } else {

            // RENAME FILE
            $newName = uniqid() . "." . $ext;

            // MOVE FILE
            move_uploaded_file($tmp, "uploads/" . $newName);

            // OPTIONAL: delete old image
            if (!empty($profile_pic) && file_exists("uploads/" . $profile_pic)) {
                unlink("uploads/" . $profile_pic);
            }

            $profile_pic = $newName;
        }
    }

    // UPDATE DATABASE
    if (!isset($error)) {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("sssi", $new_username, $new_email, $profile_pic, $edit_id);

        if ($stmt->execute()) {

            if ($edit_id == $_SESSION['user_id']) {
                $_SESSION['username'] = $new_username;
            }

            $success = true;
        } else {
            $error = "Update failed!";
        }

        $stmt->close();
    }
}

include 'header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">

        <form method="post" enctype="multipart/form-data" class="form-control">

            <h3 class="text-body-secondary mb-3">Edit Profile</h3>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <!-- PROFILE IMAGE -->
            <?php if (!empty($user['profile_pic'])): ?>
                <div class="text-center mb-3">
                    <img src="uploads/<?= $user['profile_pic'] ?>" width="120" style="border-radius:50%;">
                </div>
            <?php endif; ?>

            <!-- USERNAME -->
            <div class="mb-3">
                <label>Username</label>
                <input type="text" required class="form-control" name="username"
                       value="<?= htmlspecialchars($user['username']) ?>">
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label>Email</label>
                <input type="email" required class="form-control" name="email"
                       value="<?= htmlspecialchars($user['email']) ?>">
            </div>

            <!-- PROFILE UPLOAD -->
            <div class="mb-3">
                <label>Profile Picture</label>
                <input type="file" name="profile" class="form-control">
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-primary mt-3 w-100 mb-3">Update</button>

            <div>
                <a href="<?= $_SESSION['isAdmin'] == 1 ? 'admin_dashboard.php' : 'dashboard.php' ?>">
                    Back to Dashboard
                </a>
            </div>

        </form>

    </div>
</div>

<?php if (isset($success) && $success): ?>
<script>
    Swal.fire('Berjaya!', 'Profile updated successfully.', 'success');
    setTimeout(function() {
        window.location.href = '<?= $_SESSION['isAdmin'] == 1 ? 'admin_dashboard.php' : 'dashboard.php' ?>';
    }, 1500);
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>