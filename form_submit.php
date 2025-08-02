<?php
	include 'includes/session.php';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$ip = $_POST['ip'];
		$count = $_POST['count'];

		$conn = $pdo->open();

		$stmt = $conn->prepare("SELECT *, COUNT(*) AS numrows FROM users WHERE ip=:ip");
		$stmt->execute(['ip'=>$ip]);
		$row = $stmt->fetch();

		if($row['numrows'] > 0){
			$_SESSION['error'] = 'already voted ';
		}
		else{
		//	$password = password_hash($password, PASSWORD_DEFAULT);
		//	$filename = $_FILES['image']['name'];
			$now = date('Y-m-d');
			
			try{
				$stmt = $conn->prepare("INSERT INTO users(ip, count) VALUES (:ip, :count)");
				$stmt->execute(['ip'=>$ip, 'count'=>$count]);
				$_SESSION['success'] = 'Vote added successfully';

			}
			catch(PDOException $e){
				$_SESSION['error'] = $e->getMessage();
			}
		}

		$pdo->close();
	}
	else{
		$_SESSION['error'] = 'Fill up user form first';
	}

	header('location: index.php');

?>