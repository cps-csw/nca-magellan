<!-- ********** Include Template: Connect to MySQL Server and Magellan Database ********** -->

<?php

include 'include/config.php';

	$connection = mysql_connect($dbhost, $dbuser, $dbpassword);
	if(!$connection)
	{
	  print("Could not connect to localhost: " . mysql_error());
		die("<br />Terminating program </body></html>");
	}
	else
	{
//		print("MySQL connection on localhost created <br /><br />");
	}

	$db_selected = mysql_select_db('magellan', $connection);
	if (!$db_selected)
	{
		die ('Can\'t use magellan : ' . mysql_error());
	}
	else
	{
//		print("Magellan Database Selected <br /><br />");
	}
?>
