<?php session_start(); ?>

<!DOCTYPE html>
<!-- Typical HTML file provided by the Bootstrap Getting Started site -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Find Veteran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link href="./bootstrap/css/filtergrid.css" rel="stylesheet">

  	<style type="text/css">
  		body	{	padding-top: 60px;
  						padding-bottom: 18px;
  						background-color: <?php print($_SESSION['fav_color']); ?>;
  					}
  	</style>
  	
		<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="./bootstrap/js/html5.js"></script>
    <![endif]-->

  </head>
  <body>
		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>

		<!-- Include Menu Template Code from Include File -->
		<?php include "./menu-case-inc.php"; ?>  

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/tablefilter.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>

		<div class="container">
	    <h2>Find Veteran</h2>
   		<p>This page is used to find and edit a Veteran record.<br /><br /></p>
		</div> <!-- container -->

<!-- ********************** List Filter ******************** -->
		<div class="container">
			<form class="form-inline">

			<div class="well">
				<span class="lead">Filter by Table Column</span>
				<br /><br />			
				
<!-- ********************** Retrieve and Present List of Veterans in a Table ******************** -->
				<div class="well" style="background:white">

		<!-- PHP Variables and Database Select -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
//			$footername = "Chuck Sylvester";  (deprecated, remove after testing)
			$cid = 0;
			$cid = $_GET['caseid'];
			
			// build SELECT query for username
			$query_get_veterans = "SELECT * FROM veteran ORDER BY id ASC";

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";

			// Create table and header row
			print("<table id='findVeteran' class='table'>");
			print("<thead>");
			print("<tr>");

// ***************** If no case selected, don't show the Assign Veteran column ****************
			if ($cid != 0)
			{
				print("<th>Assign</th>");
			}
			print("<th>Veteran ID</th>");
      print("<th>Last Name</th>");
      print("<th>First Name</th>");
      print("<th>SSN</th>");
      print("<th>Status</th>");
      print("<th>Station</th>");
			print("<th>User ID</th>");
			print("</tr>");
      print("</thead>");
      print("<tbody>");

			// Run Select Query to Get all Cases
			$result = mysql_query($query_get_veterans, $connection);

			// Loop through result set to build table			
			while($row = mysql_fetch_array($result))
			{
				$veteranowner = $row['user_account_id'];
				$stid = $row['user_station_id'];
				$veteranid = $row['id'];
				$vetlname = $row['veteran_lastname'];
				$vetfname = $row['veteran_firstname'];			
				$vetssn = $row['veteran_ssn'];
				$veteranstatus = $row['veteran_status_code'];
				
				switch ($veteranstatus)
				{
				case 00:
				  $veteranstatusdesc="New";
			  	break;
				case 01:
			  	$veteranstatusdesc="Established";
				  break;
				case 02:
				  $veteranstatusdesc="Authorized";
				  break;
				case 03:
				  $veteranstatusdesc="Eligible";
			  	break;
				case 04:
				  $veteranstatusdesc="Suspended";
				  break;
				case 05:
				  $veteranstatusdesc="Denied";
				  break;
				case 06:
				  $veteranstatusdesc="Complete";
				  break;
				default:
				  $veterantatusdesc="Other";
				}

				// build SELECT query for User Name associated with selected case
				$query_veteran_owner = "SELECT username FROM user_account WHERE id='" . $veteranowner . "'";

				// Run SELECT query	against user_profile
				$result2 = mysql_query($query_veteran_owner, $connection);
				if (!$result2)
				{
	    		die ('Select Query Failed: ' . mysql_error());
				}
				else
				{
//					print("<br />Select Query Successful <br /><br />");
				}			

				// Get Value from selected row		
				$row2 = mysql_fetch_array($result2);
				if (!$row2)
				{
		    	print("No Rows Found" . mysql_error());
	  	  	print("<br /><br />");
				}
				else
				{
//					print("Row Found");
//				  print("<br /><br />");
				}			

				$veteranownername = $row2['username'];

	      print("<tr>");

// ***************** If no case selected, don't show the Assign Veteran column ****************
				if($cid != 0)
				{
					print("<td><a class='btn btn-info btn-mini' href='./assignveteran.php?caseid=$cid&veteranid=$veteranid'");
					print("><i class='icon-user'></i></a></td>");
				}

	      print("<td><a href='./editveteran.php?veteranid=$veteranid'>0000$veteranid</a></td>");
  	    print("<td>$vetlname</td>");
    	  print("<td>$vetfname</td>");
	      print("<td>$vetssn</td>");
  	    print("<td>$veteranstatusdesc</td>");
				print("<td>$stid</td>");
				print("<td>$veteranownername</td>");
    	  print("</tr>");
    	}
	
	    print("</tbody>");
  	  print("</table>");

			mysql_close($connection);						
		?>

		<script>
		//	<![CDATA[
		var findveteran_props =
			{
				btn: true,
				btn_text:"go",
				enter_key: false,
				col_width: ["10%", "15%", "15%", "15%", "15%", "10%", "20%"],
					rows_counter: true,
					rows_counter_text: "Total rows: ",
					btn_reset: true,
					bnt_reset_text: "Clear all "
			};
		setFilterGrid( "findVeteran", findveteran_props );
		//	]]>
		</script>

		</div>
		</form>
		</div>  <!-- /container -->

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./include/footer-inc.php";
		?>
		
  </body>
</html>