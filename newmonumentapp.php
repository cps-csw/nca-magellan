<?php session_start(); ?>

<!DOCTYPE html>
<!-- Create new Interment Case record -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | New Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
  	<link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

  	<style type="text/css">
  		body		{	padding-top: 60px;
  							padding-bottom: 18px;
	  						background-color: <?php print($_SESSION['fav_color']); ?>;	}
			.submit-error, .decedent-fname-error, .decedent-lname-error,
			.decedent-ssn-error	{	color: red;
														padding-left: 10px;
														padding-right: 10px;	}

		  #sortable 		{ list-style-type: none; margin: 0; padding: 0; width: 60%; }
		  #sortable li	{ margin: 0 3px 3px 3px; padding: 0.4em; padding-left: 1.5em; font-size: 1.4em; height: 18px; }
		  #sortable li span { position: absolute; margin-left: -1.3em; }
		  
		  .headstone		{	border-style: outset;
		  								border-width: 8px;
		  								background-color: white;
		  								padding: 10px;
		  								height: 350px;
		  								width: 170px;
		  								border-top-left-radius:  80px 50px;
		  								border-top-right-radius: 80px 50px;
		  								text-align: center;
		  								color: gray;
		  								text-transform:uppercase;
		  							}
		  							
		  .hsname				{	font-size: 18pt;
		  								line-height: 130%;
		  							}
		  								
		  .hsline				{	font-size: 12pt;
		  								line-heigt: 125%;
		  							}
		  
		  .emblem				{	padding: 10pt;
									   width: 55px;
									   height: 55px;
		  							}
	  </style>

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="./bootstrap/js/jquery191.js"></script>
    <script src="./bootstrap/js/jquery-ui-1.10.3.custom.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>
    <script src="./bootstrap/js/ncamagellan-caseedit.js"></script>
    <script src="./bootstrap/js/ncamagellan-memorial.js"></script>

		<!-- ********** PHP Functions ********** -->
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

		// convert database format (yyyy-mm-dd) to Headstone display format (mm dd yyyy)
		function convertHsDate($date1)
		{
			$date2 = date_create($date1);
			$date3 = date_format($date2, 'M d Y');
			return($date3);
		}

		// Determine name title, based on gender code
		function nameTitle($genderCode)
		{
			switch ($genderCode)
			{
			case '01':
			  $title = 'Mr.';
			  break;
			case '02':
			  $title = 'Ms.';
			  break;
			case '03':
			  $title = 'Mr./Ms.';
			  break;
			default:
			  $title = 'Mr./Ms.';
			}
			return($title);
		}

		// Determine name His/Her, based on gender code
		function nameHisHer($genderCode)
		{
			switch ($genderCode)
			{
			case '01':
			  $title = 'his';
			  break;
			case '02':
			  $title = 'her';
			  break;
			case '03':
			  $title = 'his/her';
			  break;
			default:
			  $title = 'his/her';
			}
			return($HisHer);
		}

		// Get Decedent Relationship to Veteran Value
		function getRelToVetValue($code)
		{
			switch ($code)
			{
			case '01':
			  $value = 'Veteran (Self)';
			  break;
			case '02':
			  $value = 'Wife';
			  break;
			case '03':
			  $value = 'Husband';
			  break;
			case '04':
			  $value = 'Son (Minor Child)';
			  break;
			case '05':
			  $value = 'Daughter (Minor Child)';
			  break;
			case '06':
			  $value = 'Stepson (Minor Child)';
			  break;
			case '07':
			  $value = 'Stepdaughter (Minor Child)';
			  break;
			case '08':
			  $value = 'Adult Dependent Son';
			  break;
			case '09':
			  $value = 'Adult Dependent Daughter';
			  break;
			case '10':
			  $value = 'Adult Dependent Stepson';
			  break;
			case '11':
			  $value = 'Adult Dependent Stepdaughter';
			  break;
			case '99':
			  $value = 'Other';
			  break;
			default:
			  $value = 'Other';
			}
			return($value);
		}

		// Get Burial Type value for Interment
		function getBurialTypeValue($code)
		{
			switch ($code)
			{
			case '01':
			  $value = 'First Interment';
			  break;
			case '02':
			  $value = 'Subsequent Interment';
			  break;
			case '03':
			  $value = 'Memorial';
			  break;
			case '04':
			  $value = 'Disinterment';
			  break;
			default:
			  $value = 'Unknown';
			}
			return($value);
		}

		// Get Remains Type value for Interment
		function getRemainsTypeValue($code)
		{
			switch ($code)
			{
			case '01':
			  $value = 'Casket';
			  break;
			case '02':
			  $value = 'Cremains';
			  break;
			case '03':
			  $value = 'Memorial Service Only';
			  break;
			default:
			  $value = 'Unknown';
			}
			return($value);
		}

		?>
    
		<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="./bootstrap/js/html5.js"></script>
    <![endif]-->

		<!-- ********** JavaScript: load the home.php page ********** -->
		<script>
		function getHome()
		{
			window.location = "./home.php";
		}
		</script>

  <script>
	  $(function()
	  {
  	  $( "#sortable" ).sortable();
    	$( "#sortable" ).disableSelection();
	  });
  </script>

  </head>
  <body>
		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>

 		<!-- Include Menu Template Code from Include File -->
		<?php include "./menu-memorial-inc.php"; ?>

		<!-- PHP Variables and Get User's Station Name-->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$footername = "Chuck Sylvester";
			$selectedcase = $_POST['option-case'];
			
			$action = $_POST['submit'];			
			if ($action == "Cancel")
			{
				// Temporary hack to handle Cancel event
				// Call JavaScript function to load home page
				print("<hr />");
				print("Redirecting to home page...<br />");
				print("<script>getHome();</script>");
			}
			
	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";

			// ********** Build SELECT query for selected Interment Case **********
			$query_get_case = "SELECT * FROM interment_case WHERE id='" . $selectedcase . "'";

			// Run SELECT query	
			$result_get_case = mysql_query($query_get_case, $connection);
			if (!$result_get_case)
			{
    		die ('GET CASE Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("GET CASE Select Query Successful... ");
			}			
	
			// Get Value from selected row		
			$row_case = mysql_fetch_array($result_get_case);
			if (!$row_case)
			{
	    	print("CASE No Rows Found, try a lower case id number" . mysql_error());
	    	die("<body /><html />");
			}
			else
			{
//				print("CASE Row Found... ");
			}

			$caseownerid = $row_case['user_account_id'];			
			$stid = $row['user_station_id'];

			$cdate = $row_case['contact_date'];
			$ctime = $row_case['contact_time'];
			$cstatus = $row_case['case_status_code'];

			$decfname = $row_case['decedent_firstname'];
			$decmname = $row_case['decedent_middlename'];
			$declname = $row_case['decedent_lastname'];
			$monumentname = $decfname . " " . $decmname . " " . $declname;
			
			$decsuffix = $row_case['decedent_suffix'];
			$decssn = $row_case['decedent_ssn'];
			$decgendercd = $row_case['decedent_gender_code'];
			
			$dectitle = nameTitle($decgendercd);
			$decHisHer = nameHisHer($decgendercd);
//			$decHeShe = nameHeShe($decgendercd);

			$decedentbdate = $row_case['decedent_birth_date'];
			$decbdate = convertDate($decedentbdate);
			$hsbdate = convertHsDate($decedentbdate);

			$decedentddate = $row_case['decedent_death_date'];
			$decddate = convertDate($decedentddate);
			$hsddate = convertHsDate($decedentddate);

			$decage = calculateAge($decbdate, $decddate);
			
			$decreltovetcd = $row_case['decedent_rel_to_vet_code'];
			$decreltovetvalue = getRelToVetValue($decreltovetcd);
			
			$decactiveduty = $row_case['decedent_active_duty'];

			$deccapitalcrime = $row_case['decedent_capital_crime'];
			$decpersoninterest = $row_case['decedent_person_interest'];
			$decsexualcriminal = $row_case['decedent_sexual_criminal'];
			$docrev = $row_case['docs_reviewed'];

			$fhid = $row_case['funeral_home_id'];
			$fhfname = $row_case['funeral_home_firstname'];
			$fhlname = $row_case['funeral_home_lastname'];
			$fhphone = $row_case['funeral_home_phone'];
			$fhfax = $row_case['funeral_home_fax'];
			$fhemail = $row_case['funeral_home_email'];
			$fhnoemail = $row_case['funeral_home_no_email'];
			$fhaddress1 = $row_case['funeral_home_address_line1'];
			$fhaddress2 = $row_case['funeral_home_address_line2'];
			$fhaddresscity = $row_case['funeral_home_address_city'];
			$fhaddressstate = $row_case['funeral_home_address_state'];
			$fhaddresszip = $row_case['funeral_home_address_zipcode'];
			$fhaddresscountry = $row_case['funeral_home_address_country'];
			$fhaddressoption = $row_case['funeral_home_address_option'];

			$nokfname = $row_case['nok_firstname'];
			$nokmname = $row_case['nok_middlename'];
			$noklname = $row_case['nok_lastname'];
			$noksuffix = $row_case['nok_suffix'];
			$nokreltodeccd = $row_case['nok_rel_to_dec_code'];
			$nokssn = $row_case['nok_ssn'];
			$nokphone = $row_case['nok_phone'];
			$nokfax = $row_case['nok_fax'];
			$nokemail = $row_case['nok_email'];
			$noknoemail = $row_case['nok_no_email'];
			$nokaddress1 = $row_case['nok_address_line1'];
			$nokaddress2 = $row_case['nok_address_line2'];
			$nokaddresscity = $row_case['nok_address_city'];
			$nokaddressstate = $row_case['nok_address_state'];
			$nokaddresszip = $row_case['nok_address_zipcode'];
			$nokaddresscountry = $row_case['nok_address_country'];
			$nokaddressoption = $row_case['nok_address_option'];

			$cemeteryofchoice = $row_case['cemetery_of_choice'];

			$burialtypecode = $row_case['burial_type'];
			$burialtypevalue = getBurialTypeValue($burialtypecode);

			$remainstypecode = $row_case['remains_type'];
			$remainstypevalue = getRemainsTypeValue($remainstypecode);
			
			$casketurnsize = $row_case['casket_urn_size'];
			$casketurnsizeother = $row_case['casket_urn_size_other'];
			$linertype = $row_case['liner_type'];
			$militaryhonors = $row_case['military_honors'];
			$religiousemblem = $row_case['religious_emblem'];
			$homerecordinservicearea = $row_case['home_record_in_service_area'];
			$homerecordcountry = $row_case['home_record_country'];
			$homerecordoption = $row_case['home_record_option'];
			$homerecordcity = $row_case['home_record_city'];
			$homerecordstate = $row_case['home_record_state'];
			$homerecordzipcode = $row_case['home_record_zipcode'];

			$cremarks = $row_case['case_remarks'];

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
//				print("OWNERNAME: Select Query Successful <br /><br />");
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
//				print("OWNERNAME: Row Found <br />");
			}			

			$caseownername = $row_ownername['username'];

			// build SELECT query for case_status_value
			$query_get_casestatusvalue = "SELECT case_status_value FROM case_status_code where case_status_code='" . $cstatus . "'";

				// Run SELECT query	against case_status_code table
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

			// ********** build SELECT query for station name **********
			$query_get_station = "SELECT cemetery_name FROM cemetery where cemetery_station_number='" . $ustation . "'";

			// Run SELECT query	against cemetery table
			$result_station = mysql_query($query_get_station, $connection);
			if (!$result_station)
			{
    		die ('STATION: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("STATION: Select Query Successful <br /><br />");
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
//				print("STATION: Row Found <br />");
			}			

			$cemeteryname = $ustation . "&nbsp;&nbsp;" . $row_station['cemetery_name'];

			// ************** Get Assigned Veteran (if not found, there is a logic error somewhere) ***************
			// build SELECT query for assigned Veteran
			$query_get_decedentveteran = "SELECT veteran_id FROM decedent_veteran WHERE interment_case_id='" . $selectedcase . "'";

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

			// Get Value from selected row
			$row_decedentveteran = mysql_fetch_array($result_get_decedentveteran);
			if (!$row_decedentveteran)
			{
  	  	print("DECEDENT_VETERAN: No Rows Found, gravesite not assigned... " . mysql_error());
				$veteran_assigned = 0;
			}
			else
			{
//				print("DECEDENT_VETERAN: Row Found... ");
				$decveteranid = $row_decedentveteran['veteran_id'];
				$veteran_assigned = 1;
			}

			// ********** Get VETERAN record for selected Cemtery *******************
			// *** If veteran record not found, there is a logic error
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
//					print("VETERAN: Fetch Array Successful <br /><br />");
				}

					$vetlastname = $row_veteran['veteran_lastname'];
					$vetmiddlename = $row_veteran['veteran_middlename'];
					$vetfirstname = $row_veteran['veteran_firstname'];
					$vetfullname = $vetfirstname . " " . $vetmiddlename . " " . $vetlastname;
					
					$vetgendercd = $row_veteran['veteran_gender_code'];
					$vettitle = nameTitle($vetgendercd);
					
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
				}

			// ************************** Get Decedent Gravesite record  ****************************
			// *** All we need now is id so we can pull up details about the gravesite.
			// *** If record not found, we have a logic error... this case should have gravesite
			// **************************************************************************************
			
			// build SELECT query for Decedent Gravesite
			$query_get_decedentgravesite = "SELECT gravesite_id FROM decedent_gravesite WHERE case_id='" . $selectedcase . "'";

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
	    	print("DECEDENT_GRAVESITE: No Rows Found, gravesite not assigned... " . mysql_error());
					$gravesite_assigned = 0;
			}
			else
			{
//				print("DECEDENT_GRAVESITE: Row Found... ");
					$decgravesiteid = $row_decedentgravesite['gravesite_id'];
					$gravesite_assigned = 1;
			}

			// ********** Get GRAVESITE records for selected Cemtery *******************
			// *** gravesite_assigned should always be 1, otherwise logic error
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
	    <h2>New Application</h2>
   		<p>This page is used to create a new monument application.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** New Case Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="#">

		<!-- *********************** Hidden Fields *************************** -->
		<input type="hidden" name="user-id" value="<?php print($uname); ?>">
		<input type="hidden" name="case-id" value="0">
		<input type="hidden" name="contact-date" value="<?php print($cdate); ?>">
		<input type="hidden" name="station" value="<?php print($ustation); ?>">
		<input type="hidden" name="contact-time" value="<?php print($ctime); ?>">
		<input type="hidden" name="case-status-code" value="<?php print($cstatuscode); ?>">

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
								<input type="text" class="span2" name="case-id" value="<?php print($selectedcase); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-case-status" rel="popover"><label class="label">Case Status</label></a>
							<p>
							  &nbsp;<input type="text" class="span3" name="case-status-value-ro" value="<?php print($cstatusvalue); ?>" disabled>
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
							<a href="#" id="tooltip-user-id" rel="popover"><label class="label">Owner</label></a>
							<p>
								<input type="text" class="span2" name="user-id-ro" value="<?php print($uname); ?>" disabled>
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
			</div>

			<!-- *********************** Monument Information *************************** -->
			<div class="well">
				<span class="lead">Monument Information</span>
				<br /><br />

				<ul class="nav nav-tabs" id="myTab">
				  <li><a href="#decedent">Decedent</a></li>
				  <li><a href="#veteran">Veteran</a></li>
				  <li><a href="#interment">Interment</a></li>
				  <li><a href="#gravesite">Gravesite</a></li>
				</ul>
 
				<div class="tab-content">
				  <div class="tab-pane" id="decedent">
				  	The decedent for this monument application is <?php print($monumentname); ?>.
				  	<?php print($dectitle . " " . $declname); ?>'s age at the time of death was <?php print($decage); ?>.<br />
						<?php print($dectitle . " " . $declname); ?>'s relationship to an eligible veteran is <?php print($decreltovetvalue); ?>.
				  </div>
				  <div class="tab-pane" id="veteran">
				  	The eligible veteran associated with <?php print($dectitle . " " . $declname); ?> is <?php print($vetfullname); ?>.</br>
				  	This is the first monument associated with <?php print($vettitle . " " . $vetlastname); ?>.
				  </div>
				  <div class="tab-pane" id="interment">
				  	The burial type for this interment is <?php print($burialtypevalue); ?>.
				  	The remains type is <?php print($remainstypevalue); ?>.<br />
				  	Additional information will be presented here.
				  </div>
				  <div class="tab-pane" id="gravesite">
				  	The assigned gravesite is located on the <?php print($cemgroundsname); ?> grounds.<br />
				  	The gravesite location is Section: <?php print($cemsectionname); ?>, Row: <?php print($cemrowname); ?>, Site: <?php print($gravesitename); ?>.
				  </div>
				</div>

				<script>
				  $(function ()
				  {
				    $('#myTab a:first').tab('show');
				  })
				</script>
 
				<script>
				$('#myTab a').click(function (e)
				{
				  e.preventDefault();
				  $(this).tab('show');
				})
				</script>

			</div>

			<!-- ********************* Text Area and Visual Layout Area ********************** -->
			<div class="well">
				<span class="lead">Monument Inscription</span>
				<br /><br />
			  <div class="row-fluid">
			    <div class="span6">
						<h4>Inscription Text</h4>

						<select class="span7" name="religious-emblem" onchange="changeImage(value);">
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

						<ul id="sortable">
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-name" value="<?php print($monumentname); ?>" onKeyUp="changeHsTextName(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line1" value="SF 1" onKeyUp="changeHsTextL1(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line2" value="US NAVY" onKeyUp="changeHsTextL2(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line3" value="EM 3" onKeyUp="changeHsTextL3(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line4" value="US COAST GUARD" onKeyUp="changeHsTextL4(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line5" value="VIETNAM" onKeyUp="changeHsTextL5(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line6" value="<?php print($hsbdate); ?>" onKeyUp="changeHsTextL6(value);">
						  </li>
						  <li>
						  	<span><small>=</small></span><input class="span10" type="text" name="monument-line7" value="<?php print($hsddate); ?>" onKeyUp="changeHsTextL7(value);">
						  </li>
						</ul>
			    </div>
			    
			    <div class="span6">
						<h4>Visual Rendering</h4>
						<div class="span10">
							<p class="headstone">

							<img id="emblemPreview" class="emblem" src="./image/emblem<?php print($religiousemblem); ?>.png">
								<br />
								<span class="hsname" id="hs-text-name"><?php print($monumentname); ?></span>
								<br />
								<span class="hsline" id="hs-text-l1">SF 1</span>
								<br />
								<span class="hsline" id="hs-text-l2">US NAVY</span>
								<br />
								<span class="hsline" id="hs-text-l3">EM 3</span>
								<br />
								<span class="hsline" id="hs-text-l4">US COAST GUARD</span>
								<br />
								<span class="hsline" id="hs-text-l5">VIETNAM</span>
								<br />
								<span class="hsline" id="hs-text-l6"><?php print($hsbdate); ?></span>
								<br />
								<span class="hsline" id="hs-text-l7"><?php print($hsddate); ?></span>
							</p>
						</div>
			    </div>
			  </div>
			</div>			    

			<!-- *********************** Form Actions *************************** -->
      <div class="form-actions">
				<input class="btn btn-primary" id="submit" type="submit" name="submit" value="Save">
				<input class="btn" type="reset" name="reset" value="Reset">
				<input class="btn" type="submit" name="submit" value="Cancel">
				<span class="submit-error">*Invalid entry, see items in red*</span>
      </div>

		  </form>
		</div>

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./footer-inc.php";
		?>
		
  </body>
</html>