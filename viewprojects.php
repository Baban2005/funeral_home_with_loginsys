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
	<p>Logged in as: <?php echo $_SESSION['username']; ?> | <a href="core/handleForms.php?logoutAUser=1" onclick="return confirm('Are you sure you want to logout?');">Logout</a></p>
	<a href="index.php">Return to home</a>
	<?php $getAllInfoByDirectorID = getDirectorByID($pdo, $_GET['director_id']); ?>
	<h1>Username: <?php echo $getAllInfoByDirectorID['username']; ?></h1>
	<h1>Add New Service</h1>
	<form action="core/handleForms.php?director_id=<?php echo $_GET['director_id']; ?>" method="POST" class="container">
		<p>
			<label for="serviceName">Service Name</label> 
			<input type="text" name="serviceName">
		</p>
		<p>
			<label for="packageType">Package Type / Details</label> 
			<input type="text" name="packageType">
			<input type="submit" name="insertNewServiceBtn" value="Add Service">
		</p>
	</form>

	<table>
	  <tr>
	    <th>Service ID</th>
	    <th>Service Name</th>
	    <th>Package Type</th>
	    <th>Assigned Director</th>
	    <th>Date Added</th>
	    <th>Added By</th>
	    <th>Last Updated By</th>
	    <th>Action</th>
	  </tr>
	  <?php $getServicesByDirector = getServicesByDirector($pdo, $_GET['director_id']); ?>
	  <?php foreach ($getServicesByDirector as $row) { ?>
	  <tr>
	  	<td><?php echo $row['service_id']; ?></td>	  	
	  	<td><?php echo $row['service_name']; ?></td>	  	
	  	<td><?php echo $row['package_type']; ?></td>	  	
	  	<td><?php echo $row['assigned_director']; ?></td>	  	
	  	<td><?php echo $row['date_added']; ?></td>
	  	<td><?php echo $row['added_by']; ?></td>
	  	<td><?php echo $row['last_updated_by']; ?></td>
	  	<td>
	  		<a href="editproject.php?service_id=<?php echo $row['service_id']; ?>&director_id=<?php echo $_GET['director_id']; ?>">Edit</a>

	  		<a href="deleteproject.php?service_id=<?php echo $row['service_id']; ?>&director_id=<?php echo $_GET['director_id']; ?>">Delete</a>
	  	</td>	  	
	  </tr>
	<?php } ?>
	</table>

</body>
</html>