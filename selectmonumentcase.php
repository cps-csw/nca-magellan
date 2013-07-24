<?php session_start(); ?>

<!DOCTYPE html>
<!-- Assign a Gravesite to a Case/Decedent -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | New Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link href="./bootstrap/css/filtergrid.css" rel="stylesheet">

<!-- Reduce top/bottom padding since this is an action page without menu -->

  	<style type="text/css">
  		body						{	padding-top: 20px;
  											padding-bottom: 18px;
  											background-color: <?php print($_SESSION['fav_color']); ?>;
  										}
			.submit-error		{	color: red;
														padding-left: 10px;
														padding-right: 10px;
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
    <script src="./bootstrap/js/jquery191.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/tablefilter.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>
    <script src="./bootstrap/js/ncamagellan-memorial.js"></script>

		<!-- PHP Variables and Database Select -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$footername = "Chuck Sylvester";
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());
			$cid = $_GET['caseid'];

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// build SELECT query for Cemetery Name for User Station (later, include all associated cemeteries for user)
			$query_get_cemeteryname = "SELECT cemetery_name FROM cemetery where cemetery_station_number='" . $ustation . "'";

			// Run SELECT query	against cemetery table
			$result_get_cemeteryname = mysql_query($query_get_cemeteryname, $connection);
			if (!$result_get_cemeteryname)
			{
	   		die ('CEMETERY NAME: Select Query Failed: ' . mysql_error());
			}
			else
			{
//					print("CEMETERY NAME: Select Query Successful <br /><br />");
			}			

			// Get Value from selected row		
			$row_cemeteryname = mysql_fetch_array($result_get_cemeteryname);
			if (!$row_cemeteryname)
			{
	    	print("CEMETERY NAME: No Rows Found" . mysql_error());
	 	  	print("<br /><br />");
			}
			else
			{
//				print("CEMETERY NAME: Row Found <br />");
			}			

			$cemeteryname = $ustation . "&nbsp;&nbsp;" . $row_cemeteryname['cemetery_name'];
	
			// *********** Get Interment Case records for User's Station Number(s) **************
			// ** Only include cases that DO NOT have a decedent_monument record
			// ** Join with decedent_veteran table to get Veteran ID (filter out if no veteran)
			// ** Join with decedent_gravesite table to get Site ID (filter out if no gravesite)
			// ** We will use veteran_id later to ensure eligibility
			// **********************************************************************************		
			
			// build SELECT query for Qualified Cases
			$query_get_case ="
			SELECT id, decedent_lastname, decedent_firstname, decedent_ssn, decedent_death_date, case_status_code, veteran_id, gravesite_id
			FROM interment_case
			INNER JOIN decedent_veteran ON interment_case.id = decedent_veteran.interment_case_id
			INNER JOIN decedent_gravesite ON interment_case.id = decedent_gravesite.case_id
			WHERE cemetery_of_choice='" . $ustation . "' and interment_case.id NOT IN (select case_id FROM decedent_monument)
			ORDER BY id";

			// Run SELECT query
			$result_get_case = mysql_query($query_get_case, $connection);
			if (!$result_get_case)
			{
	    	die ('CASE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("CASE: Select Query Successful <br /><br />");
			}	
		?>

		<div class="container">
	    <h2>New Application</h2>
   		<p>This page is used to select an authorized case as the first step in ordering a Monument.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** Assign Gravesite Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="newmonumentapp.php">

		<!-- *********************** Hidden Fields *************************** -->
		<!-- (not sure what we need yet...)
		<input type="hidden" name="case-id" value="<?php print($cid); ?>">
		<input type="hidden" name="gravesite-id" value="<?php print($decgravesiteid); ?>">
		-->
		
			<!-- *********************** Gravesite Assignment *************************** -->
			<div class="well">
				<span class="lead">Authorized Interment Case</span>
				<br />
				<h4><?php print($cemeteryname); ?></h4>
				<br />
				
				<div class="well" style="background:white">
				<table id="casetable" class="table">
					<thead>
						<tr>
							<th>&nbsp;</th>
							<th>Case ID</th>
							<th>Last Name</th>
							<th>First Name</th>
							<th>SSN</th>
							<th>Death Date</th>
							<th>Eligible Veteran</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>

				<?php
					// Loop through result set to build case table
					while($row_case = mysql_fetch_array($result_get_case))
					{
						if (!$row_case)
						{
			  	  	print("CASE: No Rows Found" . mysql_error());
	  		  		print("<br /><br />");
						}
						else
						{
							$caseid = $row_case['id'];
							$declastname = $row_case['decedent_lastname'];
							$decfirstname = $row_case['decedent_firstname'];
							$decssn = $row_case['decedent_ssn'];
							$decdeathdate = $row_case['decedent_death_date'];

							$veteranid = $row_case['veteran_id'];
							// build SELECT query for Veteran Lastname, Firstname
							$query_get_veteranname = "SELECT veteran_lastname, veteran_firstname FROM veteran where id='" . $veteranid . "'";

							// Run SELECT query
							$result_get_veteranname = mysql_query($query_get_veteranname, $connection);
							if (!$result_get_veteranname)
							{
					   		die ('VETERAN NAME: Select Query Failed: ' . mysql_error());
							}
							else
							{
//								print("VETERAN NAME: Select Query Successful <br /><br />");
							}			

							// Get Value from selected row		
							$row_veteranname = mysql_fetch_array($result_get_veteranname);
							if (!$row_veteranname)
							{
					    	print("VETERAN NAME: No Rows Found" . mysql_error());
	 	 					 	print("<br /><br />");
							}
							else
							{
//								print("VETERAN NAME: Row Found <br />");
							}			

							$veteranname = $row_veteranname['veteran_lastname'] . ", " . $row_veteranname['veteran_firstname'];

							$casestatuscode = $row_case['case_status_code'];

							// update select query to do dynamic join for code value
							
							switch($casestatuscode)
							{
							case "01":
							  $casestatusvalue="New";
							  break;
							case "02":
							  $casestatusvalue="Established";
							  break;
							case "03":
							  $casestatusvalue="Approved";
							  break;
							case "06":
							  $casestatusvalue="Authorized";
							  break;
							case "07":
							  $casestatusvalue="Eligible";
							  break;
							default:
							  $casestatusvalue="Other";
							}

							print("<tr>");
							print("<td><input type='radio' id='option-case' name='option-case' value='$caseid'></td>");
							print("<td>000" . $caseid . "</td>");
							print("<td>$declastname</td>");
							print("<td>$decfirstname</td>");
							print("<td>$decssn</td>");
							print("<td>$decdeathdate</td>");
							print("<td>$veteranname</td>");
							print("<td>$casestatusvalue</td>");
							print("</tr>");
						}			
					}
					mysql_close($connection);
?>
					</tbody>
				</table>

		<script>
		//	<![CDATA[
		var casetable_props =
			{
				col_0: "none",
				btn: true,
				btn_text:"go",
				enter_key: false,
				col_width: ["5%", "11%", "12%", "12%", "11%", "11%", "18%", "20%"],
				paging: false,
				paging_length: 10,
				rows_counter: true,
				rows_counter_text: "Total rows: ",
				btn_reset: true,
				bnt_reset_text: "Clear all "
			};
		setFilterGrid( "casetable", casetable_props );
		//	]]>
		</script>
		
		</div>
		</div>

			<!-- *********************** Form Actions *************************** -->
      <div class="form-actions">
				<input class="btn btn-primary" id="submit" type="submit" name="submit" value="Select">
				<input class="btn" type="submit" name="submit" value="Cancel">
				<span class="submit-error">*Please Select a Case*</span>
      </div>

		  </form>
		</div>

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./footer-inc.php";
		?>
		
  </body>
</html>