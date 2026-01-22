<?php
session_start();
include "db.php";
$users=mysqli_query($conn,"SELECT * FROM users");
?>

<h2>All Users</h2>
<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th>
</tr>
<?php while($u=mysqli_fetch_assoc($users)){ ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
</tr>
<?php } ?>
</table>
