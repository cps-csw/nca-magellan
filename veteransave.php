<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Veteran Record to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Save Veteran Record</title>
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
			// Veteran
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$stid = $_POST['station'];
			$docrev = $_POST['documents-reviewed'];

			$vetid = $_POST['veteran-id'];			
			$vetstatus = $_POST['veteran-status-code'];
			$createdate = $_POST['create-date'];
			$createtime = $_POST['create-time'];
			$duplicateflag = $_POST['duplicate-record'];

			$vetfname = $_POST['veteran-fname'];
			$vetmname = $_POST['veteran-mname'];
			$vetlname = $_POST['veteran-lname'];
			$vetsuffix = $_POST['veteran-suffix'];
			$vetssn = $_POST['veteran-ssn'];
			$vetgendercd = $_POST['veteran-gender'];
			$vetracecd = $_POST['veteran-race'];
			$vetbdate = $_POST['veteran-birth-date'];
			$vetddate = $_POST['veteran-death-date'];
			$vetmaritalstatus = $_POST['veteran-marital-status'];

			$vetservicenumber = $_POST['veteran-service-number'];
			$militarystatus = $_POST['military-status'];
			$dischargetype = $_POST['discharge-type'];
			$verificationmethod = $_POST['verification-method'];
			$capitalcrime = isset($_POST['capital-crime']) ? 1 : 0;
			$personinterest = isset($_POST['person-interest']) ? 1 : 0;
			$sexualcriminal = isset($_POST['sexual-criminal']) ? 1 : 0;

			$vetremarks = $_POST['veteran-remarks'];

			// Period of Service
			$branchcode1 = $_POST['branch-of-service1'];
			$highestrank1 = $_POST['highest-rank1'];
			$eoddate1 = $_POST['eod-date1'];
			$raddate1 = $_POST['rad-date1'];
			
			$branchcode2 = $_POST['branch-of-service2'];
			$highestrank2 = $_POST['highest-rank2'];
			$eoddate2 = $_POST['eod-date2'];
			$raddate2 = $_POST['rad-date2'];
			
			$action = $_POST['submit'];

			if($action == "Save")
			{
		 		// Include MySQL server and Magellan database connection Include File
				include "./dbconnect-inc.php";

		 		// Include Veteran Save Include File
				include "./veteransave-inc.php";

				if($vetid == "0")
				{
					// Run INSERT query for Veteran
					$result = mysql_query($query_insert_veteran, $connection);
					if (!$result)
					{
		    		die ('Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("Insert Query Successful... ");
							$newvetid = mysql_insert_id();
					}

					// Run INSERT query for Period of Service
					if($branchcode1 and $highestrank1)
					{
						$branchcode = $branchcode1;
						$highestrank = $highestrank1;
						$eoddate = $eoddate1;
						$raddate = $raddate1;

						// build INSERT query for Period of Service				
						$query_insert_pos = "INSERT INTO period_of_service (veteran_id, branch_of_service_code, highest_rank, eod_date, rad_date) VALUES ('" . $newvetid . "', '" . $branchcode . "', '" . $highestrank . "', '" . $eoddate . "', '" .  $raddate .	"')";
					
						$result_pos = mysql_query($query_insert_pos, $connection);
						if (!$result_pos)
						{
		  	  		die ('POS: Insert Query Failed <br /> ' . mysql_error());
						}
						else
						{
//						print("POS: Insert Query Successful... ");
						}
					}
					if($branchcode2 and $highestrank2)
					{
						$branchcode = $branchcode2;
						$highestrank = $highestrank2;
						$eoddate = $eoddate2;
						$raddate = $raddate2;

						// build INSERT query for Period of Service				
						$query_insert_pos = "INSERT INTO period_of_service (veteran_id, branch_of_service_code, highest_rank, eod_date, rad_date) VALUES ('" . $newvetid . "', '" . $branchcode . "', '" . $highestrank . "', '" . $eoddate . "', '" .  $raddate .	"')";
					
						$result_pos = mysql_query($query_insert_pos, $connection);
						if (!$result_pos)
						{
		  	  		die ('POS: Insert Query Failed <br /> ' . mysql_error());
						}
						else
						{
//						print("POS: Insert Query Successful... ");
						}
					}
				}
				else
				{
					// Run UPDATE query	for Veteran
					$result = mysql_query($query_update_veteran, $connection);
					if (!$result)
					{
	    			die ('Update Query Failed <br /> ' . mysql_error());
					}
					else
					{
//					print("Update Query Successful... ");
					}

					// Run Delete query	for Period of Service
					$result_pos = mysql_query($query_delete_pos, $connection);
					if (!$result_pos)
					{
	    			die ('Delete Query Failed <br /> ' . mysql_error());
					}
					else
					{
//					print("Deletee Query Successful... ");
					}

					// Run INSERT query for Period of Service
					if($branchcode1 and $highestrank1 and $branchcode1 != '00' and $highestrank1 != '00')
					{
						$branchcode = $branchcode1;
						$highestrank = $highestrank1;
						$eoddate = $eoddate1;
						$raddate = $raddate1;

						// build INSERT query for Period of Service				
						$query_insert_pos = "INSERT INTO period_of_service (veteran_id, branch_of_service_code, highest_rank, eod_date, rad_date) VALUES ('" . $vetid . "', '" . $branchcode . "', '" . $highestrank . "', '" . $eoddate . "', '" .  $raddate .	"')";
					
						$result_pos = mysql_query($query_insert_pos, $connection);
						if (!$result_pos)
						{
		  	  		die ('POS: Insert Query Failed <br /> ' . mysql_error());
						}
						else
						{
//						print("POS: Insert Query Successful... ");
						}
					}

					// Run INSERT query for Period of Service
					if($branchcode2 and $highestrank2 and $branchcode2 != '00' and $highestrank2 != '00')
					{
						$branchcode = $branchcode2;
						$highestrank = $highestrank2;
						$eoddate = $eoddate2;
						$raddate = $raddate2;

						// build INSERT query for Period of Service				
						$query_insert_pos = "INSERT INTO period_of_service (veteran_id, branch_of_service_code, highest_rank, eod_date, rad_date) VALUES ('" . $vetid . "', '" . $branchcode . "', '" . $highestrank . "', '" . $eoddate . "', '" .  $raddate .	"')";
					
						$result_pos = mysql_query($query_insert_pos, $connection);
						if (!$result_pos)
						{
		  	  		die ('POS: Insert Query Failed <br /> ' . mysql_error());
						}
						else
						{
//						print("POS: Insert Query Successful... ");
						}
					}
				}

				mysql_close($connection);						

		  	print("<div class='hero-unit'>");
			  print("<h1>Veteran Saved</h1>");
			  print("<hr />");
			  print("<p>");

				if($vetid == "0")
				{
	   			print("<a href='./editveteran.php?veteranid=$newvetid' class='btn btn-primary btn-large'>Return to Veteran</a>");
		  		print("&nbsp;");
		  	}
		  	else
		  	{
	   			print("<a href='./editveteran.php?veteranid=$vetid' class='btn btn-primary btn-large'>Return to Veteran</a>");
		  		print("&nbsp;");
		  	}

   			print("<a href='./addveteran.php' class='btn btn-primary btn-large'>Add Veteran</a>");
	  		print("&nbsp;");
   			print("<a href='./findveteran.php' class='btn btn-primary btn-large'>Find Veteran</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
			else
			{
		  	print("<div class='hero-unit'>");
			  print("<h1>Canceled</h1>");
			  print("<hr />");
			  print("<p>");

				if($vetid != "0")
				{
	   			print("<a href='./editveteran.php?veteranid=$vetid' class='btn btn-primary btn-large'>Return to Veteran</a>");
		  		print("&nbsp;");
		  	}

   			print("<a href='./addveteran.php' class='btn btn-primary btn-large'>Add Veteran</a>");
	  		print("&nbsp;");
   			print("<a href='./findveteran.php' class='btn btn-primary btn-large'>Find Veteran</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
		?>

	</div> <!-- /container -->
  </body>
</html>