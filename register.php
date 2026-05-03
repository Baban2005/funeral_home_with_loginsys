<?php  
require_once 'core/models.php'; 
require_once 'core/handleForms.php'; 

if (isset($_SESSION['username'])) {
	header("Location: index.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register</title>
	<style>
		body {
		font-family: "Arial";
		}
		input {
			font-size: 1.5em;
			height: 50px;
			width: 200px;
		}
		table, th, td {
			border:1px solid black;
		}
	</style>
</head>
<body>
	<h1>Register here!</h1>
	<?php if (isset($_SESSION['message'])) { ?>
		<h1 style="color: red;"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>
	<form action="core/handleForms.php" method="POST">
		<p>
			<label for="username">Username</label>
			<input type="text" name="username" required>
		</p>
		<p>
			<label for="password">Password</label>
			<input type="password" name="password" required>
		</p>
		<p>
			<label for="firstName">First Name</label>
			<input type="text" name="firstName" required>
		</p>
		<p>
			<label for="lastName">Last Name</label>
			<input type="text" name="lastName" required>
		</p>
		<p>
			<label for="address">Address</label>
			<input type="text" name="address" required>
		</p>
		<p>
			<label for="age">Age</label>
			<input type="number" name="age" required>
		</p>
		<p>
			<input type="submit" name="registerUserBtn" value="Register">
		</p>
	</form>
	<p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
