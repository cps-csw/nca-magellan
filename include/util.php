<?php

/* Common NCA-Magellan functions */

/**
 * Returns the cemetery name of the given station ID. Throws PDOException if 
 * unable to query the database. Returns "unknown" if the station ID does not 
 * exist.
 */
function getCemeteryName($stationId)
{
	global $dbh;

	$query_get_station = "SELECT cemetery_name FROM cemetery where cemetery_station_number=?";
	$stmt = $dbh->prepare($query_get_station);
	$stmt->execute(array($stationId));
	$row = $stmt->fetch();
	if ($row)
	{
		return $row[0];
	}
	else
	{
		return "unknown";
	}
}

/**
 * Returns the status string for the given status code. Throws PDOException if 
 * unable to query the database. Returns "unknown" if the status code does not 
 * exist.
 */
function getCaseStatusString($statusCode)
{
	global $dbh;

	$query_get_casestatus = "SELECT case_status_value FROM case_status_code where case_status_code=?";
	$stmt = $dbh->prepare($query_get_casestatus);
	$stmt->execute(array($statusCode));
	$row = $stmt->fetch();
	if ($row)
	{
		return $row[0];
	}
	else
	{
		return "unknown";
	}
}

/**
 * Returns the username for the given user ID. Throws PDOException if 
 * unable to query the database. Returns "unknown" if the user ID does not 
 * exist.
 */
function getUsername($userId)
{
	global $dbh;

	$query_case_owner = "SELECT username FROM user_account WHERE id=?";
	$stmt = $dbh->prepare($query_case_owner);
	$stmt->execute(array($userId));
	$row = $stmt->fetch();
	if ($row)
	{
		return $row[0];
	}
	else
	{
		return "unknown";
	}
}

/**
 * Returns an array of all gravesite info for the given case. The array keys are 
 * just the column names in the gravesite table. Throws PDOException if unable 
 * to query the database. Returns FALSE if no gravesite could be found for the 
 * case.
 */
function getCaseGravesite($caseId)
{
	global $dbh;

	$query_get_gravesite = 
		"SELECT decedent_gravesite.gravesite_id,gravesite.* FROM decedent_gravesite " .
		"LEFT JOIN gravesite ON gravesite.id = decedent_gravesite.gravesite_id " .
		"WHERE decedent_gravesite.case_id=?";
	$stmt = $dbh->prepare($query_get_gravesite);
	$stmt->execute(array($caseId));

	return $stmt->fetch();
}

/**
 * Returns an array like $_POST but without replacing '.' with '_' as PHP does. See
 * http://stackoverflow.com/a/1939911/123205
 */
function getRealPost()
{
	$pairs = explode("&", file_get_contents("php://input"));
	$vars = array();
	foreach ($pairs as $pair) {
		$nv = explode("=", $pair);
		$name = urldecode($nv[0]);
		$value = urldecode($nv[1]);
		$vars[$name] = $value;
	}
	return $vars;
}

