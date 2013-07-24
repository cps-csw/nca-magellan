<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Resource to Database` -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Save Resource</title>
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

			$resourceid = $_POST['resource-id'];
			$cemeteryid = $_POST['station-number'];
			$resourcename = $_POST['resource-name'];
			$resourcetypecode = $_POST['resource-type'];
			$resourcestatuscode = $_POST['resource-status'];
			$resourceremarks = $_POST['resource-remarks'];

			$action = $_POST['submit'];

			if($action == "Save")
			{
				// build UPDATE query for resource
				$query_update_resource = "UPDATE resource SET cemetery_id='" . $cemeteryid . "'" . ", resource_name='" . $resourcename . "'" . ", resource_type_code='" . $resourcetypecode . "'" . ", resource_status_code='" . $resourcestatuscode . "'" . ", resource_remarks='" . $resourceremarks . "' WHERE id='" . $resourceid . "'";

	 			// Include MySQL server and Magellan database connection Include File
				include "./dbconnect-inc.php";

				// Run UPDATE query	
				$result = mysql_query($query_update_resource, $connection);
				if (!$result)
				{
	  	  	die ('Select Query Failed: ' . mysql_error());
				}
				else
				{
//					print("RESOURCE: Update Query Successful... ");
				}
	
				mysql_close($connection);
				
		  	print("<div class='hero-unit'>");
			  print("<h1>Resource Saved</h1>");
			  print("<hr />");
			  print("<p>");
   			print("<a href='./editcemetery.php' class='btn btn-primary btn-large'>Edit Cemetery</a>");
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
   			print("<a href='./editcemetery.php' class='btn btn-primary btn-large'>Edit Cemetery</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
		?>

	</div> <!-- /container -->
  </body>
</html>
