<?php
include_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $isAdmin = $_POST['role'];

    $pass = password_hash($password, PASSWORD_DEFAULT);

    if (!empty($username) && !empty($email) && !empty($password)) {

        $check_user = $conn->prepare("SELECT * from users where username = ?");
        $check_user->bind_param("s", $username);
        $check_user->execute();
        $result = $check_user->get_result();
        $userData = $result->fetch_assoc();
        $check_user->close();

        if ($userData) {
            $msg = "Username dah wujud!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, isAdmin) values (?,?,?,?)");
            $stmt->bind_param("sssi", $username, $email, $pass, $isAdmin);

            if ($stmt->execute()) {
                $success = true;
            } else {
                $msg = "Tidak Berjaya";
            }
            $stmt->close();
        }
    }
}

include 'header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <form method="post" action="register.php" class="form-control">
            <h3 class="text-body-secondary mb-3">Register Page</h3>
            
            <div class="mb-3">
                <label for="username">Username</label>
                <input type="text" required class="form-control" name="username">
            </div>
            
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" required class="form-control" name="email">
            </div>
            
            <div class="mb-3">
                <label for="password">Password</label>
                <input type="password" required class="form-control" name="password">
            </div>
            
            <div class="mb-3">
                <label for="role">Role</label>
                <select name="role" required class="form-control">
                    <option value="0">User</option>
                    <option value="1">Admin</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary mt-3 w-100 mb-3">Register</button>
            <div>
                <a href="login.php">Already have an account?</a>
            </div>
        </form>
    </div>
</div>

<?php if (isset($success) && $success): ?>
<script>
    Swal.fire('Berjaya!', '', 'success');
    setTimeout(function() {
        window.location.href = 'login.php';
    }, 1500);
</script>
<?php endif; ?>

<?php if (isset($msg) && !isset($success)): ?>
<script>
    Swal.fire('<?= $msg ?>', '', 'error');
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>