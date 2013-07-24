<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Assigned Decedent-Veteran to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Assign Veteran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Le styles -->
    <link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    
    <style type="text/css">
      body	{
       				padding-top: 40px;
		        	padding-bottom: 40px;
	    	  	  background-color: <?php print($_SESSION['fav_color']); ?>;
						}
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

			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());

			$cid = $_POST['case-id'];
			$veteranid = $_POST['optionVeteran'];
			
			$verificationremark = $_POST['verification-remark'];
			
			$action = $_POST['submit'];

			if($action == "Assign")
			{
		 		// Include MySQL server and Magellan database connection Include File
				include "./dbconnect-inc.php";

// ****************** Remove existing decedent_veteran record, if exists  **************
				// Build DELETE query for decedent_veteran
				$query_delete_decveteran = "DELETE FROM decedent_veteran WHERE interment_case_id='" . $cid . "'";

				// Run Delete query	for decedent_veteran
					$result_delete_decveteran = mysql_query($query_delete_decveteran, $connection);
					if (!$result_delete_decveteran)
					{
	    			die ('DEC VETERAN: Delete Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("DEC VETERAN: Delete Query Successful... ");
					}

// ****************** Insert decedent_veteran record (if we have a few key values) **************
				if($verificationremark)
				{				
					$transtypecode = "03"; // Assigned Veteran
					
					// build INSERT query for decedent_veteran
					$query_insert_decveteran = "INSERT INTO decedent_veteran (interment_case_id, veteran_id, user_account_id, create_date, create_time, verification_remark) VALUES ('" . $cid . "', '" . $veteranid . "', '" . $uid . "', '" . $createdate . "', '" . $createtime . "', '" .  $verificationremark . "')";

					// Run INSERT query for decedent_veteran			
					$result_insert_decveteran = mysql_query($query_insert_decveteran, $connection);
					if (!$result_insert_decveteran)
					{
	  	  		die ('DEC VETERAN: Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("DEC VETERAN: Insert Query Successful... ");
					}
				}
				else
				{
					$transtypecode = "04"; // Un-Assign Veteran
				}

// *************************** Log Transaction to Case Trasaction table *******************

				// Build Insert Query for Case Transaction (case_status_code still hardcooded)
				$query_insert_casetransaction = "INSERT INTO case_transaction (interment_case_id, user_account_id, trans_type_code, trans_date, trans_time, case_status_code) VALUES ('" . $cid . "', '" . $uid . "', '" . $transtypecode . "', '" . $createdate . "', '" . $createtime . "', '03')";

				// Run INSERT query
				$result2 = mysql_query($query_insert_casetransaction, $connection);
				if (!$result2)
				{
	  			die ('Insert Query Failed <br /> ' . mysql_error());
				}
				else
				{
//					print("CASE TRANSACTION: Insert Query Successful... ");
				}
		
		  	print("<div class='hero-unit'>");
			  print("<h1>Veteran Assigned</h1>");
			  print("<hr />");
			  print("<p>");
   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
				print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");

				mysql_close($connection);
			}
			else if($action == "Create New Veteran")
			{
		  	print("<div class='hero-unit'>");
			  print("<h1>Create New Veteran</h1>");
			  print("<hr />");
			  print("This functionality not yet implemented<br />Please add new veteran from option below or from main menu<br />Then assign to case");
			  print("<hr />");
			  print("<p>");
   			print("<a href='./addveteran.php' class='btn btn-primary btn-large'>Add Veteran</a>");
				print("&nbsp;");
   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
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
   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
				print("&nbsp;");
   		  print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");	    	
			}
		?>

	</div> <!-- /container -->
  </body>
</html>