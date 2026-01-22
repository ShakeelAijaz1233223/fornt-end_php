<?php
session_start();
include "db.php";
$id=$_SESSION['id'];

$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE users SET 
    name='$_POST[name]', phone='$_POST[phone]'
    WHERE id=$id");
    header("Refresh:0");
}
?>

<h2>Profile</h2>
<form method="POST">
<input name="name" value="<?= $user['name'] ?>"><br>
<input name="phone" value="<?= $user['phone'] ?>"><br>
<button name="update">Update</button>
</form>
