<?php

include 'db.php';

$message="";

if(isset($_POST['register'])){

$fullname=htmlspecialchars(trim($_POST['fullname']));
$username=htmlspecialchars(trim($_POST['username']));
$password=$_POST['password'];

if(strlen($password)<8){

$message="Password minimal 8 karakter!";

}else{

$check=$conn->prepare(
"SELECT id FROM users WHERE username=?"
);

$check->bind_param(
"s",
$username
);

$check->execute();

$result=$check->get_result();

if($result->num_rows>0){

$message="Username sudah digunakan!";

}else{

$hash=password_hash(
$password,
PASSWORD_BCRYPT
);

$stmt=$conn->prepare(
"INSERT INTO users(fullname,username,password)
VALUES(?,?,?)"
);

$stmt->bind_param(
"sss",
$fullname,
$username,
$hash
);

if($stmt->execute()){

header("Location: login.php");
exit();

}

}

}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="logo">
🎓
</div>

<h2>Register Account</h2>

<div class="message">
<?php echo $message; ?>
</div>

<form method="POST">

<label>Nama Lengkap</label>
<input type="text" name="fullname" required>

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="register">
Create Account
</button>

</form>

<div class="link">
<a href="login.php">
Sudah punya akun?
</a>
</div>

</div>

</body>
</html>