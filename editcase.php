<?php session_start(); ?>

<!DOCTYPE html>
<!-- Display and edit an existing Interment Case -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Edit Case</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
  	<link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link href="./bootstrap/css/jquery-ui-1.10.3.custom.css" rel="stylesheet">

  	<style type="text/css">
  		body		{	padding-top: 60px;
  							padding-bottom: 20px;
  							background-color: <?php print($_SESSION['fav_color']); ?>;	}
			.submit-error, .decedent-fname-error, .decedent-lname-error,
			.decedent-ssn-error	{	color: red;
														padding-left: 10px;
														padding-right: 10px;	}
  	</style>
  	
		<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="./bootstrap/js/html5.js"></script>
    <![endif]-->

		<script>
    	function changeImage(a)
    	{
      	document.getElementById("emblemPreview").src="./image/emblem" + a + ".png";
	    }
		</script>

  </head>
  <body>
		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>

 		<!-- Include Menu Template Code from Include File -->
		<?php include "./menu-case-inc.php"; ?>

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="./bootstrap/js/jquery191.js"></script>
    <script src="./bootstrap/js/jquery-ui-1.10.3.custom.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>
    <script src="./bootstrap/js/ncamagellan-caseedit.js"></script>

		<!-- PHP Functions -->
		<?php
			// Calculate Decedent Age
			function calculateAge($bdate, $ddate)
			{
				$byear = date("Y", strtotime($bdate));
				$bmonth = date("m", strtotime($bdate));
				$bday = date("d", strtotime($bdate));

				$dyear = date("Y", strtotime($ddate));
				$dmonth = date("m", strtotime($ddate));
				$dday = date("d", strtotime($ddate));
								
				$yeardiff = $dyear - $byear;

				if($dmonth < $bmonth)
				{
					$yeardiff -= 1;
				}
				else if($dmonth == $bmonth and $dday < $bday)
				{
					$yeardiff -=1;
				}

				return($yeardiff);
			}

		// convert database format (yyyy-mm-dd) to form display format (mm/dd/yyyy)
		function convertDate($date1)
		{
			$date2 = date_create($date1);
			$date3 = date_format($date2, 'm/d/Y');
			return($date3);
		}
		?>

		<?php
			$newdate = convertDate('2012-05-15');
		?>

		<!-- PHP Variables and Database Select -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
//			$footername = "Chuck Sylvester";  (deprecated, remove after testing)
			$cdate = date("Y-m-d");
			$ctime = date("H:i:s", time());
			$cid = $_GET['caseid'];

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// build SELECT query for Interment Case
			$query_get_case = "SELECT * FROM interment_case WHERE id='" . $cid . "'";

			// Run SELECT query	
			$result = mysql_query($query_get_case, $connection);
			if (!$result)
			{
    		die ('Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("Select Query Successful... ");
			}			
	
			// Get Value from selected row		
			$row = mysql_fetch_array($result);
			if (!$row)
			{
	    	print("No Rows Found, try a lower case id number" . mysql_error());
	    	die("<body /><html />");
			}
			else
			{
//				print("Row Found... ");
			}

			$caseownerid = $row['user_account_id'];			
			$stid = $row['user_station_id'];

			$cdate = $row['contact_date'];
			$ctime = $row['contact_time'];
			$cstatus = $row['case_status_code'];

			$decfname = $row['decedent_firstname'];
			$decmname = $row['decedent_middlename'];
			$declname = $row['decedent_lastname'];
			$decsuffix = $row['decedent_suffix'];
			$decssn = $row['decedent_ssn'];
			$decgendercd = $row['decedent_gender_code'];

			$decedentbdate = $row['decedent_birth_date'];
			$decbdate = convertDate($decedentbdate);

			$decedentddate = $row['decedent_death_date'];
			$decddate = convertDate($decedentddate);

			$decage = calculateAge($decbdate, $decddate);
			$decreltovetcd = $row['decedent_rel_to_vet_code'];
			$decactiveduty = $row['decedent_active_duty'];

			$deccapitalcrime = $row['decedent_capital_crime'];
			$decpersoninterest = $row['decedent_person_interest'];
			$decsexualcriminal = $row['decedent_sexual_criminal'];
			$docrev = $row['docs_reviewed'];

			$fhid = $row['funeral_home_id'];
			$fhfname = $row['funeral_home_firstname'];
			$fhlname = $row['funeral_home_lastname'];
			$fhphone = $row['funeral_home_phone'];
			$fhfax = $row['funeral_home_fax'];
			$fhemail = $row['funeral_home_email'];
			$fhnoemail = $row['funeral_home_no_email'];
			$fhaddress1 = $row['funeral_home_address_line1'];
			$fhaddress2 = $row['funeral_home_address_line2'];
			$fhaddresscity = $row['funeral_home_address_city'];
			$fhaddressstate = $row['funeral_home_address_state'];
			$fhaddresszip = $row['funeral_home_address_zipcode'];
			$fhaddresscountry = $row['funeral_home_address_country'];
			$fhaddressoption = $row['funeral_home_address_option'];

			$nokfname = $row['nok_firstname'];
			$nokmname = $row['nok_middlename'];
			$noklname = $row['nok_lastname'];
			$noksuffix = $row['nok_suffix'];
			$nokreltodeccd = $row['nok_rel_to_dec_code'];
			$nokssn = $row['nok_ssn'];
			$nokphone = $row['nok_phone'];
			$nokfax = $row['nok_fax'];
			$nokemail = $row['nok_email'];
			$noknoemail = $row['nok_no_email'];
			$nokaddress1 = $row['nok_address_line1'];
			$nokaddress2 = $row['nok_address_line2'];
			$nokaddresscity = $row['nok_address_city'];
			$nokaddressstate = $row['nok_address_state'];
			$nokaddresszip = $row['nok_address_zipcode'];
			$nokaddresscountry = $row['nok_address_country'];
			$nokaddressoption = $row['nok_address_option'];

			$cemeteryofchoice = $row['cemetery_of_choice'];
			$burialtype = $row['burial_type'];
			$remainstype = $row['remains_type'];
			$casketurnsize = $row['casket_urn_size'];
			$casketurnsizeother = $row['casket_urn_size_other'];
			$linertype = $row['liner_type'];
			$militaryhonors = $row['military_honors'];
			$religiousemblem = $row['religious_emblem'];
			$homerecordinservicearea = $row['home_record_in_service_area'];
			$homerecordcountry = $row['home_record_country'];
			$homerecordoption = $row['home_record_option'];
			$homerecordcity = $row['home_record_city'];
			$homerecordstate = $row['home_record_state'];
			$homerecordzipcode = $row['home_record_zipcode'];

			$cremarks = $row['case_remarks'];

			// build SELECT query for case owner name
			$query_get_ownername = "SELECT username FROM user_account where id='" . $caseownerid . "'";

				// Run SELECT query	against cemetery table
				$result_ownername = mysql_query($query_get_ownername, $connection);
				if (!$result_ownername)
				{
	    		die ('OWNERNAME: Select Query Failed: ' . mysql_error());
				}
				else
				{
//					print("OWNERNAME: Select Query Successful <br /><br />");
				}			

				// Get Value from selected row		
				$row_ownername = mysql_fetch_array($result_ownername);
				if (!$row_ownername)
				{
		    	print("OWNERNAME: No Rows Found" . mysql_error());
	  	  	print("<br /><br />");
				}
				else
				{
//					print("OWNERNAME: Row Found <br />");
				}			

				$caseownername = $row_ownername['username'];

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
//					print("CASE STATUS VALUE: Select Query Successful <br /><br />");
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
//					print("CASE STATUS VALUE: Row Found <br />");
				}			

				$cstatusvalue = $row_casestatusvalue['case_status_value'];

			// build SELECT query for station name
			$query_get_station = "SELECT cemetery_name FROM cemetery where cemetery_station_number='" . $stid . "'";

				// Run SELECT query	against cemetery table
				$result_station = mysql_query($query_get_station, $connection);
				if (!$result_station)
				{
	    		die ('STATION: Select Query Failed: ' . mysql_error());
				}
				else
				{
//					print("STATION: Select Query Successful <br /><br />");
				}			

				// Get Value from selected row		
				$row_station = mysql_fetch_array($result_station);
				if (!$row_station)
				{
		    	print("STATION: No Rows Found" . mysql_error());
	  	  	print("<br /><br />");
				}
				else
				{
//					print("STATION: Row Found <br />");
				}			

				$cemeteryname = $stid . "&nbsp;&nbsp;" . $row_station['cemetery_name'];

			// ******************** Get Case Transactions ********************
			// build SELECT query for Case Transactions
			$query_get_casetransaction = "SELECT * FROM case_transaction WHERE interment_case_id='" . $cid . "' ORDER BY trans_date ASC, trans_time ASC";

			// Run SELECT query
			$result_casetransaction = mysql_query($query_get_casetransaction, $connection);
			if (!$result_casetransaction)
			{
    		die ('GETCASETRANSACTION: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("GETCASETRANSACTION: Select Query Successful... ");
			}			

			// ******************** Get Assigned Veteran (if exists)********************
			// build SELECT query for assigned Veteran
			$query_get_decedentveteran = "SELECT veteran_id FROM decedent_veteran WHERE interment_case_id='" . $cid . "'";

			// Run SELECT query
			$result_get_decedentveteran = mysql_query($query_get_decedentveteran, $connection);
			if (!$result_get_decedentveteran)
			{
    		die ('DEC VETERAN: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("DEC VETERAN: Select Query Successful... ");
			}

			// ******************** Get Schedule Events ********************
			// build SELECT query for Schedule Events
			$query_get_event = "SELECT * FROM event WHERE case_id='" . $cid . "'";

			// Run SELECT query
			$result_event = mysql_query($query_get_event, $connection);
			if (!$result_event)
			{
    		die ('Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("GetEvent: Select Query Successful... ");
			}

			// ******************** Get Decedent Gravesite record (if exists) ***********************
			// *** All we need now is id so we can pull up details about the gravesite
			// *** to display in Edit Case record. Other details are shown on assign gravesites page
			// **************************************************************************************
			
			// build SELECT query for Decedent Gravesite
			$query_get_decedentgravesite = "SELECT gravesite_id FROM decedent_gravesite WHERE case_id='" . $cid . "'";

			// Run SELECT query
			$result_decedentgravesite = mysql_query($query_get_decedentgravesite, $connection);
			if (!$result_decedentgravesite)
			{
    		die ('DECEDENT GRAVESITE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("DECEDENT GRAVESITE: Select Query Successful... ");
			}
	
			// Get Value from selected row		
			$row_decedentgravesite = mysql_fetch_array($result_decedentgravesite);
			if (!$row_decedentgravesite)
			{
//	    	print("DECEDENT_GRAVESITE: No Rows Found, gravesite not assigned... " . mysql_error());
					$gravesite_assigned = 0;
			}
			else
			{
//				print("DECEDENT_GRAVESITE: Row Found... ");
					$decgravesiteid = $row_decedentgravesite['gravesite_id'];
					$gravesite_assigned = 1;
			}

			// ********** Get GRAVESITE records for selected Cemtery *******************
			// *** Only need to do this if Case has a gravesite assigned
			// *** Otherwise, this section of Interment Case screen will be blank
			// *************************************************************************

			if($gravesite_assigned)
			{
				// build SELECT query for gravesite
				$query_get_gravesite = "SELECT * FROM gravesite where id='" . $decgravesiteid . "'";

				// Run SELECT query	against cemetery table
				$result_gravesite = mysql_query($query_get_gravesite, $connection);
				if (!$result_gravesite)
				{
		    	die ('GRAVESITE: Select Query Failed: ' . mysql_error());
				}
				else
				{
//					print("GRAVESITE: Select Query Successful <br /><br />");
				}
				
				// Get Value from selected row		
				$row_gravesite = mysql_fetch_array($result_gravesite);
				if (!$row_gravesite)
				{
	  	  	print("GRAVESITE: No Rows Found" . mysql_error());
 		  		print("<br /><br />");
				}
				else
				{			
					$gravesitename = $row_gravesite['gravesite_name'];
					$cemstationnumber = $row_gravesite['cem_station_number'];
					$cemgroundsname = $row_gravesite['cem_grounds_name'];
					$cemsectionname = $row_gravesite['cem_section_name'];
					$cemrowname = $row_gravesite['cem_row_name'];
					$gravesitetype = $row_gravesite['gravesite_type'];
					$gravesitestatus = $row_gravesite['gravesite_status'];

					switch($gravesitestatus)
					{
					case "01":
					  $sitestatusvalue="Available";
					  break;
					case "02":
					  $sitestatusvalue="Reserved";
					  break;
					case "03":
					  $sitestatusvalue="Scheduled";
					  break;
					case "04":
					  $sitestatusvalue="Occupied";
					  break;
					case "05":
					  $sitestatusvalue="Undeveloped";
					  break;
					default:
					  $sitestatusvalue="Unknown";
					}
				
				}	
			}
		?>

    <!-- Page Header -->
		<div class="container">
	    <h2>Edit Case</h2>
   		<p>This page is used to edit an existing case.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** Edit Case Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="casesave.php">

		<!-- *********************** Hidden Fields *************************** -->
		<input type="hidden" name="case-id" value="<?php print($cid); ?>">
		<input type="hidden" name="case-status-code" value="<?php print($cstatus); ?>">
		<input type="hidden" name="station" value="<?php print($stid); ?>">
		
		<input type="hidden" id="decedent-birth-date" name="decedent-birth-date" value="">
		<input type="hidden" id="decedent-death-date" name="decedent-death-date" value="">
		
			<!-- *********************** Case Information *************************** -->
			<div class="well">
				<span class="lead">Case Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-case-id" rel="popover"><label class="label">Case ID</label></a>
							<p>
								<input type="text" class="span2" name="case-id-ro" value="<?php print($cid); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-case-status" rel="popover"><label class="label">Case Status</label></a>
							<p>
							  &nbsp;<input type="text" class="span3" name="case-status" value="<?php print($cstatusvalue); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-contact-date" rel="popover"><label class="label">Contact Date</label></a>
							<p>
								&nbsp;<input type="text" class="span2" name="contact-date-ro" value="<?php print($cdate); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-contact-time" rel="popover"><label class="label">Contact Time</label></a>
							<p>
								&nbsp;<input type="text" class="span2" name="contact-time-ro" value="<?php print($ctime); ?>" disabled>
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-user-id" rel="popover"><label class="label">Owner ID</label></a>
							<p>
								<input type="text" class="span2" name="user-id-ro" value="<?php print($caseownername); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-station" rel="popover"><label class="label">Owner Station</label></a>
							<p>
								&nbsp;<input type="text" class="span5" name="station-ro" value="<?php print($cemeteryname); ?>" disabled>
							</p>
						</td>
					</tr>
				</table>

				<hr />
				<label id="docsandimages">Case History</label>
				<table class="table">
					<thead>
					<tr>
						<th>Action</th>
						<th>Transaction Date</th>
						<th>Transaction Time</th>
						<th>User ID</th>
						<th>Case Status</th>
					</tr>
					</thead>
					<tbody>

			<!-- Loop through result set to build Case History Transaction table -->
			<?php
				$case_trans_rows = 0;
				
				while ($row_casetransaction = mysql_fetch_array($result_casetransaction))
				{
					$caseid = $row_casetransaction['interment_case_id'];
					$userid = $row_casetransaction['user_account_id'];
					$transcode = $row_casetransaction['trans_type_code'];
					$transdate = $row_casetransaction['trans_date'];
					$transtime = $row_casetransaction['trans_time'];
					$statuscode = $row_casetransaction['case_status_code'];
					
					$case_trans_rows += 1;

					switch ($transcode)
					{
					case "01":
					  $transvalue = 'New Case';
					  break;
					case "02":
					  $transvalue = 'Edit Case';
					  break;
					case "03":
					  $transvalue = 'Assign Veteran';
					  break;
					case "04":
					  $transvalue = 'Un-Assign Veteran';
					  break;
					case "05":
					  $transvalue = 'Schedule Interment';
					  break;
					case "06":
					  $transvalue = 'Un-Schedule Interment';
					  break;
					case "07":
					  $transvalue = 'Assigned Gravesite';
					  break;
					case "08":
					  $transvalue = 'Un-Assigned Gravesite';
						break;
					default:
					  $transvalue = 'Undefined Transaction Type';
					}

// ******** Display Account User Name for each Case Transaction ********
					// build SELECT query for case owner name
					$query_get_username = "SELECT username FROM user_account where id='" . $userid . "'";

					// Run SELECT query	against cemetery table
					$result_username = mysql_query($query_get_username, $connection);
					if (!$result_username)
					{
		    		die ('ACCOUNT USERNAME: Select Query Failed: ' . mysql_error());
					}
					else
					{
//						print("ACCOUNT USERNAME: Select Query Successful <br /><br />");
					}			

					// Get Value from selected row		
					$row_username = mysql_fetch_array($result_username);
					if (!$row_username)
					{
		    		print("OWNERNAME: No Rows Found" . mysql_error());
	  	  		print("<br /><br />");
					}
					else
					{
//						print("OWNERNAME: Row Found <br />");
					}			

					$transusername = $row_username['username'];

// ******** Show Case Status Value based on Case Status Code (make this table driven) ********
					switch ($statuscode)
					{
					case '01':
					  $statusvalue = 'New';
					  break;
					case '02':
					  $statusvalue = 'Established';
					  break;
					case '03':
					  $statusvalue = 'Eligible';
					  break;
					default:
					  $statusvalue = 'Undefined Status';
					}

					print("<tr class='warning'>");
					print("<td>" . $transvalue . "</td>");
					print("<td>" . $transdate . "</td>");
					print("<td>" . $transtime . "</td>");
					print("<td>" . $transusername . "</td>");
					print("<td>" . $statusvalue . "</td>");
					print("</tr>");
				}

				if($case_trans_rows == 0)
				{
					print("<tr class='warning'>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("</tr>");
				}

//				mysql_close($connection);						
				?>

					</tbody>
				</table>
			</div>
		
			<!-- *********************** Decedent Information *************************** -->
			<div class="well">
				<span class="lead">Decedent Information</span>
				<br /><br />			
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-dec-first-name" rel="popover"><label class="label">First Name</label></a>
							<span class="decedent-fname-error">*Required*</span>
							<p>
								<input id="decedent-fname" type="text" class="span3" name="decedent-fname" value="<?php print($decfname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-dec-middle-name" rel="popover"><label class="label">Middle Name</label></a>
							<p>
								&nbsp;<input type="text" class="span3" name="decedent-mname" value="<?php print($decmname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-dec-last-name" rel="popover"><label class="label">Last Name</label></a>
							<span class="decedent-lname-error">*Required*</span>
							<p>
								&nbsp;<input id="decedent-lname" type="text" class="span3" name="decedent-lname" value="<?php print($declname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-dec-suffix" rel="popover"><label class="label">Suffix</label></a>
							<p>
								&nbsp;<input type="text" class="span2" name="decedent-suffix" value="<?php print($decsuffix); ?>">
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Decedent ID</label>
							<p>
								<input type="text" class="span3 name="decedent-id" value="(auto generated)" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">SSN</label><span class="help-inline">000-00-0000</span>
							<span class="decedent-ssn-error">*Required*</span>
							<p>
								&nbsp;<input id="decedent-ssn" type="text" class="span3" name="decedent-ssn" value="<?php print($decssn); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Gender</label>						
							<p>
								&nbsp;<select class="span2" name="decedent-gender">
									<option value="00" <?php if ($decgendercd == '00') print('selected'); ?>>--</option>
							  	<option value="01" <?php if ($decgendercd == '01') print('selected'); ?>>Male</option>
							  	<option value="02" <?php if ($decgendercd == '02') print('selected'); ?>>Female</option>
									<option value="99" <?php if ($decgendercd == '99') print('selected'); ?>>Unknown</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Birth Date</label><span class="help-inline">month/day/year</span>
							<p>
								<input type="text" class="span3" name="dec-birth-date" id="dec-birth-date" value="<?php print($decbdate); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Death Date</label><span class="help-inline">month/day/year</span>
							<p>
								&nbsp;<input type="text" class="span3" name="dec-death-date" id="dec-death-date" value="<?php print($decddate); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Age</label>
							<p>
								&nbsp;<input type="text" class="span2" value="<?php print($decage); ?>" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Relationship to Veteran</label>
							<p>
								<select class="span3" name="relation-to-veteran">
								  <option value="00" <?php if ($decreltovetcd == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($decreltovetcd == '01') print('selected'); ?>>Veteran (Self)</option>
				  				<option value="02" <?php if ($decreltovetcd == '02') print('selected'); ?>>Wife</option>
								  <option value="03" <?php if ($decreltovetcd == '03') print('selected'); ?>>Husband</option>
								  <option value="04" <?php if ($decreltovetcd == '04') print('selected'); ?>>Son (Minor Child)</option>
								  <option value="05" <?php if ($decreltovetcd == '05') print('selected'); ?>>Daughter (Minor Child)</option>
								  <option value="06" <?php if ($decreltovetcd == '06') print('selected'); ?>>Stepson (Minor Child)</option>
								  <option value="07" <?php if ($decreltovetcd == '07') print('selected'); ?>>Stepdaughter (Minor Child)</option>
								  <option value="08" <?php if ($decreltovetcd == '08') print('selected'); ?>>Adult Dependent Son</option>
								  <option value="09" <?php if ($decreltovetcd == '09') print('selected'); ?>>Adult Dependent Daughter</option>
								  <option value="10" <?php if ($decreltovetcd == '10') print('selected'); ?>>Adult Dependent Stepson</option>
								  <option value="11" <?php if ($decreltovetcd == '11') print('selected'); ?>>Adult Dependent Stepdaughter</option>
								  <option value="99" <?php if ($decreltovetcd == '99') print('selected'); ?>>Other</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="decedent-active-duty" <?php if($decactiveduty) print('checked'); ?>>Active Duty
		  			  </label>
		  			</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Eligibility Verification *************************** -->
			<div class="well">
				<span class="lead">Eligibility Verification</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Capital Crime</label>
							<p>
								<select class="span2" name="decedent-capital-crime">
								  <option value="UNK" <?php if ($deccapitalcrime == 'UNK') print('selected'); ?>>--</option>
								  <option value="Yes" <?php if ($deccapitalcrime == 'Yes') print('selected'); ?>>Yes</option>
								  <option value="No"  <?php if ($deccapitalcrime == 'No')  print('selected'); ?>>No</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Person of Interest</label>
							<p>
								&nbsp;<select class="span2" name="decedent-person-interest">
								  <option value="UNK" <?php if ($decpersoninterest == 'UNK') print('selected'); ?>>--</option>
								  <option value="Yes" <?php if ($decpersoninterest == 'Yes') print('selected'); ?>>Yes</option>
								  <option value="No"  <?php if ($decpersoninterest == 'No')  print('selected'); ?>>No</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Sexual Criminal</label>
							<p>
								&nbsp;<select class="span2" name="decedent-sexual-criminal">
								  <option value="UNK" <?php if ($decsexualcriminal == 'UNK') print('selected'); ?>>--</option>
								  <option value="Yes" <?php if ($decsexualcriminal == 'Yes') print('selected'); ?>>Yes</option>
								  <option value="No"  <?php if ($decsexualcriminal == 'No')  print('selected'); ?>>No</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;<label class="checkbox">
		  			  	<input type="checkbox" name="documents-reviewed" <?php if($docrev) print('checked'); ?>>Documents Reviewed
		  			  </label>
		  			</td>

					</tr>
				</table>

				<!-- *********************** Assign Veteran *************************** -->												
				<hr />
				<label id="assignveteran">Assign Veteran to Decedent</label>

				<!-- Create table and header row -->
				<table class="table">
					<thead>
					<tr>
						<th>Assign</th>
						<th>Veteran ID</th>
						<th>Last Name</th>
						<th>First Name</th>
						<th>SSN</th>
						<th>Veteran Status</th>
					</tr>
					</thead>
					<tbody>

					<tr class="warning">
						<td>
							<?php
								if(!$decreltovetcd or $decreltovetcd == "00")
								{
									print("<a href ='#assignveteran' class='btn btn-mini btn-info' disabled onclick=\"alert('You must select Relationship Veteran prior to assigning veteran')\"><i class='icon-user'></i></a>");
								}
								else
								{
									print("<a href ='./selectveteran.php?caseid=$cid' class='btn btn-mini btn-info'><i class='icon-user'></i></a>");
								}
							?>
						</td>

			<?php
					
				// Get Value from selected row		
				$row_decedentveteran = mysql_fetch_array($result_get_decedentveteran);
				if (!$row_decedentveteran)
				{
//	  	  	print("DECEDENT_VETERAN: No Rows Found, gravesite not assigned... " . mysql_error());
					$veteran_assigned = 0;
				}
				else
				{
//					print("DECEDENT_VETERAN: Row Found... ");
					$decveteranid = $row_decedentveteran['veteran_id'];
					$veteran_assigned = 1;
				}

				// ********** Get VETERAN record for selected Cemtery *******************
				// *** Only need to do this if Case has a veteran assigned
				// *** Otherwise, this section of Interment Case screen will be blank
				// *************************************************************************

				if($veteran_assigned)
				{				
					// build SELECT query for veteran (only need handful of fields... change code later)
					$query_get_veteran = "SELECT * FROM veteran where id='" . $decveteranid . "'";

					// Run SELECT query	against veteran table
					$result_veteran = mysql_query($query_get_veteran, $connection);
					if (!$result_veteran)
					{
			    	die ('VETERAN: Select Query Failed: ' . mysql_error());
					}
					else
					{
//						print("VETERAN: Select Query Successful <br /><br />");
					}
				
					// Get Value from selected row		
					$row_veteran = mysql_fetch_array($result_veteran);
					if (!$row_veteran)
					{
	  		  	die('Assigned Veteran record not found in veteran table... database integrity error' . mysql_error());
					}
					else
					{
//						print("VETERAN: Fetch Array Successful <br /><br />");
					}

					$vetlastname = $row_veteran['veteran_lastname'];
					$vetfirstname = $row_veteran['veteran_firstname'];
					$vetssn = $row_veteran['veteran_ssn'];
					$vetstatuscode = $row_veteran['veteran_status_code'];

					switch($vetstatuscode)
					{
					case "01":
					  $vetstatusvalue="Status 01";
					  break;
					case "02":
					  $vetstatusvalue="Status 02";
					  break;
					case "03":
					  $vetstatusvalue="Status 03";
					  break;
					case "04":
					  $vetstatusvalue="Status 04";
					  break;
					case "05":
					  $vetstatusvalue="Status 05";
					  break;
					default:
					  $vetstatusvalue="Unknown";
					}

					print("<td>0000" . $decveteranid . "</td>");
					print("<td>" . $vetlastname . "</td>");
					print("<td>" . $vetfirstname . "</td>");
					print("<td>" . $vetssn . "</td>");
					print("<td>" . $vetstatusvalue	 . "</td>");
					print("</tr>");

					mysql_close($connection);
				}
				else
				{
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("<td>&nbsp;</td>");
					print("</tr>");
				}
			?>

				</tbody>
				</table>
			</div>
			
			<!-- *********************** Funeral Home Information *************************** -->
			<div class="well">
				<span class="lead">Funeral Home Information</span>
				<br /><br />
				<table>
					<tr>
						<td colspan="5">
							<label class="label">Funeral Home</label>
							<p>
								<select class="span7" name="funeral-home-id">
								  <option value="0" <?php if ($fhid == '0') print('selected'); ?>>--</option>
								  <option value="1" <?php if ($fhid == '1') print('selected'); ?>>AL - Adamsville - Crestview Memorial Funeral Home</option>
				  				<option value="2" <?php if ($fhid == '2') print('selected'); ?>>AL - Adamsville - Marshal Gardens Mortuary</option>
								  <option value="3" <?php if ($fhid == '3') print('selected'); ?>>AL - Birmingham - Eastside Funeral Home</option>
								  <option value="4" <?php if ($fhid == '4') print('selected'); ?>>AL - Birmingham - Jefferson Memorial Funeral Home</option>
								  <option value="5" <?php if ($fhid == '5') print('selected'); ?>>AL - Birmingham - Smith & Gaston Funeral Home</option>
								  <option value="6" <?php if ($fhid == '6') print('selected'); ?>>CA - Los Angeles - Miller Jones Mortuary</option>
								  <option value="7" <?php if ($fhid == '7') print('selected'); ?>>CA - Los Angeles - Bay Side Mortuary</option>
								  <option value="8" <?php if ($fhid == '8') print('selected'); ?>>CA - Los Angeles - Rogers Lambert Funeral Home</option>
								  <option value="9" <?php if ($fhid == '9') print('selected'); ?>>CA - San Diego - Looper & Sons Funeral Home</option>
								  <option value="10" <?php if ($fhid == '10') print('selected'); ?>>CA - San Diego - Southern California Mortuary</option>
								  <option value="11" <?php if ($fhid == '11') print('selected'); ?>>CA - San Francisco - Cypress Hill Memorial Park</option>
								  <option value="12" <?php if ($fhid == '12') print('selected'); ?>>FL - Green Cove Springs - Jones-Gallagher Funeral Home</option>
								  <option value="13" <?php if ($fhid == '13') print('selected'); ?>>FL - Miami - Florida Funeral Home & Crematory</option>
								  <option value="14" <?php if ($fhid == '14') print('selected'); ?>>FL - St. Petersburg - Sunnyside Cemetery</option>
								  <option value="15" <?php if ($fhid == '15') print('selected'); ?>>FL - Starke - Jones-Gallagher Funeral Home</option>
								  <option value="16" <?php if ($fhid == '16') print('selected'); ?>>NY - New York - Empire State Gardens</option>
								  <option value="17" <?php if ($fhid == '17') print('selected'); ?>>NY - New York - Harrison Memorial Gardens</option>
								  <option value="18" <?php if ($fhid == '18') print('selected'); ?>>MN - Minneapolis - Gill Brothers Funeral Chapels</option>
								  <option value="19" <?php if ($fhid == '19') print('selected'); ?>>MN - Saint Paul - Anderson Funeral Homes</option>
								  <option value="20" <?php if ($fhid == '20') print('selected'); ?>>VA - Alexandria - First Memorial Chapels</option>
								  <option value="99" <?php if ($fhid == '99') print('selected'); ?>>Other</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Contact First Name</label>
							<p>
								<input type="text" class="span3" name="funeral-home-firstname" value="<?php print($fhfname); ?>">
							</p>
						</td>
						<td colspan="4">
							&nbsp;<label class="label">Contact Last Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-lastname" value="<?php print($fhlname); ?>">
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Contact Phone</label><span class="help-inline">555-555-5555</span>
							<p>
								<input type="text" class="span3" name="funeral-home-phone" value="<?php print($fhphone); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Contact Fax</label><span class="help-inline">555-555-5555</span>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-fax" value="<?php print($fhfax); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Email Address</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-email" value="<?php print($fhemail); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;<label class="checkbox" >  
		  				  <input type="checkbox" name="funeral-home-no-email" <?php if($fhnoemail) print('checked'); ?>>No Email Exits  
			  			</label>  
						</td>
					</tr>
					<tr>
						<td>
							&nbsp;<label class="label" >Address Line 1</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-line1" value="<?php print($fhaddress1); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Address Line 2</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-line2" value="<?php print($fhaddress2); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-city" value="<?php print($fhaddresscity); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="funeral-home-address-state">
								  <option value="00" <?php if ($fhaddressstate == '00') print('selected'); ?>>--</option>
								  <option value="AL" <?php if ($fhaddressstate == 'AL') print('selected'); ?>>AL</option>
								  <option value="AK" <?php if ($fhaddressstate == 'AK') print('selected'); ?>>AK</option>
								  <option value="AZ" <?php if ($fhaddressstate == 'AZ') print('selected'); ?>>AZ</option>
								  <option value="AR" <?php if ($fhaddressstate == 'AR') print('selected'); ?>>AR</option>
							  	<option value="CA" <?php if ($fhaddressstate == 'CA') print('selected'); ?>>CA</option>
					  			<option value="CO" <?php if ($fhaddressstate == 'CO') print('selected'); ?>>CO</option>
							  	<option value="CT" <?php if ($fhaddressstate == 'CT') print('selected'); ?>>CT</option>
							  	<option value="DE" <?php if ($fhaddressstate == 'DE') print('selected'); ?>>DE</option>
								  <option value="DC" <?php if ($fhaddressstate == 'DC') print('selected'); ?>>DC</option>
								  <option value="FL" <?php if ($fhaddressstate == 'FL') print('selected'); ?>>FL</option>
								  <option value="GA" <?php if ($fhaddressstate == 'GA') print('selected'); ?>>GA</option>
								  <option value="GU" <?php if ($fhaddressstate == 'GU') print('selected'); ?>>GU</option>
								  <option value="HI" <?php if ($fhaddressstate == 'HI') print('selected'); ?>>HI</option>
								  <option value="ID" <?php if ($fhaddressstate == 'ID') print('selected'); ?>>ID</option>
								  <option value="IL" <?php if ($fhaddressstate == 'IL') print('selected'); ?>>IL</option>
								  <option value="IN" <?php if ($fhaddressstate == 'IN') print('selected'); ?>>IN</option>
								  <option value="IA" <?php if ($fhaddressstate == 'IA') print('selected'); ?>>IA</option>
								  <option value="KS" <?php if ($fhaddressstate == 'KS') print('selected'); ?>>KS</option>
								  <option value="KY" <?php if ($fhaddressstate == 'KY') print('selected'); ?>>KY</option>
								  <option value="LA" <?php if ($fhaddressstate == 'LA') print('selected'); ?>>LA</option>
								  <option value="MD" <?php if ($fhaddressstate == 'MD') print('selected'); ?>>MD</option>
								  <option value="MI" <?php if ($fhaddressstate == 'MI') print('selected'); ?>>MI</option>
								  <option value="MN" <?php if ($fhaddressstate == 'MN') print('selected'); ?>>MN</option>
								  <option value="MO" <?php if ($fhaddressstate == 'MO') print('selected'); ?>>MO</option>
								  <option value="MS" <?php if ($fhaddressstate == 'MS') print('selected'); ?>>MS</option>
								  <option value="NY" <?php if ($fhaddressstate == 'NY') print('selected'); ?>>NY</option>
								  <option value="VA" <?php if ($fhaddressstate == 'VA') print('selected'); ?>>VA</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="funeral-home-address-zipcode" value="<?php print($fhaddresszip); ?>">
							</p>
						</td>
					</tr>
						<td>
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-country" value="<?php print($fhaddresscountry); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="funeral-home-address-option" value="us" <?php if ($fhaddressoption == 'us') print('checked'); ?>>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="funeral-home-address-option" value="foreign" <?php if ($fhaddressoption == 'foreign') print('checked'); ?>>Foreign Address
			  			</label>  
			  			</td>
						</tr>						
				</table>
			</div>

			<!-- *********************** Next of Kin Information *************************** -->
			<div class="well">
				<span class="lead">Next of Kin Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">First Name</label>
							<p>
								<input type="text" class="span3" name="nok-fname" value="<?php print($nokfname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Middle Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-mname" value="<?php print($nokmname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Last Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-lname" value="<?php print($noklname); ?>">
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Suffix</label>
							<p>
								&nbsp;<input type="text" class="span2" name="nok-suffix" value="<?php print($noksuffix); ?>">
							</p>
						</td>
					<tr>
						<td>
							<label class="label">Relationship to Decedent</label>
						  <p>  
								<select class="span3" name="nok-rel-to-decedent">
							  	<option value="00" <?php if ($nokreltodeccd == '00') print('selected'); ?> selected>--</option>
								  <option value="01" <?php if ($nokreltodeccd == '01') print('selected'); ?>>Husband</option>
								  <option value="02" <?php if ($nokreltodeccd == '02') print('selected'); ?>>Wife</option>
								  <option value="03" <?php if ($nokreltodeccd == '03') print('selected'); ?>>Father</option>
								  <option value="04" <?php if ($nokreltodeccd == '04') print('selected'); ?>>Mother</option>
								  <option value="05" <?php if ($nokreltodeccd == '05') print('selected'); ?>>Son</option>
									<option value="06" <?php if ($nokreltodeccd == '06') print('selected'); ?>>Daughter</option>
								  <option value="07" <?php if ($nokreltodeccd == '07') print('selected'); ?>>Stepson</option>
									<option value="08" <?php if ($nokreltodeccd == '08') print('selected'); ?>>Stepdaughter</option>
								  <option value="09" <?php if ($nokreltodeccd == '09') print('selected'); ?>>Brother</option>
									<option value="10" <?php if ($nokreltodeccd == '10') print('selected'); ?>>Sister</option>
								  <option value="11" <?php if ($nokreltodeccd == '11') print('selected'); ?>>Nephew</option>
									<option value="12" <?php if ($nokreltodeccd == '12') print('selected'); ?>>Niece</option>
								  <option value="13" <?php if ($nokreltodeccd == '13') print('selected'); ?>>Grandson</option>
								  <option value="14" <?php if ($nokreltodeccd == '14') print('selected'); ?>>Granddaughter</option>
								  <option value="15" <?php if ($nokreltodeccd == '15') print('selected'); ?>>Family Friend</option>
								  <option value="16" <?php if ($nokreltodeccd == '16') print('selected'); ?>>Not Related</option>
				 				  <option value="99" <?php if ($nokreltodeccd == '99') print('selected'); ?>>Other Relative</option>
								</select>
					  	</p>
					  </td>
						<td colspan="4">
							&nbsp;<label class="label">Next of Kin SSN</label><span class="help-inline">000-00-0000</span>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-ssn" value="<?php print($nokssn); ?>">
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Contact Phone</label><span class="help-inline">555-555-5555</span>
							<p>
								<input type="text" class="span3" name="nok-phone" value="<?php print($nokphone); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Contact Fax</label><span class="help-inline">555-555-5555</span>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-fax" value="<?php print($nokfax); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Email Address</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-email" value="<?php print($nokemail); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;<label class="checkbox" >  
		  				  <input type="checkbox" name="nok-no-email" <?php if($noknoemail) print('checked'); ?>>No Email Exits  
			  			</label>  
						</td>
					</tr>
					<tr>
						<td>
							&nbsp;<label class="label">Address Line 1</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-line1" value="<?php print($nokaddress1); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Address Line 2</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-line2" value="<?php print($nokaddress2); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-city" value="<?php print($nokaddresscity); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="nok-address-state">
								  <option value="00" <?php if ($nokaddressstate == '00') print('selected'); ?>>--</option>
								  <option value="AL" <?php if ($nokaddressstate == 'AL') print('selected'); ?>>AL</option>
								  <option value="AK" <?php if ($nokaddressstate == 'AK') print('selected'); ?>>AK</option>
								  <option value="AZ" <?php if ($nokaddressstate == 'AZ') print('selected'); ?>>AZ</option>
								  <option value="AR" <?php if ($nokaddressstate == 'AR') print('selected'); ?>>AR</option>
							  	<option value="CA" <?php if ($nokaddressstate == 'CA') print('selected'); ?>>CA</option>
					  			<option value="CO" <?php if ($nokaddressstate == 'CO') print('selected'); ?>>CO</option>
							  	<option value="CT" <?php if ($nokaddressstate == 'CT') print('selected'); ?>>CT</option>
							  	<option value="DE" <?php if ($nokaddressstate == 'DE') print('selected'); ?>>DE</option>
								  <option value="DC" <?php if ($nokaddressstate == 'DC') print('selected'); ?>>DC</option>
								  <option value="FL" <?php if ($nokaddressstate == 'FL') print('selected'); ?>>FL</option>
								  <option value="GA" <?php if ($nokaddressstate == 'GA') print('selected'); ?>>GA</option>
								  <option value="GU" <?php if ($nokaddressstate == 'GU') print('selected'); ?>>GU</option>
								  <option value="HI" <?php if ($nokaddressstate == 'HI') print('selected'); ?>>HI</option>
								  <option value="ID" <?php if ($nokaddressstate == 'ID') print('selected'); ?>>ID</option>
								  <option value="IL" <?php if ($nokaddressstate == 'IL') print('selected'); ?>>IL</option>
								  <option value="IN" <?php if ($nokaddressstate == 'IN') print('selected'); ?>>IN</option>
								  <option value="IA" <?php if ($nokaddressstate == 'IA') print('selected'); ?>>IA</option>
								  <option value="KS" <?php if ($nokaddressstate == 'KS') print('selected'); ?>>KS</option>
								  <option value="KY" <?php if ($nokaddressstate == 'KY') print('selected'); ?>>KY</option>
								  <option value="LA" <?php if ($nokaddressstate == 'LA') print('selected'); ?>>LA</option>
								  <option value="MD" <?php if ($nokaddressstate == 'MD') print('selected'); ?>>MD</option>
								  <option value="MI" <?php if ($nokaddressstate == 'MI') print('selected'); ?>>MI</option>
								  <option value="MN" <?php if ($nokaddressstate == 'MN') print('selected'); ?>>MN</option>
								  <option value="MO" <?php if ($nokaddressstate == 'MO') print('selected'); ?>>MO</option>
								  <option value="MS" <?php if ($nokaddressstate == 'MS') print('selected'); ?>>MS</option>
								  <option value="NY" <?php if ($fhaddressstate == 'NY') print('selected'); ?>>NY</option>
								  <option value="VA" <?php if ($nokaddressstate == 'VA') print('selected'); ?>>VA</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="nok-address-zipcode" value="<?php print($nokaddresszip); ?>">
							</p>
						</td>
					</tr>
						<td>
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-country" value="<?php print($nokaddresscountry); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="nok-address-option" value="us" <?php if ($nokaddressoption == 'us') print('checked'); ?>>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="nok-address-option" value="foreign" <?php if ($nokaddressoption == 'foreign') print('checked'); ?>>Foreign Address
			  			</label>  
			  			</td>
						</tr>						
				</table>
			</div>

			<!-- *********************** Interment Information *************************** -->
			<div class="well">
				<span class="lead">Interment Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Cemetery of Choice</label>
							<p>
								<select class="span5" name="cemetery-of-choice">
								  <option value="000">---</option>
								  <option value="826" <?php if ($cemeteryofchoice == '826') print('selected'); ?>>826 &nbsp;Alexandria National Cemetery, VA</option>
								  <option value="832" <?php if ($cemeteryofchoice == '832') print('selected'); ?>>832 &nbsp;Biloxi National Cemetery, MS</option>
								  <option value="805" <?php if ($cemeteryofchoice == '805') print('selected'); ?>>805 &nbsp;Calverton National Cemetery, NY</option>
								  <option value="839" <?php if ($cemeteryofchoice == '839') print('selected'); ?>>839 &nbsp;Culpeper National Cemetery, VA</option>
								  <option value="911" <?php if ($cemeteryofchoice == '911') print('selected'); ?>>911 &nbsp;Florida National Cemetery, FL</option>
								  <option value="888" <?php if ($cemeteryofchoice == '888') print('selected'); ?>>888 &nbsp;Ft. Logan National Cemetery, CO</option>
								  <option value="890" <?php if ($cemeteryofchoice == '890') print('selected'); ?>>890 &nbsp;Ft. McPherson National Cemetery, NE</option>
								  <option value="894" <?php if ($cemeteryofchoice == '894') print('selected'); ?>>894 &nbsp;Ft. Snelling National Cemetery, MN</option>
								  <option value="923" <?php if ($cemeteryofchoice == '923') print('selected'); ?>>923 &nbsp;Great Lakes National Cemetery, MI</option>
								  <option value="928" <?php if ($cemeteryofchoice == '928') print('selected'); ?>>928 &nbsp;Jacksonville National Cemetery, MI</option>
								  <option value="852" <?php if ($cemeteryofchoice == '852') print('selected'); ?>>852 &nbsp;Jefferson Barracks National Cemetery, MO</option>
								  <option value="858" <?php if ($cemeteryofchoice == '858') print('selected'); ?>>858 &nbsp;Little Rock National Cemetery, AR</option>
								  <option value="859" <?php if ($cemeteryofchoice == '859') print('selected'); ?>>859 &nbsp;Marietta National Cemetery, GA</option>
								  <option value="872" <?php if ($cemeteryofchoice == '872') print('selected'); ?>>872 &nbsp;Quantico National Cemetery, VA</option>
								  <option value="901" <?php if ($cemeteryofchoice == '901') print('selected'); ?>>901 &nbsp;Riverside National Cemetery, CA</option>
								  <option value="824" <?php if ($cemeteryofchoice == '824') print('selected'); ?>>824 &nbsp;Woodlawn National Cemetery, NY</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Burial Type</label>						
							<p>
								&nbsp;<select class="span3" name="burial-type">
								  <option value="00" <?php if ($burialtype == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($burialtype == '01') print('selected'); ?>>First Interment</option>
								  <option value="02" <?php if ($burialtype == '02') print('selected'); ?>>Subsequent Interment</option>
									<option value="03" <?php if ($burialtype == '03') print('selected'); ?>>Memorial</option>
								  <option value="04" <?php if ($burialtype == '04') print('selected'); ?>>Disinterment</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Remains Type</label>						
							<p>
								&nbsp;<select class="span3" name="remains-type">
								  <option value="00" <?php if ($remainstype == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($remainstype == '01') print('selected'); ?>>Casket</option>
								  <option value="02" <?php if ($remainstype == '02') print('selected'); ?>>Cremains</option>
								  <option value="03" <?php if ($remainstype == '03') print('selected'); ?>>Memorial Service Only</option>
								</select>
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<label class="label">Casket/Urn Size</label>
							<p>
								<select class="span3" name="casket-urn-size">
								  <option value="00" <?php if ($casketurnsize == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($casketurnsize == '01') print('selected'); ?>>Standard</option>
								  <option value="02" <?php if ($casketurnsize == '02') print('selected'); ?>>Oversize</option>
							  	<option value="03" <?php if ($casketurnsize == '03') print('selected'); ?>>Infant</option>
							  	<option value="04" <?php if ($casketurnsize == '04') print('selected'); ?>>Other</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Cask/Urn Size Other</label>
							<p>
								&nbsp;<input type="text" class="span5" name="casket-urn-size-other" value="<?php print($casketurnsizeother); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Liner Type</label>
							<p>
								&nbsp;<select class="span3" name="liner-type">
								  <option value="00" <?php if ($linertype == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($linertype == '01') print('selected'); ?>>Government Liner</option>
								  <option value="02" <?php if ($linertype == '02') print('selected'); ?>>Private Vault</option>
							  	<option value="03" <?php if ($linertype == '03') print('selected'); ?>>Other</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Military Honors</label>
							<p>
								<select class="span3" name="military-honors">
								  <option value="00" <?php if ($militaryhonors == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($militaryhonors == '01') print('selected'); ?>>US Army</option>
								  <option value="02" <?php if ($militaryhonors == '02') print('selected'); ?>>US Navy</option>
									<option value="03" <?php if ($militaryhonors == '03') print('selected'); ?>>US Air Force</option>
								  <option value="04" <?php if ($militaryhonors == '04') print('selected'); ?>>US Marine Corps</option>
								  <option value="05" <?php if ($militaryhonors == '05') print('selected'); ?>>US Coast Guard</option>
								  <option value="06" <?php if ($militaryhonors == '06') print('selected'); ?>>National Guard</option>
								  <option value="07" <?php if ($militaryhonors == '07') print('selected'); ?>>Cemetery Honor Guard</option>
								  <option value="08" <?php if ($militaryhonors == '08') print('selected'); ?>>Volunteer Organization</option>
								  <option value="09" <?php if ($militaryhonors == '09') print('selected'); ?>>Other</option>
								  <option value="99" <?php if ($militaryhonors == '99') print('selected'); ?>>None Requested</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Religious Emblem</label>
							<p>
								&nbsp;<select class="span5" name="religious-emblem" onchange="changeImage(value);">
								  <option value="00" <?php if ($religiousemblem == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($religiousemblem == '01') print('selected'); ?>>01 &nbsp;Latin Cross</option>
								  <option value="02" <?php if ($religiousemblem == '02') print('selected'); ?>>02 &nbsp;Buddhist (Wheel of Righteousness)</option>
							  	<option value="03" <?php if ($religiousemblem == '03') print('selected'); ?>>03 &nbsp;Judaism (Star of David)</option>
							  	<option value="04" <?php if ($religiousemblem == '04') print('selected'); ?>>04 &nbsp;Presbyterian Cross</option>
							  	<option value="05" <?php if ($religiousemblem == '05') print('selected'); ?>>05 &nbsp;Russian Orthodox Cross</option>
							  	<option value="06" <?php if ($religiousemblem == '06') print('selected'); ?>>06 &nbsp;Lutheran Cross</option>
							  	<option value="07" <?php if ($religiousemblem == '07') print('selected'); ?>>07 &nbsp;Episcopal Cross</option>
							  	<option value="08" <?php if ($religiousemblem == '08') print('selected'); ?>>08 &nbsp;Unitarian Church / Unitarian Universalist Assoc</option>
							  	<option value="09" <?php if ($religiousemblem == '09') print('selected'); ?>>09 &nbsp;United Methodist Church</option>
							  	<option value="10" <?php if ($religiousemblem == '10') print('selected'); ?>>10 &nbsp;Aaronic Order Church</option>
							  	<option value="11" <?php if ($religiousemblem == '11') print('selected'); ?>>11 &nbsp;Mormon-Angel Moroni</option>
							  	<option value="12" <?php if ($religiousemblem == '12') print('selected'); ?>>12 &nbsp;Native American Church of North America</option>
							  	<option value="13" <?php if ($religiousemblem == '13') print('selected'); ?>>13 &nbsp;Serbian Orthodox</option>
							  	<option value="14" <?php if ($religiousemblem == '14') print('selected'); ?>>14 &nbsp;Greek Cross</option>
							  	<option value="16" <?php if ($religiousemblem == '16') print('selected'); ?>>16 &nbsp;Atheist</option>
							  	<option value="17" <?php if ($religiousemblem == '17') print('selected'); ?>>17 &nbsp;Muslim Crescent and Star</option>
							  	<option value="18" <?php if ($religiousemblem == '18') print('selected'); ?>>18 &nbsp;Hindu</option>
							  	<option value="20" <?php if ($religiousemblem == '20') print('selected'); ?>>20 &nbsp;Community of Christ</option>
							  	<option value="21" <?php if ($religiousemblem == '21') print('selected'); ?>>21 &nbsp;Sufism Reoriented</option>
							  	<option value="27" <?php if ($religiousemblem == '27') print('selected'); ?>>27 &nbsp;United Moravian Church</option>
							  	<option value="29" <?php if ($religiousemblem == '29') print('selected'); ?>>29 &nbsp;Christian Church</option>
							  	<option value="31" <?php if ($religiousemblem == '31') print('selected'); ?>>31 &nbsp;United Church of Christ</option>
							  	<option value="33" <?php if ($religiousemblem == '33') print('selected'); ?>>33 &nbsp;Presbyterian Church (USA)</option>
							  	<option value="40" <?php if ($religiousemblem == '40') print('selected'); ?>>40 &nbsp;Seventh Day Adventist Church</option>
							  	<option value="41" <?php if ($religiousemblem == '41') print('selected'); ?>>41 &nbsp;Celtic Cross</option>
							  	<option value="46" <?php if ($religiousemblem == '46') print('selected'); ?>>46 &nbsp;Catholic Celtic Cross</option>
							  	<option value="47" <?php if ($religiousemblem == '47') print('selected'); ?>>47 &nbsp;The First Church of Christ, Scientist</option>
							  	<option value="48" <?php if ($religiousemblem == '48') print('selected'); ?>>48 &nbsp;Medicine Wheel</option>
							  	<option value="53" <?php if ($religiousemblem == '53') print('selected'); ?>>53 &nbsp;Four Directions</option>
					  			<option value="99" <?php if ($religiousemblem == '99') print('selected'); ?>>99 &nbsp;None Requested</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;<label class="label">Preview</label>
							<p>
								&nbsp;&nbsp;<img id="emblemPreview" src="./image/emblem<?php print($religiousemblem); ?>.png" style="width: 50px; height: 50px;">
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<label class="label">Home of Record in Service Area</label>						
							<p>
								<select class="span3" name="home-record-in-service-area">
								  <option value="0" <?php if ($homerecordinservicearea == '0') print('selected'); ?>>--</option>
								  <option value="Y" <?php if ($homerecordinservicearea == 'Y') print('selected'); ?>>Yes</option>
								  <option value="N" <?php if ($homerecordinservicearea == 'N') print('selected'); ?>>No</option>
								  <option value="U" <?php if ($homerecordinservicearea == 'U') print('selected'); ?>>Unknown</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="home-record-country" value="<?php print($homerecordcountry); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="home-record-option" value="us" <?php if ($homerecordoption == 'us') print('checked'); ?>>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="home-record-option" value="foreign" <?php if ($homerecordoption == 'foreign') print('checked'); ?>>Foreign Address
			  			</label>  
		  			</td>
					</tr>
					<tr>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="home-record-city" value="<?php print($homerecordcity); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="home-record-state">
								  <option value="00" <?php if ($homerecordstate == '00') print('selected'); ?>>--</option>
								  <option value="AL" <?php if ($homerecordstate == 'AL') print('selected'); ?>>AL</option>
								  <option value="AK" <?php if ($homerecordstate == 'AK') print('selected'); ?>>AK</option>
								  <option value="AZ" <?php if ($homerecordstate == 'AZ') print('selected'); ?>>AZ</option>
								  <option value="AR" <?php if ($homerecordstate == 'AR') print('selected'); ?>>AR</option>
							  	<option value="CA" <?php if ($homerecordstate == 'CA') print('selected'); ?>>CA</option>
					  			<option value="CO" <?php if ($homerecordstate == 'CO') print('selected'); ?>>CO</option>
							  	<option value="CT" <?php if ($homerecordstate == 'CT') print('selected'); ?>>CT</option>
							  	<option value="DE" <?php if ($homerecordstate == 'DE') print('selected'); ?>>DE</option>
								  <option value="DC" <?php if ($homerecordstate == 'DC') print('selected'); ?>>DC</option>
								  <option value="FL" <?php if ($homerecordstate == 'FL') print('selected'); ?>>FL</option>
								  <option value="GA" <?php if ($homerecordstate == 'GA') print('selected'); ?>>GA</option>
								  <option value="GU" <?php if ($homerecordstate == 'GU') print('selected'); ?>>GU</option>
								  <option value="HI" <?php if ($homerecordstate == 'HI') print('selected'); ?>>HI</option>
								  <option value="ID" <?php if ($homerecordstate == 'ID') print('selected'); ?>>ID</option>
								  <option value="IL" <?php if ($homerecordstate == 'IL') print('selected'); ?>>IL</option>
								  <option value="IN" <?php if ($homerecordstate == 'IN') print('selected'); ?>>IN</option>
								  <option value="IA" <?php if ($homerecordstate == 'IN') print('selected'); ?>>IA</option>
								  <option value="KS" <?php if ($homerecordstate == 'KS') print('selected'); ?>>KS</option>
								  <option value="KY" <?php if ($homerecordstate == 'KY') print('selected'); ?>>KY</option>
								  <option value="LA" <?php if ($homerecordstate == 'LA') print('selected'); ?>>LA</option>
								  <option value="MD" <?php if ($homerecordstate == 'MD') print('selected'); ?>>MD</option>
								  <option value="MI" <?php if ($homerecordstate == 'MI') print('selected'); ?>>MI</option>
								  <option value="MN" <?php if ($homerecordstate == 'MN') print('selected'); ?>>MN</option>
								  <option value="MO" <?php if ($homerecordstate == 'MO') print('selected'); ?>>MO</option>
								  <option value="MS" <?php if ($homerecordstate == 'MS') print('selected'); ?>>MS</option>
								  <option value="NY" <?php if ($fhaddressstate == 'NY') print('selected'); ?>>NY</option>
								  <option value="VA" <?php if ($homerecordstate == 'VA') print('selected'); ?>>VA</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="home-record-zipcode" value="<?php print($homerecordzipcode); ?>">
							</p>
						</td>
					</tr>
				</table>
		  	
			<!-- *********************** Schedule Interment *************************** -->
				<hr />
				<label>Schedule Interment</label>
				<table class="table">
					<thead>
					<tr>
						<th>Schedule</th>
						<th>Event</th>
						<th>Date</th>
						<th>Time</th>
						<th>Duration</th>
						<th>Shelter</th>
					</tr>
					</thead>
					<tbody>

			<!-- Loop through result set to build table -->
			<?php
				while ($row_event = mysql_fetch_array($result_event))
				{
					$eventdate = $row_event['event_year'] . "-" . $row_event['event_month'] . "-" . $row_event['event_day'];
					$eventtime = $row_event['event_time'];
					$eventduration = $row_event['event_duration_minutes'];
					$eventresource = $row_event['resource_id'];

					switch ($row_event['event_type_code'])
					{
					case 1:
					  $eventvalue = 'First Interment';
					  break;
					case 2:
					  $eventvalue = 'Subsequent Interment';
					  break;
					case 3:
					  $eventvalue = 'Memorial Service';
					  break;
					case 4:
					  $eventvalue = 'Disinterment';
					  break;
					default:
					  $eventvalue = 'Undefined Event';
					}

					print("<tr class='warning'>");
					print("<td><a class='btn btn-mini btn-info' title='View this Event' href ='./calendar.php?caseid=$cid&cem=$stid'><i class='icon-minus-sign'></i></a></td>");
					print("<td>" . $eventvalue . "</td>");
					print("<td>" . $eventdate . "</td>");
					print("<td>" . $eventtime . "</td>");
					print("<td>" . $eventduration . "</td>");
					print("<td>" . $eventresource . "</td>");
					print("</tr>");
				}
//				mysql_close($connection);						
				?>
					<tr class="warning">
						<td>
							<?php
								if($cemeteryofchoice == "000")
								{
									print("<a href ='#schedevent' class='btn btn-mini btn-info' disabled onclick=\"alert('You must select and save a Cemetery of Choice prior to scheduling an interment')\"><i class='icon-tasks'></i></a>");
								}
								else
								{
									print("<a title='Add Event' href ='./calendar.php?caseid=$cid&cem=$cemeteryofchoice' class='btn btn-mini btn-info'><i class='icon-plus-sign'></i></a>");
								}
							?>
						</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					</tbody>
				</table>

			<!-- *********************** Assign Gravesite *************************** -->
				<hr />
				<label id="assigngravesite">Assign Gravesite</label>
				<table class="table">
					<thead>
					<tr>
						<th>Assign</th>
						<th>Cemetery</th>
						<th>Grounds</th>
						<th>Section</th>
						<th>Row</th>
						<th>Site</th>
						<th>Status</th>
					</tr>
					</thead>
					<tbody>
					<tr class="warning">
						<td>
							<?php
								if($cemeteryofchoice == "000")
								{
									print("<a href ='#assigngravesite' class='btn btn-mini btn-info' disabled onclick=\"alert('You must select and save a Cemetery of Choice prior to assigning gravesite')\"><i class='icon-tasks'></i></a>");
								}
								else
								{
									print("<a href ='./selectgravesite.php?caseid=$cid' class='btn btn-mini btn-info'><i class='icon-tasks'></i></a>");
								}
							?>
						</td>

						<?php
							if($gravesite_assigned)
							{
								print("<td>$cemstationnumber</td>");
								print("<td>$cemgroundsname</td>");
								print("<td>$cemsectionname</td>");
								print("<td>$cemrowname</td>");
								print("<td>$gravesitename</td>");
								print("<td>$sitestatusvalue</td>");
							}
							else
							{
								print("<td>&nbsp;</td>");
								print("<td>&nbsp;</td>");
								print("<td>&nbsp;</td>");
								print("<td>&nbsp;</td>");
								print("<td>&nbsp;</td>");
								print("<td>&nbsp;</td>");
							}
						?>
						
					</tr>
					</tbody>
				</table>

			</div>

			<!-- *********************** Additional Information *************************** -->
			<div class="well">
				<span class="lead">Additional Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Remarks</label>
							<p>
							  <textarea class="span10" rows="3" name="case-remarks"><?php print($cremarks); ?></textarea>
							</p>
						</td>
					</tr>
				</table>

				<hr />
				<label>Documents and Images</label>
				<table class="table">
					<thead>
					<tr>
						<th>View</th>
						<th>Title</th>
						<th>Filename</th>
						<th>File Size</th>
						<th>Date Added</th>
					</tr>
					</thead>
					<tbody>
					<tr class="warning">
						<td><a href ="./document/NCA_Facts.pdf" target="blank" class="btn btn-mini btn-info "><i class="icon-file"></i></a></td>
						<td>NCA Facts</td>
						<td>NCA_Facts.pdf</td>
						<td>72 KB</td>
						<td>2013-05-10</td>
					</tr>
					<tr class="warning">
						<td><a href ="./document/VA40-0247.pdf" target="blank" class="btn btn-mini btn-info "><i class="icon-file"></i></a></td>
						<td>PMC Request Form</td>
						<td>VA40-0247.pdf</td>
						<td>564 KB</td>
						<td>2013-05-10</td>
					</tr>
					<tr class="warning">
						<td><a href ="./image/ncalogo-225x225.jpg" target="blank" class="btn btn-mini btn-info "><i class="icon-picture"></i></a></td>
						<td>NCA Logo</td>
						<td>ncalogo-225-225.jpg</td>
						<td>20 KB</td>
						<td>2013-05-14</td>
					</tr>
					</tbody>
				</table>

			</div>

			<!-- *********************** Form Actions *************************** -->
      <div class="form-actions">
				<input class="btn btn-primary" id="submit" type="submit" name="submit" value="Save">
				<input class="btn btn-primary" id="submit" type="submit" name="submit" value="Reassign">
				<input class="btn" type="submit" name="submit" value="Cancel">
				<span class="submit-error">&nbsp;&nbsp; *Data Entry Issues, see items in red*</span>
      </div>

		  </form>
		</div>

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./include/footer-inc.php";
		?>
		
  </body>
</html>