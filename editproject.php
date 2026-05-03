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
	<h1>Edit the Service!</h1>
	<?php $getServiceByID = getServiceByID($pdo, $_GET['service_id']); ?>
	<form action="core/handleForms.php?service_id=<?php echo $_GET['service_id']; ?>&director_id=<?php echo $_GET['director_id']; ?>" method="POST" class="container">
		<p>
			<label for="serviceName">Service Name</label> 
			<input type="text" name="serviceName" 
			value="<?php echo $getServiceByID['service_name']; ?>">
		</p>
		<p>
			<label for="packageType">Package Type / Details</label> 
			<input type="text" name="packageType" 
			value="<?php echo $getServiceByID['package_type']; ?>">
			<input type="submit" name="editServiceBtn" value="Edit Service">
		</p>
	</form>
</body>
</html>
