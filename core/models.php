<?php

function insertDirector(
	$pdo,
	$username,
	$first_name,
	$last_name,
	$date_of_birth,
	$specialization,
	$added_by
) {

	$sql = "INSERT INTO funeral_directors (username, first_name, last_name, 
		date_of_birth, specialization, added_by) VALUES(?,?,?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([
		$username,
		$first_name,
		$last_name,
		$date_of_birth,
		$specialization,
		$added_by
	]);

	if ($executeQuery) {
		return true;
	}
}



function updateDirector(
	$pdo,
	$first_name,
	$last_name,
	$date_of_birth,
	$specialization,
	$director_id,
	$last_updated_by
) {

	$sql = "UPDATE funeral_directors
				SET first_name = ?,
					last_name = ?,
					date_of_birth = ?, 
					specialization = ?,
					last_updated_by = ?
				WHERE director_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([
		$first_name,
		$last_name,
		$date_of_birth,
		$specialization,
		$last_updated_by,
		$director_id
	]);

	if ($executeQuery) {
		return true;
	}

}


function deleteDirector($pdo, $director_id)
{
	$deleteDirectorProj = "DELETE FROM services WHERE director_id = ?";
	$deleteStmt = $pdo->prepare($deleteDirectorProj);
	$executeDeleteQuery = $deleteStmt->execute([$director_id]);

	if ($executeDeleteQuery) {
		$sql = "DELETE FROM funeral_directors WHERE director_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$director_id]);

		if ($executeQuery) {
			return true;
		}

	}

}




function getAllDirectors($pdo)
{
	$sql = "SELECT * FROM funeral_directors";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function getDirectorByID($pdo, $director_id)
{
	$sql = "SELECT * FROM funeral_directors WHERE director_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$director_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}





function getServicesByDirector($pdo, $director_id)
{

	$sql = "SELECT 
				services.service_id AS service_id,
				services.service_name AS service_name,
				services.package_type AS package_type,
				services.added_by AS added_by,
				services.last_updated_by AS last_updated_by,
				services.date_added AS date_added,
				CONCAT(funeral_directors.first_name,' ',funeral_directors.last_name) AS assigned_director
			FROM services
			JOIN funeral_directors ON services.director_id = funeral_directors.director_id
			WHERE services.director_id = ? 
			GROUP BY services.service_name;
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$director_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}


function insertService($pdo, $service_name, $package_type, $director_id, $added_by)
{
	$sql = "INSERT INTO services (service_name, package_type, director_id, added_by) VALUES (?,?,?,?)";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$service_name, $package_type, $director_id, $added_by]);
	if ($executeQuery) {
		return true;
	}

}

function getServiceByID($pdo, $service_id)
{
	$sql = "SELECT 
				services.service_id AS service_id,
				services.service_name AS service_name,
				services.package_type AS package_type,
				services.added_by AS added_by,
				services.last_updated_by AS last_updated_by,
				services.date_added AS date_added,
				CONCAT(funeral_directors.first_name,' ',funeral_directors.last_name) AS assigned_director
			FROM services
			JOIN funeral_directors ON services.director_id = funeral_directors.director_id
			WHERE services.service_id  = ? 
			GROUP BY services.service_name";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$service_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

function updateService($pdo, $service_name, $package_type, $service_id, $last_updated_by)
{
	$sql = "UPDATE services
			SET service_name = ?,
				package_type = ?,
				last_updated_by = ?
			WHERE service_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$service_name, $package_type, $last_updated_by, $service_id]);

	if ($executeQuery) {
		return true;
	}
}

function deleteService($pdo, $service_id)
{
	$sql = "DELETE FROM services WHERE service_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$service_id]);
	if ($executeQuery) {
		return true;
	}
}

function insertNewUser($pdo, $username, $password, $first_name, $last_name, $address, $age) {
	$checkUserSql = "SELECT * FROM user_passwords WHERE username = ?";
	$checkUserSqlStmt = $pdo->prepare($checkUserSql);
	$checkUserSqlStmt->execute([$username]);

	if ($checkUserSqlStmt->rowCount() == 0) {
		$sql = "INSERT INTO user_passwords (username, password, first_name, last_name, address, age) VALUES(?,?,?,?,?,?)";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$username, $password, $first_name, $last_name, $address, $age]);

		if ($executeQuery) {
			$_SESSION['message'] = "User successfully inserted";
			return true;
		} else {
			$_SESSION['message'] = "An error occured from the query";
		}
	} else {
		$_SESSION['message'] = "User already exists";
	}
}

function loginUser($pdo, $username, $password) {
	$sql = "SELECT * FROM user_passwords WHERE username=?";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$username]); 

	if ($stmt->rowCount() == 1) {
		$userInfoRow = $stmt->fetch();
		$usernameFromDB = $userInfoRow['username']; 
		$passwordFromDB = $userInfoRow['password'];

		if ($password == $passwordFromDB) {
			$_SESSION['username'] = $usernameFromDB;
			$_SESSION['message'] = "Login successful!";
			return true;
		} else {
			$_SESSION['message'] = "Password is invalid, but user exists";
		}
	}

	if ($stmt->rowCount() == 0) {
		$_SESSION['message'] = "Username doesn't exist from the database. You may consider registration first";
	}
}

function getAllUsers($pdo) {
	$sql = "SELECT * FROM user_passwords";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function getUserByID($pdo, $user_id) {
	$sql = "SELECT * FROM user_passwords WHERE user_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$user_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

?>