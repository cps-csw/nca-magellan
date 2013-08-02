<?php session_start(); ?>

<!DOCTYPE html>
<!-- Typical HTML file provided by the Bootstrap Getting Started site -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Find Case</title>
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
	    <h2>Find Case</h2>
   		<p>This page is used to identify and continue working with a case.<br /><br /></p>
		</div> <!-- container -->

<!-- ********************** List Filter ******************** -->
		<div class="container">
			<form class="form-inline">
		
			<div class="well">
				<span class="lead">Filter by Table Column</span>
				<br /><br />			
				
<!-- ********************** Retrieve and Present List of Cases in a Table ******************** -->
				<div class="well" style="background:white">

				<!-- PHP Variables and Database Select -->
				<?php
					$uid = $_SESSION['user_id'];
					$uname = $_SESSION['user_name'];
//					$footername = "Chuck Sylvester";  (deprecated, remove after testing)
					$cid = $_GET['caseid'];

					// build SELECT query for username
					$query_get_mycases = "SELECT * FROM interment_case ORDER BY id ASC";

			 		// Include MySQL server and Magellan database connection Include File
					include "./dbconnect-inc.php";

					// Create table and header row
					print("<table id='findCase' class='table'>");
					print("<thead>");
					print("<tr>");
					print("<th>Case ID</th>");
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
					$result = mysql_query($query_get_mycases, $connection);

					// Loop through result set to build table
					while($row = mysql_fetch_array($result))
					{
						$caseowner = $row['user_account_id'];
						$declname = $row['decedent_lastname'];
						$decfname = $row['decedent_firstname'];			
						$decssn = $row['decedent_ssn'];
						$casestatus = $row['case_status_code'];
						$stid = $row['user_station_id'];
						$caseid = $row['id'];

					// build SELECT query for case_status_value
					$query_get_casestatusvalue = "SELECT case_status_value FROM case_status_code where case_status_code='" . $casestatus . "'";

					// Run SELECT query	against case_status_code table
					$result_casestatusvalue = mysql_query($query_get_casestatusvalue, $connection);
					if (!$result_casestatusvalue)
					{
	    			die ('CASE STATUS VALUE: Select Query Failed: ' . mysql_error());
					}
					else
					{
//						print("CASE STATUS VALUE: Select Query Successful <br /><br />");
					}			

			// Get Value from selected row		
			$row_casestatusvalue = mysql_fetch_array($result_casestatusvalue);
			if (!$row_casestatusvalue)
			{
	    	print("case status value: No Rows Found" . mysql_error());
  	  	print("<br /><br />");
			}
			else
			{
//				print("CASE STATUS VALUE: Row Found <br />");
			}			

			$cstatusvalue = $row_casestatusvalue['case_status_value'];

				// build SELECT query for User Name associated with selected case
				$query_case_owner = "SELECT username FROM user_account WHERE id='" . $caseowner . "'";

				// Run SELECT query	against user_profile
				$result2 = mysql_query($query_case_owner, $connection);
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

				$caseownername = $row2['username'];

	      print("<tr>");
	      print("<td><a href='./editcase.php?caseid=$caseid'>0000$caseid</a></td>");
  	    print("<td>$declname</td>");
    	  print("<td>$decfname</td>");
	      print("<td>$decssn</td>");
  	    print("<td>$cstatusvalue</td>");
				print("<td>$stid</td>");
				print("<td>$caseownername</td>");
    	  print("</tr>");
    	}
	
	    print("</tbody>");
  	  print("</table>");

			mysql_close($connection);				
		?>

		<script>
		//	<![CDATA[
		var findcase_props =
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
		setFilterGrid( "findCase", findcase_props );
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