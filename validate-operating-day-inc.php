<!-- ********** Include Template: Verify Event against Cemetery Working Calendar ********** -->

<?php
	$eventday = $calyear . "-" . $calmonth . "-" . $day;

	// Include MySQL server and Magellan database connection Include File
	include "./dbconnect-inc.php";			

	// build SELECT query for cemetery to get operating_calendar id
	$query_get_operating_calendar = "SELECT operating_calendar_id FROM cemetery WHERE cemetery_station_number='" . $cemetery . "'";

	// Run SELECT query	to get operating_calendar id
	$result_operating_calendar = mysql_query($query_get_operating_calendar, $connection);
	if (!$result_operating_calendar)
	{
	  	die ('Select Query Failed: ' . mysql_error());
	}
	else
	{
//		print("OPERATING CALENDAR: Select Query Successful... ");
	}			
	
	// Get Value from selected row		
	$row_operating_calendar = mysql_fetch_array($result_operating_calendar);
	if (!$row_operating_calendar)
	{
		print("OPERATING CALENDAR: No Rows Found" . mysql_error());
	 	print("<br /><br />");
	}
	else
	{
//		print("OPERATING CALENDAR: Row Found... ");
	}
			
	$operating_calendar_id=$row_operating_calendar['operating_calendar_id'];
//	print("operating_calendar_id: " . $operating_calendar_id . "<br />");

	// Verify that date selected is a valid Operating Day

	// build SELECT query for operating_calendar_id to check for existance of operating day
	$query_get_operating_day = "SELECT * FROM operating_day WHERE operating_calendar_id='" . $operating_calendar_id . "' AND operating_day='" . $eventday . "'";
	
	// Run SELECT query	to get operating_day row
	$result_operating_day = mysql_query($query_get_operating_day, $connection);
	if (!$result_operating_day)
	{
	  	die ('Select Query Failed: ' . mysql_error());
	}
	else
	{
//		print("OPERATING DAY: Select Query Successful... ");
	}			

	// Get Value from selected row		
	$row_operating_day = mysql_fetch_array($result_operating_day);
	if (!$row_operating_day)
	{
//		print("OPERATING DAY: No Rows Found" . mysql_error());
//	 	print("<br /><br />");

		$warncount = $warncount + 1;
		$warnmessage = $warnmessage . "Invalid Operating Day (non working day)...";
	}
	else
	{
//		print("OPERATING DAY: Row Found... ");
	}

?>