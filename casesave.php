<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Case to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Save Case</title>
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
			$stid = $_POST['station'];

			$cid = $_POST['case-id'];
			$cdate = $_POST['contact-date'];
			$ctime = $_POST['contact-time'];
			$cstatus = $_POST['case-status-code'];

			$decfname = $_POST['decedent-fname'];
			$decmname = $_POST['decedent-mname'];
			$declname = $_POST['decedent-lname'];
			$decsuffix = $_POST['decedent-suffix'];
			$decssn = $_POST['decedent-ssn'];
			$decgendercd = $_POST['decedent-gender'];
			$decbdate = $_POST['decedent-birth-date'];
			$decddate = $_POST['decedent-death-date'];

			$decreltovetcd = $_POST['relation-to-veteran'];
			$decactiveduty = isset($_POST['decedent-active-duty']) ? 1 : 0;

			$deccapitalcrime = $_POST['decedent-capital-crime'];
			$decpersoninterest = $_POST['decedent-person-interest'];
			$decsexualcriminal = $_POST['decedent-sexual-criminal'];
			$docrev = isset($_POST['documents-reviewed']) ? 1 : 0;
						
			$fhid = $_POST['funeral-home-id'];
			$fhfname = $_POST['funeral-home-firstname'];
			$fhlname = $_POST['funeral-home-lastname'];
			$fhphone = $_POST['funeral-home-phone'];
			$fhfax = $_POST['funeral-home-fax'];
			$fhemail = $_POST['funeral-home-email'];
			$fhnoemail = isset($_POST['funeral-home-no-email']) ? 1 : 0;
			$fhaddress1 = $_POST['funeral-home-address-line1'];
			$fhaddress2 = $_POST['funeral-home-address-line2'];
			$fhaddresscity = $_POST['funeral-home-address-city'];
			$fhaddressstate = $_POST['funeral-home-address-state'];
			$fhaddresszip = $_POST['funeral-home-address-zipcode'];
			$fhaddresscountry = $_POST['funeral-home-address-country'];
			$fhaddressoption = $_POST['funeral-home-address-option'];
			
			$nokfname = $_POST['nok-fname'];
			$nokmname = $_POST['nok-mname'];
			$noklname = $_POST['nok-lname'];
			$noksuffix = $_POST['nok-suffix'];
			$nokreltodeccd = $_POST['nok-rel-to-decedent'];
			$nokssn = $_POST['nok-ssn'];
			$nokphone = $_POST['nok-phone'];
			$nokfax = $_POST['nok-fax'];
			$nokemail = $_POST['nok-email'];
			$noknoemail = isset($_POST['nok-no-email']) ? 1 : 0;
			$nokaddress1 = $_POST['nok-address-line1'];
			$nokaddress2 = $_POST['nok-address-line2'];
			$nokaddresscity = $_POST['nok-address-city'];
			$nokaddressstate = $_POST['nok-address-state'];
			$nokaddresszip = $_POST['nok-address-zipcode'];
			$nokaddresscountry = $_POST['nok-address-country'];
			$nokaddressoption = $_POST['nok-address-option'];

			$cemeteryofchoice = $_POST['cemetery-of-choice'];
			$burialtype = $_POST['burial-type'];
			$remainstype = $_POST['remains-type'];
			$casketurnsize = $_POST['casket-urn-size'];
			$casketurnsizeother = $_POST['casket-urn-size-other'];
			$linertype = $_POST['liner-type'];

			$militaryhonors = $_POST['military-honors'];
			$religiousemblem = $_POST['religious-emblem'];
			$homerecordinservicearea = $_POST['home-record-in-service-area'];
			$homerecordcountry = $_POST['home-record-country'];
			$homerecordoption = $_POST['home-record-option'];
			$homerecordcity = $_POST['home-record-city'];
			$homerecordstate = $_POST['home-record-state'];
			$homerecordzipcode = $_POST['home-record-zipcode'];

			$cremarks = $_POST['case-remarks'];
			$action = $_POST['submit'];

			if($action == "Save")
			{			
				$transdate = date("Y-m-d");
				$transtime = date("H:i:s", time());
				
				if($cid == "0")
				{
					// Update Case Status Code to reflect Established (later add some logic)
					$cstatus = "02";
									
			 		// Include MySQL server and Magellan database connection Include File
					include "./dbconnect-inc.php";

			 		// Include Interment Case Save Include File
					include "./casesave-inc.php";

					// Transaction Type = New Case (though we can't store a transaction prior to getting case id
					$transtypecode = "01";

					// Run INSERT query	
					$result = mysql_query($query_insert_case, $connection);
					if (!$result)
					{
	    			die ('Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("Insert Query Successful... ");
							$newcaseid = mysql_insert_id();
					}
				}
				else
				{
			 		// Include MySQL server and Magellan database connection Include File
					include "./dbconnect-inc.php";

			 		// Include Interment Case Save Include File
					include "./casesave-inc.php";
					
					require "include/util.php";

					// Transaction Type = Edit Case (we have a case id, so we can add a transaction rcord)
					$transtypecode = "02";

					// Run UPDATE query	
					$result = mysql_query($query_update_case, $connection);
					if (!$result)
					{
		    		die ('Update Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("Update Query Successful... ");
					}

					/**** Update document titles ****/
					function is_doctitle($name)
					{
						return strpos($name, 'doctitle-') !== FALSE;
					}
					function strip_doctitle($name)
					{
						return substr($name, strlen('doctitle-'));
					}
					// Note that we have to use getRealPost() because PHP replaces '.' with '_' in 
					// $_POST.
					foreach (getRealPost() as $key => $value)
					{
						if (is_doctitle($key))
						{
							$filename = strip_doctitle($key);
							// TODO: ugly stop-gap, port to PDO.
							$result = mysql_query("UPDATE document SET title = '" . $value . "' WHERE filename = '" . $filename . "'");
							print('<!-- Updated doc ' . $filename . ' title to ' . $value . ' -->');
						}
					}

					// **************************** Log Case Transaction ********************
					// Build Insert Query for Case Transaction
					$query_insert_casetransaction = "INSERT INTO case_transaction (interment_case_id, user_account_id, trans_type_code, trans_date, trans_time, case_status_code) VALUES ('" . $cid . "', '" . $uid . "', '" . $transtypecode . "', '" . $transdate . "', '" . $transtime . "', '" . $cstatus . "')";

					// Run INSERT query
					$result2 = mysql_query($query_insert_casetransaction, $connection);
					if (!$result2)
					{
		  			die ('Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("Insert Query Successful... ");
					}
				}

				mysql_close($connection);						

		  	print("<div class='hero-unit'>");
			  print("<h1>Case Saved</h1>");
			  print("<hr />");
			  print("<p>");

				if($cid == "0")
				{
	   			print("<a href='./editcase.php?caseid=$newcaseid' class='btn btn-primary btn-large'>Return to Case</a>");
		  		print("&nbsp;");
		  	}
		  	else
		  	{
	   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
		  		print("&nbsp;");
		  	}
		  	
   			print("<a href='./newcase.php' class='btn btn-primary btn-large'>New Case</a>");
	  		print("&nbsp;");
   			print("<a href='./mycases.php' class='btn btn-primary btn-large'>My Cases</a>");
	  		print("&nbsp;");
   			print("<a href='./findcase.php' class='btn btn-primary btn-large'>Find Case</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}

			else if($action == "Reassign")
			{
		  	print("<div class='hero-unit'>");
			  print("<h1>Reassign</h1>");
			  print("<hr />");
			  print("This functionality not yet implemented<br />Planned for next sprint");
			  print("<hr />");
			  print("<p>");

				if($cid != "0")
				{
	   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
		  		print("&nbsp;");
		  	}
   			print("<a href='./newcase.php' class='btn btn-primary btn-large'>New Case</a>");
	  		print("&nbsp;");
   			print("<a href='./mycases.php' class='btn btn-primary btn-large'>My Cases</a>");
	  		print("&nbsp;");
   			print("<a href='./findcase.php' class='btn btn-primary btn-large'>Find Case</a>");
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

				if($cid != "0")
				{
	   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
		  		print("&nbsp;");
		  	}

   			print("<a href='./newcase.php' class='btn btn-primary btn-large'>New Case</a>");
	  		print("&nbsp;");
   			print("<a href='./mycases.php' class='btn btn-primary btn-large'>My Cases</a>");
	  		print("&nbsp;");
   			print("<a href='./findcase.php' class='btn btn-primary btn-large'>Find Case</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
		?>

	</div> <!-- /container -->
  </body>
</html>
