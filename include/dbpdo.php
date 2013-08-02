<?php

/* Include file to connect to the database. Declares the conventional $dbh variable. */

include 'config.php';

// Declare $dbh with a default value, but we will die before we ever give the 
// including script this value.
$dbh = "";
try
{
	$dbh = new PDO($dbdsn, $dbuser, $dbpassword);
	// Throw exceptions upon errors by default.
	$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e)
{
	die('Could not connect to the database: ' . $e);
}

