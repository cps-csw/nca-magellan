<?php session_start(); ?>

<!DOCTYPE html>
<!-- Validate and Save Calendar Event to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Calendar Save</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Le styles -->
    <link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    
    <style type="text/css">
      body {
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: <?php print($_SESSION['fav_color']); ?>;	}
    </style>
    
    <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="../bootstrap/js/html5shiv.js"></script>
    <![endif]-->

    <!-- Fav and touch icons -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="../assets/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="../assets/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="../assets/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="../assets/ico/apple-touch-icon-57-precomposed.png">
    <link rel="shortcut icon" href="../assets/ico/favicon.png">
  </head>

  <body>
 		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>
  
  	<div class="container">
  	
		<!-- ********** PHP Code Section ********** -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];

			$cid = $_POST['caseid'];
			$cemetery = $_POST['cemetery'];
			$calyear = $_POST['calendar-year'];
			$calmonth = $_POST['calendar-month'];
			$monthdays = $_POST['monthdays'];

			$day = $_POST['day'];
			$start = $_POST['start'];
			$duration = $_POST['duration'];
			$type = $_POST['type'];
			$resource = $_POST['resource'];
			$remark = $_POST['remark'];

			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());

			$transtypecode = "05";

			// Build Insert Query for Event
			$query_insert_event = "INSERT INTO event (station_id, resource_id, case_id, edit_user_id, edit_date, edit_time, event_type_code, event_year, event_month, event_day, event_time, event_duration_minutes, event_remarks) VALUES ('" . $cemetery . "', '" . $resource . "', '" . $cid . "', '" . $uid . "', '" . $createdate . "', '" . $createtime . "', '" . $type . "', '" . $calyear . "', '" . $calmonth . "', '" . $day . "', '" . $start . "', '" . $duration .  "', '" . $remark . "')";

			// Build Insert Query for Case Transaction
			$query_insert_casetransaction = "INSERT INTO case_transaction (interment_case_id, user_account_id, trans_type_code, trans_date, trans_time, case_status_code) VALUES ('" . $cid . "', '" . $uid . "', '" . $transtypecode . "', '" . $createdate . "', '" . $createtime . "', 'Interment Scheduled')";

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// *******************************************************************************************
			// **  Apply Cemetery Rules and Regulations
			// **  If scheduling ERROR(S) identified, notify user and cancel transaction.
			// **  If scheduling ISSUE(S) identified, notify user and prompt for confirmation
			// **  Begin by checking show-stopper errors, then identify and present warnings
			// **  User can choose to override a warning and schedule event anyway
			//********************************************************************************************

//			print("day: " . $day . "<br />");
//			print("start: " . $start . "<br />");
//			print("duration: " . $duration . "<br />");
//			print("type: " . $type . "<br />");
//			print("resource: " . $resource . "<br />");
//			print("remark: " . $remark . "<br />");

			$errcount = 0;
			$errmessage = '';
			$warncount = 0;
			$warnmessage = '';
	
			// ERROR CHECK: Verify event input provided by user

			if($day == 0 or $day > $monthdays)
			{
				$errcount += 1;
				$errmessage = $errmessage . " Invalid Day...";
			}

			if($start == "00:00:00")
			{
				$errcount += 1;
				$errmessage = $errmessage . " Invalid Start Time...";
			}

			if($duration == 0)
			{
				$errcount += 1;
				$errmessage = $errmessage . " Invalid Duration...";
			}

			if($type == 0)
			{
				$errcount += 1;
				$errmessage = $errmessage . " Invalid Event Type...";
			}

			if($resource == 0)
			{
				$errcount += 1;
				$errmessage = $errmessage . " Invalid Resource...";
			}

			if(!$errcount)
			{
				// WARNING CHECK: If no erros, check for warnings per Rules and Regulations

 				// Verify Valid Operating Day
				include "./validate-operating-day-inc.php";

				if(!$warncount)
				{
//					print("Warning Count = 0 (" . $warncount . ")<br />");
//				  print($warnmessage . "<br />");

					// Run INSERT query for Event
					$result_event = mysql_query($query_insert_event, $connection);
					if (!$result_event)
					{
			 			die ('Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("EVENT: Insert Query Successful... ");
					}

					// Run INSERT query for Case Transaction
					$result_transaction = mysql_query($query_insert_casetransaction, $connection);
					if (!$result_transaction)
					{
	  				die ('Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("CASE TRANSACTION: Insert Query Successful... ");
					}
				
					mysql_close($connection);						

			  	print("<div class='hero-unit'>");
				  print("<h1>Event Scheduled</h1>");
				  print("<hr />");
				  print("<p>");
 					print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
					print("&nbsp;");
 					print("<a href='./calendar.php?caseid=$cid&cem=$cemetery' class='btn btn-primary btn-large'>Return to Schedule</a>");
					print("&nbsp;");
 			  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
  				print("</p>");
					print("</div>");
				}
				else
				{
			  	print("<div class='hero-unit'>");
				  print("<h1>Incompliant with Cemetery Rules</h1>");
					print("<br />");
					print("Warning Count: " . $warncount . "<br />");
				  print($warnmessage . "<br />");
				  print("<hr />");
				  print("<p>");
 					print("<a href='#' class='btn btn-success btn-large'>Schedule Anyway</a>");
					print("&nbsp;");
	 				print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
					print("&nbsp;");
 					print("<a href='./calendar.php?caseid=$cid&cem=$cemetery' class='btn btn-primary btn-large'>Return to Schedule</a>");
					print("&nbsp;");
 			  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
  				print("</p>");
					print("</div>");
				}
			}
			else
			{
		  	print("<div class='hero-unit'>");
			  print("<h1>Invalid Input</h1>");
				print("<br />");
		  	print("Error Count: " . $errcount . "<br />");
			  print($errmessage . "<br />");
			  print("<hr />");
			  print("<p>");
	 			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
				print("&nbsp;");
 				print("<a href='./calendar.php?caseid=$cid&cem=$cemetery' class='btn btn-primary btn-large'>Return to Schedule</a>");
				print("&nbsp;");
 		  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
  			print("</p>");
				print("</div>");
			}

		?>

	</div> <!-- /container -->
  </body>
</html>