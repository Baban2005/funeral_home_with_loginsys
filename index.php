<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php
if (!isset($_SESSION['username'])) {
	header("Location: login.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Funeral Home Services</title>
	<link rel="stylesheet" href="styles.css">
</head>

<body>
	<p>Logged in as: <?php echo $_SESSION['username']; ?> | <a href="core/handleForms.php?logoutAUser=1" onclick="return confirm('Are you sure you want to logout?');">Logout</a></p>
	<h1>Welcome To Baban's Everlasting Funeral Home and Services System Management</h1>
	<form action="core/handleForms.php" method="POST" class="container">
		<p>
			<label for="username">Username</label>
			<input type="text" name="username">
		</p>
		<p>
			<label for="firstName">First Name</label>
			<input type="text" name="firstName">
		</p>
		<p>
			<label for="lastName">Last Name</label>
			<input type="text" name="lastName">
		</p>
		<p>
			<label for="dateOfBirth">Date of Birth</label>
			<input type="date" name="dateOfBirth">
		</p>
		<p>
			<label for="specialization">Specialization / Role</label>
			<input type="text" name="specialization">
			<input type="submit" name="insertDirectorBtn" value="Add Director">
		</p>
	</form>
	<?php $getAllDirectors = getAllDirectors($pdo); ?>
	<?php foreach ($getAllDirectors as $row) { ?>
		<div class="container">
			<h3>Username: <?php echo $row['username']; ?></h3>
			<h3>FirstName: <?php echo $row['first_name']; ?></h3>
			<h3>LastName: <?php echo $row['last_name']; ?></h3>
			<h3>Date Of Birth: <?php echo $row['date_of_birth']; ?></h3>
			<h3>Specialization: <?php echo $row['specialization']; ?></h3>
			<h3>Date Added: <?php echo $row['date_added']; ?></h3>
			<h3>Added By: <?php echo $row['added_by']; ?></h3>
			<h3>Last Updated By: <?php echo $row['last_updated_by']; ?></h3>

			<div class="editAndDelete" style="float: right; margin-top: -20px;">
				<a href="viewprojects.php?director_id=<?php echo $row['director_id']; ?>">View Services</a>
				<a href="editwebdev.php?director_id=<?php echo $row['director_id']; ?>">Edit</a>
				<a href="deletewebdev.php?director_id=<?php echo $row['director_id']; ?>">Delete</a>
			</div>
		</div>
	<?php } ?>
</body>

</html>