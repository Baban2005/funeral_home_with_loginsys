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
	<h1>Are you sure you want to delete this director?</h1>
	<?php $getDirectorByID = getDirectorByID($pdo, $_GET['director_id']); ?>
	<div class="container">
		<h2>Username: <?php echo $getDirectorByID['username']; ?></h2>
		<h2>FirstName: <?php echo $getDirectorByID['first_name']; ?></h2>
		<h2>LastName: <?php echo $getDirectorByID['last_name']; ?></h2>
		<h2>Date Of Birth: <?php echo $getDirectorByID['date_of_birth']; ?></h2>
		<h2>Specialization: <?php echo $getDirectorByID['specialization']; ?></h2>
		<h2>Date Added: <?php echo $getDirectorByID['date_added']; ?></h2>

		<div class="deleteBtn" style="float: right; margin-top: -20px;">
			<form action="core/handleForms.php?director_id=<?php echo $_GET['director_id']; ?>" method="POST">
				<input type="submit" name="deleteDirectorBtn" value="Delete">
			</form>			
		</div>	

	</div>
</body>
</html>
