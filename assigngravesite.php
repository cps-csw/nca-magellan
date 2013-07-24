<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Assigned Decedent-Gravesite to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Assign Gravesite</title>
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
			$gravesiteid = $_POST['optionGravesite'];

			$containertype = $_POST['gravesite-container'];
			$gravedepth = $_POST['grave-depth'];
			$burialposition = $_POST['burial-position'];
			$oversizetext = $_POST['oversize-text'];
			$contractactivity = isset($_POST['contract-activity']) ? 1 : 0;

			$action = $_POST['submit'];

			if($action == "Save")
			{
		 		// Include MySQL server and Magellan database connection Include File
				include "./dbconnect-inc.php";
				
// ****************** Remove existing decedent_gravesite record, if exists  **************
				// Build DELETE query for decedent_gravesite
				$query_delete_decgravesite = "DELETE FROM decedent_gravesite WHERE case_id='" . $cid . "'";

				// Run Delete query	for decedent_gravesite
					$result_delete_decgravesite = mysql_query($query_delete_decgravesite, $connection);
					if (!$result_delete_decgravesite)
					{
	    			die ('DEC GRAVESITE: Delete Query Failed <br /> ' . mysql_error());
					}
					else
					{
//					print("DEC GRAVESITE: Delete Query Successful... ");
					}

// ****************** Insert decedent_gravesite record (if we have a few key values) **************
				if($containertype and $gravedepth and $burialposition and $containertype != '00' and $gravedepth != '00' and $burialposition != '00')
				{				
					$transtypecode = "07"; // Assigned Gravesite
					
					// build INSERT query for decedent_gravesite				
					$query_insert_decgravesite = "INSERT INTO decedent_gravesite (case_id, gravesite_id, container_type, grave_depth, burial_position, oversize_text, contract_activity) VALUES ('" . $cid . "', '" . $gravesiteid . "', '" . $containertype . "', '" . $gravedepth . "', '" .  $burialposition . "', '" . $oversizetext . "', '" . $contractactivity .	"')";

					// Run INSERT query for decedent_gravesite					
					$result_insert_decgravesite = mysql_query($query_insert_decgravesite, $connection);
					if (!$result_insert_decgravesite)
					{
	  	  		die ('DEC GRAVESITE: Insert Query Failed <br /> ' . mysql_error());
					}
					else
					{
//						print("DEC GRAVESITE: Insert Query Successful... ");
					}
				}
				else
				{
					$transtypecode = "08"; // Un-Assign Gravesite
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
//					print("Insert Query Successful... ");
				}
				
		  	print("<div class='hero-unit'>");
			  print("<h1>Gravesite Assigned</h1>");
			  print("<hr />");
			  print("<p>");
   			print("<a href='./editcase.php?caseid=$cid' class='btn btn-primary btn-large'>Return to Case</a>");
				print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");

				mysql_close($connection);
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