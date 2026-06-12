<?php

session_start();

include 'db.php';

$message="";

if(isset($_POST['login'])){

$username=trim($_POST['username']);
$password=$_POST['password'];

$stmt=$conn->prepare(
"SELECT * FROM users WHERE username=?"
);

$stmt->bind_param(
"s",
$username
);

$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows==1){

$user=$result->fetch_assoc();

if(password_verify(
$password,
$user['password']
)){

$_SESSION['user']=$user['username'];

header("Location: dashboard.php");
exit();

}else{

$message="Password Salah!";

}

}else{

$message="Username Tidak Ditemukan!";

}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="logo">
🔐
</div>

<h2>Secure Login</h2>

<div class="message">
<?php echo $message; ?>
</div>

<form method="POST">

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="login">
Login
</button>

</form>

<div class="link">
<a href="register.php">
Belum punya akun?
</a>
</div>

</div>

</body>
</html>