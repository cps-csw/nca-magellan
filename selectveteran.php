<?php session_start(); ?>

<!DOCTYPE html>
<!-- Select Veteran to Assign to Decedent -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Assign Veteran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link href="./bootstrap/css/filtergrid.css" rel="stylesheet">

<!-- Reduce top/bottom padding since this is an action page without menu -->

  	<style type="text/css">
  		body	{	padding-top: 20px;
  						padding-bottom: 20px;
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

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/tablefilter.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>

		<!-- PHP Variables and Database Select -->
				
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());
			$cid = $_GET['caseid'];

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// build SELECT query for Interment Case
			$query_get_case = "SELECT * FROM interment_case WHERE id='" . $cid . "'";

			// Run SELECT query	
			$result_get_case = mysql_query($query_get_case, $connection);
			if (!$result_get_case)
			{
    		die ('CASE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("CASE: Select Query Successful... ");
			}			
	
			// Get Value from selected row		
			$row_get_case = mysql_fetch_array($result_get_case);
			if (!$row_get_case)
			{
	    	print("CASE: No Rows Found, try a lower case id number" . mysql_error());
	    	die("<body /><html />");
			}
			else
			{
//				print("CASE: Row Found... ");
			}

			// Get values to display at top of Assign Veteran page
			
			$caseownerid = $row_get_case['user_account_id'];			
			$stid = $row_get_case['user_station_id'];
			$cstatus = $row_get_case['case_status_code'];

			$decfname = $row_get_case['decedent_firstname'];
			$decmname = $row_get_case['decedent_middlename'];
			$declname = $row_get_case['decedent_lastname'];
			$decsuffix = $row_get_case['decedent_suffix'];
			$decssn = $row_get_case['decedent_ssn'];
			$decddate = $row_get_case['decedent_death_date'];
			$decreltovetcd = $row_get_case['decedent_rel_to_vet_code'];

			switch($decreltovetcd)
			{
			case "01":
			  $vetrelation="Veteran (self)";
			  break;
			case "02":
			  $vetrelation="Wife";
			  break;
			case "03":
			  $vetrelation="Husband";
			  break;
			case "04":
			  $vetrelation="Son (Minor Child)";
			  break;
			case "05":
			  $vetrelation="Daughter (Minor Child)";
			  break;
			default:
			  $vetrelation="Other";
			}

			$burialtype = $row_get_case['burial_type'];
			
			switch($burialtype)
			{
			case "01":
			  $burialtypevalue="First Interment";
			  break;
			case "02":
			  $burialtypevalue="Subsequent Interment";
			  break;
			case "03":
			  $burialtypevalue="Memorial";
			  break;
			case "04":
			  $burialtypevalue="Disinterment";
			  break;
			default:
			  $burialtypevalue="Unknown";
			}

			// build SELECT query for case_status_value
			$query_get_casestatusvalue = "SELECT case_status_value FROM case_status_code where case_status_code='" . $cstatus . "'";

			// Run SELECT query	against cemetery table
			$result_casestatusvalue = mysql_query($query_get_casestatusvalue, $connection);
			if (!$result_casestatusvalue)
			{
	   		die ('CASE STATUS VALUE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("CASE STATUS VALUE: Select Query Successful <br /><br />");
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

			// build SELECT query for Veterans
			$query_get_veteran = "SELECT * FROM veteran ORDER BY id ASC";

			// Run Select Query to get all Veterans
			$result_get_veteran = mysql_query($query_get_veteran, $connection);

			// *************************** Get Decedent_Veteran record *****************************
			// build SELECT query for decedent_gravesite
			$query_get_decedentveteran = "SELECT * FROM decedent_veteran WHERE interment_case_id='" . $cid . "'";

			// Run SELECT query	
			$result_decedentveteran = mysql_query($query_get_decedentveteran, $connection);
			if (!$result_decedentveteran)
			{
    		die ('DECEDENT_GRAVESITE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("DECEDENT_VETERAN: Select Query Successful... ");
			}			

			// Get Value from selected row		
			$row_decedentveteran = mysql_fetch_array($result_decedentveteran);
			if (!$row_decedentveteran)
			{
//	    	print("DECEDENT_VETERAN: No Rows Found, veteran has not been assigned" . mysql_error());
			}
			else
			{
//				print("DECEDENT_VETERAN: Row Found... ");
			}

			$decveteranid = $row_decedentveteran['veteran_id'];
			$verificationremark = $row_decedentveteran['verification_remark'];
			
//			print("dec veteran id: " . $decveteranid . "<br />");

		?>

		<!-- Build Form to show header info and display all Veterans -->

		<div class="container">
	    <h2>Assign Veteran</h2>
   		<p>This page is used to assign a Veteran to the Decedent.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** Assign Veteran Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="assignveteran.php">

		<!-- *********************** Hidden Fields ************************************* -->
		<input type="hidden" name="case-id" value="<?php print($cid); ?>">

		<!-- *********************** Case Information *************************** -->
		<div class="well">
			<span class="lead">Case Information</span>
			<br /><br />

		<table class="table table-bordered" style="background:white">
			<thead>
				<tr>
					<th>Decedent Name</th>
					<th>Relation to Veteran</th>
					<th>Decedent SSN</th>
					<th>Death Date</th>
					<th>Burial Type</th>
					<th>Case Status</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?php print($decfname); ?> <?php print($decmname); ?> <?php print($declname); ?> <?php print($decsuffix); ?></td>
					<td><?php print($vetrelation); ?>
					<td><?php print($decssn); ?>
					<td><?php print($decddate); ?>
					<td><?php print($burialtypevalue); ?>
					<td><?php print($cstatusvalue); ?>
			</tr>
		</table>
		</div>

			<!-- *********************** Verification Remark *************************** -->
			<!-- *** If no remark, any existing assignment will be removed           *** -->
			<!-- *********************************************************************** -->

			<div class="well">
				<span class="lead">Verification Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Remark</label>
							<p>
								<input type="text" class="span6" name="verification-remark" value="<?php print($verificationremark); ?>">
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Veteran Assignment *************************** -->
			<div class="well">
				<span class="lead">Select Veteran</span>
				<br /><br />			
				
				<div class="well" style="background:white">
				<table id="vettable" class="table">
					<thead>
						<tr>
							<th>Select</th>
							<th>Veteran ID</th>
							<th>Last Name</th>
							<th>First Name</th>
							<th>SSN</th>
							<th>Status</th>
							<th>Station</th>
							<th>User ID</th>
						</tr>
					</thead>
					<tbody>

		<?php
			// Loop through result set to build table			
			while($row_get_veteran = mysql_fetch_array($result_get_veteran))
			{
				$veteranowner = $row_get_veteran['user_account_id'];
				$stid = $row_get_veteran['user_station_id'];
				$veteranid = $row_get_veteran['id'];
				$vetlname = $row_get_veteran['veteran_lastname'];
				$vetfname = $row_get_veteran['veteran_firstname'];			
				$vetssn = $row_get_veteran['veteran_ssn'];
				$veteranstatus = $row_get_veteran['veteran_status_code'];
				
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

				if($veteranid == $decveteranid)
				{
					print("<tr class='warning'>");
				}
				else
				{
					print("<tr>");
				}

				print("<td><input type='radio' name='optionVeteran' value='$veteranid' ");
				if ($veteranid == $decveteranid) print("checked>");
				print("</td>");

	      print("<td>" . "000" . $veteranid . "</td>");
  	    print("<td>$vetlname</td>");
    	  print("<td>$vetfname</td>");
	      print("<td>$vetssn</td>");
  	    print("<td>$veteranstatusdesc</td>");
				print("<td>$stid</td>");
				print("<td>$veteranownername</td>");
    	  print("</tr>");
    	}
			mysql_close($connection);						
		?>

		</tbody>
	</table>

		<script>
		//	<![CDATA[
		var vettable_props =
			{
				col_0: "none",
				btn: true,
				btn_text:"go",
				enter_key: false,
				col_width: ["8%", "10%", "12%", "12%", "12%", "12%", "10%", "20%"],
				paging: false,
				paging_length: 10,
				rows_counter: true,
				rows_counter_text: "Total rows: ",
				btn_reset: true,
				bnt_reset_text: "Clear all "
			};
		setFilterGrid( "vettable", vettable_props );
		//	]]>
		</script>

		</div>
		</div>  <!-- /container -->

			<!-- *********************** Form Actions *************************** -->
      <div class="form-actions">
				<input class="btn btn-primary" type="submit" name="submit" value="Assign">
				<input class="btn btn-primary" type="submit" name="submit" value="Create New Veteran">
				<input class="btn" type="submit" name="submit" value="Cancel">
      </div>

		  </form>

		<!-- New HTML5 tag: footer -->
		<div class="container">
			<hr />
			<footer>
  			<p>Copyright (c) 2013 by Chuck Sylvester</p>
			</footer>
		</div>
		
  </body>
</html>