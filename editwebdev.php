<?php require_once 'core/handleForms.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php require_once 'core/dbConfig.php'; ?>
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
	<a href="index.php">Return to home</a>
	<?php $getDirectorByID = getDirectorByID($pdo, $_GET['director_id']); ?>
	<h1>Edit Director</h1>
	<form action="core/handleForms.php?director_id=<?php echo $_GET['director_id']; ?>" method="POST" class="container">
		<p>
			<label for="firstName">First Name</label>
			<input type="text" name="firstName" value="<?php echo $getDirectorByID['first_name']; ?>">
		</p>
		<p>
			<label for="lastName">Last Name</label>
			<input type="text" name="lastName" value="<?php echo $getDirectorByID['last_name']; ?>">
		</p>
		<p>
			<label for="dateOfBirth">Date of Birth</label>
			<input type="date" name="dateOfBirth" value="<?php echo $getDirectorByID['date_of_birth']; ?>">
		</p>
		<p>
			<label for="specialization">Specialization / Role</label>
			<input type="text" name="specialization" value="<?php echo $getDirectorByID['specialization']; ?>">
			<input type="submit" name="editDirectorBtn" value="Edit Director">
		</p>
	</form>
</body>

</html>