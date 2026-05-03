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
	<a href="viewprojects.php?director_id=<?php echo $_GET['director_id']; ?>">
	View The Services</a>
	<?php $getServiceByID = getServiceByID($pdo, $_GET['service_id']); ?>
	<h1>Are you sure you want to delete this service?</h1>
	<div class="container">
		<h2>Service Name: <?php echo $getServiceByID['service_name'] ?></h2>
		<h2>Package Type: <?php echo $getServiceByID['package_type'] ?></h2>
		<h2>Assigned Director: <?php echo $getServiceByID['assigned_director'] ?></h2>
		<h2>Date Added: <?php echo $getServiceByID['date_added'] ?></h2>

		<div class="deleteBtn" style="float: right; margin-top: -20px;">
			<form action="core/handleForms.php?service_id=<?php echo $_GET['service_id']; ?>&director_id=<?php echo $_GET['director_id']; ?>" method="POST">
				<input type="submit" name="deleteServiceBtn" value="Delete">
			</form>			
		</div>	

	</div>
</body>
</html>
