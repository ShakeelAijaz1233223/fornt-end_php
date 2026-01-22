<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $q=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user=mysqli_fetch_assoc($q);

    if($user && password_verify($password,$user['password'])){
        $_SESSION['id']=$user['id'];
        $_SESSION['role']=$user['role'];

        if($user['role']=="admin")
            header("Location: admin_dashboard.php");
        else
            header("Location: dashboarsd.php");
    } else {
        $error="Invalid Login";
    }
}
?>

<h2>Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button name="login">Login</button>
</form>
<?= @$error ?>
