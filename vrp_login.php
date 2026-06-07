<?php

include "vrp_db.php";

$error = "";

if(isset($_POST['login'])){

$email =
$_POST['email'];

$password =
$_POST['password'];

$sql = "SELECT * FROM users
WHERE email='$email'
AND password='$password'";

$result =
mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

header("Location: vrp_dashboard.html");
exit();

}else{

$error =
"Invalid email or password";

}

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
VRMS Login
</title>

<link rel="stylesheet"
href="vrp_style.css">

</head>

<body class="login-body">

<div class="login-overlay"></div>

<div class="login-container">

<!-- LEFT -->

<div class="login-left">

<div class="brand-box">

<div class="brand-icon">
VR
</div>

<h1>
Vendor Registration
Management System
</h1>

<p>

Smart platform for managing
vendor registrations,
renewals, compliance documents,
supplier portals,
and business operations securely.

</p>

<div class="features">

<span>
✔ Vendor Tracking
</span>

<span>
✔ Smart Dashboard
</span>

<span>
✔ Secure Authentication
</span>

<span>
✔ Task & Reminder System
</span>

</div>

</div>

</div>

<!-- RIGHT -->

<div class="login-right">

<div class="login-card">

<h2>
Welcome Back
</h2>

<p class="sub">
Login securely to continue
</p>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email Address"
required
>

<input
type="password"
name="password"
placeholder="Password"
required
>

<button
type="submit"
name="login"
>

Login

</button>

</form>

<p class="error">

<?php echo $error; ?>

</p>

</div>

</div>

</div>

</body>
</html>