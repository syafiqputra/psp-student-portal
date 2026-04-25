<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php

    session_start();
        include_once "config.php";
        include_once "header.php";



        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $username = $_POST['username'];
            
            $password = $_POST['password'];
        

        $check_user = $conn->prepare("SELECT * from users where username = ?");

        $check_user->bind_param("s",$username);
        $check_user->execute();
        $result  = $check_user->get_result();

        $userData = $result->fetch_assoc();
        $check_user->close();

        if($userData && password_verify($password,$userData['password'])){
            //kalau username dengan password dah betul. simpan maklumat dalam session

            session_regenerate_id();
            $_SESSION['username'] = $userData['username'];
            $_SESSION['isAdmin'] = $userData['isAdmin'];
            $_SESSION['user_id'] = $userData['id'];  

            if ($userData['isAdmin'] == 1) {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;


        }
        // else{
        //     echo "<div class='alert alert-danger' role='alert'>
        //     Tidak Berjaya
        //     </div>";
        // }
    }
    ?>
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
        <form action="login.php" method="post" class="form-control ">
            <h3 class="text-body-secondary mb-3">
                Login Page
            </h3>            
                <div class="mb-3">
                    <label for="username" >Username</label>
                    <input type="text" required class="form-control" name="username">
                </div>                        
                <div class="mb-1">
                    <label for="password">Password</label>
                    <input type="password" required class="form-control" name="password">
                </div>            

            <button type="submit" class="btn btn-primary mt-3 w-100 mb-3" action="">Login</button>
            <div>        
                <a href="register.php">Dont have an account?</a>        
            </div>
        </form>
        </div>   
    </div>
    
    <?php include_once "footer.php";?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>