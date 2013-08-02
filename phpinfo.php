<?php session_start(); ?>

<!DOCTYPE html>

<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>PHP Info</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	
  	<link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

		<style type="text/css">
     body
     {
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: white;
      }
    </style>
	</head>
	<body>
		<?php
			// Standard PHP variables and settings
			$hostname = gethostname();	
			$servername = $_SERVER['SERVER_NAME'];
			$phpversion = phpversion();
			$sessionid = $_COOKIE['PHPSESSID'];	

			// NCA Magellan PHP variables
			$userid = $_SESSION['user_id'];
			$username = $_SESSION['user_name'];
			$userstation = $_SESSION['station_id'];
			$userfavcolor = $_SESSION['fav_color'];
		?>

		<div class="container">
			<h1>PHP Information</h1>
			<br />

			<table border="1" class="table">
				<thead>
					<tr>
						<th>Host Name</th>
						<th>Server Name</th>
						<th>PHP Version</th>
						<th>Session ID</th>
					</tr>
				</thead>
				<tbody>
					<tr>
					<?php
						print("<td>" . $hostname . "</td>");
						print("<td>" . $servername . "</td>");
						print("<td>" . $phpversion . "</td>");
						print("<td>" . $sessionid . "</td>");
					?>
					</tr>
				</tbody>
			</table>

			<br />
			<h1>NCA Magellan Session Variables</h1>
			<br />

			<table border="1" class="table">
				<thead>
					<tr>
						<th>User ID</th>
						<th>User Name</th>
						<th>User Station</th>
						<th>Favorite Color</th>
					</tr>
				</thead>
				<tbody>
					<tr>
					<?php
						print("<td>" . $userid . "</td>");
						print("<td>" . $username . "</td>");
						print("<td>" . $userstation . "</td>");
						print("<td>" . $userfavcolor . "</td>");
					?>
					</tr>
				</tbody>
			</table>
			
			<br />
			<?php phpinfo(); ?>

		</div>
	</body>
</html>