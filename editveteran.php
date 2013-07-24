<?php session_start(); ?>

<!DOCTYPE html>
<!-- Typical HTML file provided by the Bootstrap Getting Started site -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Edit Veteran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
  
  	<style type="text/css">
  		body	{	padding-top: 60px;
  						padding-bottom: 20px;
  						background-color: <?php print($_SESSION['fav_color']); ?>;	}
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
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>

		<!-- PHP Functions -->
		<?php
			function calculateAge($bdate, $ddate)
			{
				$byear = date("Y", strtotime($bdate));
				$bmonth = date("m", strtotime($bdate));
				$bday = date("d", strtotime($bdate));

				if($ddate == "0000-00-00")
				{
					$dyear = date("Y", strtotime("0000"));
				}
				else
				{
					$dyear = date("Y", strtotime($ddate));
				}
				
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

			function calculateServiceYears($startdate, $enddate)
			{
				$syear = date("Y", strtotime($startdate));
				$smonth = date("m", strtotime($startdate));
				$sday = date("d", strtotime($startdate));

				$eyear = date("Y", strtotime($enddate));
				$emonth = date("m", strtotime($enddate));
				$eday = date("d", strtotime($enddate));
								
				$yeardiff = $eyear - $syear;

				if($emonth < $smonth)
				{
					$yeardiff -= 1;
				}
				else if($emonth == $smonth and $eday < $sday)
				{
					$yeardiff -=1;
				}

				return ($yeardiff);
			}
		?>

		<!-- PHP Variables and Database Select -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());
			$veteranstatus = "01";
			$veteranid = $_GET['veteranid'];

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// *************************** Get Veteran Record *****************************
			// build SELECT query for veteran id
			$query_get_veteran = "SELECT * FROM veteran WHERE id='" . $veteranid . "'";

			// Run SELECT query	
			$result = mysql_query($query_get_veteran, $connection);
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
			
			$stid = $row['user_station_id'];
			$docrev = $row['docs_reviewed'];

			$createdate = $row['create_date'];
			$createtime = $row['create_time'];
			$veteranstatus = $row['veteran_status_code'];
			$duplicateflag = $row['duplicate_record'];

			$vetfname = $row['veteran_firstname'];
			$vetmname = $row['veteran_middlename'];
			$vetlname = $row['veteran_lastname'];
			$vetsuffix = $row['veteran_suffix'];
			$vetssn = $row['veteran_ssn'];
			$vetgendercd = $row['veteran_gender_code'];
			$vetracecd = $row['veteran_race'];
			$vetbdate = $row['veteran_birth_date'];
			$vetddate = $row['veteran_death_date'];			
			$vetage = calculateAge($vetbdate, $vetddate);
			$vetmaritalstatus = $row['veteran_marital_status'];

			$vetservicenumber = $row['veteran_service_number'];
			$militarystatus = $row['veteran_military_status'];
			$dischargetype = $row['veteran_discharge_type_code'];
			$verificationmethod = $row['veteran_verification_method_code'];
			$capitalcrime = $row['veteran_capital_crime'];
			$personinterest = $row['veteran_person_interest'];
			$sexualcriminal = $row['veteran_sexual_criminal'];

			$veteranremarks = $row['veteran_remarks'];

			// *************************** Get Period_of_Service Records *****************************
			// build SELECT query for veteran id
			$query_get_pos = "SELECT * FROM period_of_service WHERE veteran_id='" . $veteranid . "'";

			// Run SELECT query	
			$result_pos = mysql_query($query_get_pos, $connection);
			if (!$result_pos)
			{
    		die ('POS: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("POS: Select Query Successful... ");
			}			
			
			mysql_close($connection);						
		?>

    <!-- Page Header -->
		<div class="container">
	    <h2>Edit Veteran</h2>
   		<p>This page is used to edit an existing Veteran Record.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** Edit Case Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="veteransave.php">

		<!-- *********************** Hidden Fields *************************** -->
		<input type="hidden" name="veteran-id" value="<?php print($veteranid); ?>">
		<input type="hidden" name="station" value="<?php print($stid); ?>">

			<!-- *********************** User Information *************************** -->
			<div class="well">
				<span class="lead">Record Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-vet-veteran-id" rel="popover"><label class="label">Veteran ID</label></a>
							<p>
								<input type="text" class="span2" name="case-id-ro" value="<?php print($veteranid); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-veteran-status" rel="popover"><label class="label">Veteran Status</label></a>
							<p>
							  &nbsp;<input type="text" class="span3" name="veteran-status" value="Established" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-create-date" rel="popover"><label class="label">Create Date</label></a>							<p>
								&nbsp;<input type="text" class="span2" name="create-date-ro" value="<?php print($createdate); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-create-time" rel="popover"><label class="label">Create Time</label></a>							<p>
								&nbsp;<input type="text" class="span2" name="create-time-ro" value="<?php print($createtime); ?>" disabled>
							</p>
						</td>

<!-- Don't need here
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="documents-reviewed" value="reviewed" <?php if($docrev == 'reviewed') print('checked'); ?>>Documents Reviewed
		  			  </label>
		  			</td>
-->
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-vet-user-id" rel="popover"><label class="label">Owner ID</label></a>
							<p>
								<input type="text" class="span2" name="user-id-ro" value="<?php print($uname); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-station" rel="popover"><label class="label">Owner Station</label></a>
							<p>
								&nbsp;<select class="span5" name="station-ro" disabled>
								  <option value="826" <?php if ($stid == '826') print('selected'); ?>>826 &nbsp;Alexandria National Cemetery, VA</option>
								  <option value="832" <?php if ($stid == '832') print('selected'); ?>>832 &nbsp;Biloxi National Cemetery, MS</option>
								  <option value="839" <?php if ($stid == '839') print('selected'); ?>>839 &nbsp;Culpeper National Cemetery, VA</option>
								  <option value="911" <?php if ($stid == '911') print('selected'); ?>>911 &nbsp;Florida National Cemetery, FL</option>
								  <option value="888" <?php if ($stid == '888') print('selected'); ?>>888 &nbsp;Ft. Logan National Cemetery, CO</option>
								  <option value="890" <?php if ($stid == '890') print('selected'); ?>>890 &nbsp;Ft. McPherson National Cemetery, NE</option>
								  <option value="894" <?php if ($stid == '894') print('selected'); ?>>894 &nbsp;Ft. Snelling National Cemetery, MN</option>
								  <option value="923" <?php if ($stid == '923') print('selected'); ?>>923 &nbsp;Great Lakes National Cemetery, MI</option>
								  <option value="928" <?php if ($stid == '928') print('selected'); ?>>928 &nbsp;Jacksonville National Cemetery, MI</option>
								  <option value="852" <?php if ($stid == '852') print('selected'); ?>>852 &nbsp;Jefferson Barracks National Cemetery, MO</option>
								  <option value="858" <?php if ($stid == '858') print('selected'); ?>>858 &nbsp;Little Rock National Cemetery, AR</option>
								  <option value="859" <?php if ($stid == '859') print('selected'); ?>>859 &nbsp;Marietta National Cemetery, GA</option>
								  <option value="101" <?php if ($stid == '101') print('selected'); ?>>101 &nbsp;National Cemetery Scheduling Office</option>
								  <option value="872" <?php if ($stid == '872') print('selected'); ?>>872 &nbsp;Quantico National Cemetery, VA</option>
								  <option value="901" <?php if ($stid == '901') print('selected'); ?>>901 &nbsp;Riverside National Cemetery, CA</option>
								  <option value="824" <?php if ($stid == '824') print('selected'); ?>>824 &nbsp;Woodlawn National Cemetery, NY</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="duplicate-record" value="duplicate" <?php if($duplicateflag == 'duplicate') print('checked'); ?>>Duplicate
		  			  </label>
		  			</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Veteran Demographics *************************** -->
			<div class="well">
				<span class="lead">Veteran Demographics</span>
				<br /><br />			
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-vet-firstname" rel="popover"><label class="label">First Name</label></a>
							<p>
								<input type="text" class="span3" name="veteran-fname" value="<?php print($vetfname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-middlename" rel="popover"><label class="label">Middle Name</label></a>							<p>
								&nbsp;<input type="text" class="span3" name="veteran-mname" value="<?php print($vetmname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-lastname" rel="popover"><label class="label">Last Name</label></a>							<p>
								&nbsp;<input type="text" class="span3" name="veteran-lname" value="<?php print($vetlname); ?>">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-vet-suffix" rel="popover"><label class="label">Suffix</label></a>							<p>
								&nbsp;<input type="text" class="span2" name="veteran-suffix" value="<?php print($vetsuffix); ?>">
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<a href="#" id="tooltip-vet-mvi" rel="popover"><label class="label">Master Veteran Index</label></a>
							<p>
								<input type="text" class="span3 name="veteran-mvi-id" value="(auto generated)" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">SSN</label><span class="help-inline">000-00-0000</span>
							<p>
								&nbsp;<input type="text" class="span3" name="veteran-ssn" value="<?php print($vetssn); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Gender</label>						
							<p>
								&nbsp;<select class="span2" name="veteran-gender">
									<option value="00" <?php if ($vetgendercd == '00') print('selected'); ?>>--</option>
							  	<option value="01" <?php if ($vetgendercd == '01') print('selected'); ?>>Male</option>
							  	<option value="02" <?php if ($vetgendercd == '02') print('selected'); ?>>Female</option>
									<option value="99" <?php if ($vetgendercd == '99') print('selected'); ?>>Unknown</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Race</label>						
							<p>
								&nbsp;<select class="span3" name="veteran-race">
									<option value="00" <?php if ($vetracecd == '00') print('selected'); ?>>--</option>
							  	<option value="01" <?php if ($vetracecd == '01') print('selected'); ?>>American Indian or Alaska Native</option>
							  	<option value="02" <?php if ($vetracecd == '02') print('selected'); ?>>Asian</option>
							  	<option value="03" <?php if ($vetracecd == '03') print('selected'); ?>>Black or African American</option>
							  	<option value="04" <?php if ($vetracecd == '04') print('selected'); ?>>Native Hawaiian or Other Pacific Islander</option>
							  	<option value="05" <?php if ($vetracecd == '05') print('selected'); ?>>White</option>
									<option value="99" <?php if ($vetracecd == '99') print('selected'); ?>>Unknown</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Birth Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								<input type="text" class="span3" name="veteran-birth-date" value="<?php print($vetbdate); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Death Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								&nbsp;<input type="text" class="span3" name="veteran-death-date" value="<?php print($vetddate); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Age</label>
							<p>
								&nbsp;<input type="text" class="span2" value="<?php print($vetage); ?>" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Marital Status</label>
							<p>
								<select class="span3" name="veteran-marital-status">
								  <option value="00" <?php if ($vetmaritalstatus == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($vetmaritalstatus == '01') print('selected'); ?>>Single</option>
				  				<option value="02" <?php if ($vetmaritalstatus == '02') print('selected'); ?>>Married</option>
								  <option value="03" <?php if ($vetmaritalstatus == '03') print('selected'); ?>>Divorced</option>
								  <option value="04" <?php if ($vetmaritalstatus == '04') print('selected'); ?>>Widowed</option>
								  <option value="05" <?php if ($vetmaritalstatus == '05') print('selected'); ?>>Separated</option>
								</select>
							</p>
						</td>
					</tr>
				</table>												
			</div>  <!-- /well -->

			<!-- *********************** Military Status *************************** -->
			<div class="well">
				<span class="lead">Military Status</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Service Number</label>
							<p>
								<input type="text" class="span3" name="veteran-service-number" value="<?php print($vetservicenumber); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Military Status</label>						
							<p>
								&nbsp;<select class="span3" name="military-status">
								  <option value="00" <?php if ($militarystatus == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($militarystatus == '01') print('selected'); ?>>Active Duty</option>
								  <option value="02" <?php if ($militarystatus == '02') print('selected'); ?>>Military Reserve</option>
								  <option value="03" <?php if ($militarystatus == '03') print('selected'); ?>>Retired</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Discharge Type</label>
							<p>
								&nbsp;<select class="span3" name="discharge-type">
								  <option value="00" <?php if ($dischargetype == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($dischargetype == '01') print('selected'); ?>>Honorable</option>
								  <option value="02" <?php if ($dischargetype == '02') print('selected'); ?>>Dishonorable</option>
								  <option value="03" <?php if ($dischargetype == '03') print('selected'); ?>>Medical</option>
								  <option value="99" <?php if ($dischargetype == '99') print('selected'); ?>>Other</option>
								</select>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Period of Service *************************** -->
			<!-- Loop through result set to populate 2 (initially) POS records -->

			<?php
				// manually fetch up to two POS records (fix this logic later)
				$rowcount = 0;
				
				$row_pos = mysql_fetch_array($result_pos);
				if($row_pos)
				{
					$branchcode1 = $row_pos['branch_of_service_code'];
					$highestrank1 = $row_pos['highest_rank'];
					$eoddate1 = $row_pos['eod_date'];
					$raddate1 = $row_pos['rad_date'];
					$years1 = calculateServiceYears($eoddate1, $raddate1);
					$rowcount++;

					$row_pos = mysql_fetch_array($result_pos);
					if($row_pos)
					{
						$branchcode2 = $row_pos['branch_of_service_code'];
						$highestrank2 = $row_pos['highest_rank'];
						$eoddate2 = $row_pos['eod_date'];
						$raddate2 = $row_pos['rad_date'];
						$years2 = calculateServiceYears($eoddate2, $raddate2);
						$rowcount++;
				  }
				}
			?>
			
			<div class="well">
				<span class="lead">Period of Service</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Branch of Service</label>						
							<p>
								<select class="span2" name="branch-of-service1">
								  <option value="00" <?php if ($branchcode1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($branchcode1 == '01') print('selected'); ?>>Army</option>
								  <option value="02" <?php if ($branchcode1 == '02') print('selected'); ?>>Navy</option>
								  <option value="03" <?php if ($branchcode1 == '03') print('selected'); ?>>Air Force</option>
								  <option value="04" <?php if ($branchcode1 == '04') print('selected'); ?>>Marine Corps</option>
								  <option value="05" <?php if ($branchcode1 == '05') print('selected'); ?>>US Coast Guard</option>
								  <option value="06" <?php if ($branchcode1 == '06') print('selected'); ?>>National Guard</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Highest Rank</label>						
							<p>
								&nbsp;<select class="span3" name="highest-rank1">
								  <option value="00" <?php if ($highestrank1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($highestrank1 == '01') print('selected'); ?>>Rank One</option>
								  <option value="02" <?php if ($highestrank1 == '02') print('selected'); ?>>Rank Two</option>
								  <option value="03" <?php if ($highestrank1 == '03') print('selected'); ?>>Rank Three</option>
								  <option value="04" <?php if ($highestrank1 == '04') print('selected'); ?>>Rank Four</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">EOD Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								&nbsp;<input type="text" class="span2" name="eod-date1" value="<?php print($eoddate1); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">RAD Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								&nbsp;<input type="text" class="span2" name="rad-date1" value="<?php print($raddate1); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Years of Service</label>
							<p>
								&nbsp;<input type="text" class="span2" value="<?php print($years1); ?>" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span2" name="branch-of-service2">
								  <option value="00" <?php if ($branchcode2 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($branchcode2 == '01') print('selected'); ?>>Army</option>
								  <option value="02" <?php if ($branchcode2 == '02') print('selected'); ?>>Navy</option>
								  <option value="03" <?php if ($branchcode2 == '03') print('selected'); ?>>Air Force</option>
								  <option value="04" <?php if ($branchcode2 == '04') print('selected'); ?>>Marine Corps</option>
								  <option value="05" <?php if ($branchcode2 == '05') print('selected'); ?>>US Coast Guard</option>
								  <option value="06" <?php if ($branchcode2 == '06') print('selected'); ?>>National Guard</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;<select class="span3" name="highest-rank2">
								  <option value="00" <?php if ($highestrank2 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($highestrank2 == '01') print('selected'); ?>>Rank One</option>
								  <option value="02" <?php if ($highestrank2 == '02') print('selected'); ?>>Rank Two</option>
								  <option value="03" <?php if ($highestrank2 == '03') print('selected'); ?>>Rank Three</option>
								  <option value="04" <?php if ($highestrank2 == '04') print('selected'); ?>>Rank Four</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;<input type="text" class="span2" name="eod-date2" value="<?php print($eoddate2); ?>">
							</p>
						</td>
						<td>
							<p>
								&nbsp;<input type="text" class="span2" name="rad-date2" value="<?php print($raddate2); ?>">
							</p>
						</td>
						<td>
							<p>
								&nbsp;<input type="text" class="span2" value="<?php print($years2); ?>" disabled>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Monument Information *************************** -->
			<div class="well">
				<span class="lead">Monument Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">War Period</label>						
							<p>
								<select class="span4" name="war-period">
								  <option value="00" <?php if ($warperiod1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($warperiod1 == '01') print('selected'); ?>>World War I</option>
								  <option value="02" <?php if ($warperiod1 == '02') print('selected'); ?>>World War II</option>
								  <option value="03" <?php if ($warperiod1 == '03') print('selected'); ?>>Korean Conflict</option>
								  <option value="04" <?php if ($warperiod1 == '04') print('selected'); ?>>Vietnam Era</option>
								  <option value="05" <?php if ($warperiod1 == '05') print('selected'); ?>>Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;&nbsp;&nbsp;<label class="label">Valor / Non Valor Award</label>						
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00" <?php if ($valoraward1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($valoraward1 == '01') print('selected'); ?>>Award One</option>
								  <option value="02" <?php if ($valoraward1 == '02') print('selected'); ?>>Award Two</option>
								  <option value="03" <?php if ($valoraward1 == '03') print('selected'); ?>>Award Three</option>
								  <option value="04" <?php if ($valoraward1 == '04') print('selected'); ?>>Award Four</option>
								  <option value="05" <?php if ($valoraward1 == '05') print('selected'); ?>>Award Five</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span4" name="war-period">
								  <option value="00" <?php if ($warperiod1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($warperiod1 == '01') print('selected'); ?>>World War I</option>
								  <option value="02" <?php if ($warperiod1 == '02') print('selected'); ?>>World War II</option>
								  <option value="03" <?php if ($warperiod1 == '03') print('selected'); ?>>Korean Conflict</option>
								  <option value="04" <?php if ($warperiod1 == '04') print('selected'); ?>>Vietnam Era</option>
								  <option value="05" <?php if ($warperiod1 == '05') print('selected'); ?>>Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00" <?php if ($valoraward1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($valoraward1 == '01') print('selected'); ?>>Award One</option>
								  <option value="02" <?php if ($valoraward1 == '02') print('selected'); ?>>Award Two</option>
								  <option value="03" <?php if ($valoraward1 == '03') print('selected'); ?>>Award Three</option>
								  <option value="04" <?php if ($valoraward1 == '04') print('selected'); ?>>Award Four</option>
								  <option value="05" <?php if ($valoraward1 == '05') print('selected'); ?>>Award Five</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span4" name="war-period">
								  <option value="00" <?php if ($warperiod1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($warperiod1 == '01') print('selected'); ?>>World War I</option>
								  <option value="02" <?php if ($warperiod1 == '02') print('selected'); ?>>World War II</option>
								  <option value="03" <?php if ($warperiod1 == '03') print('selected'); ?>>Korean Conflict</option>
								  <option value="04" <?php if ($warperiod1 == '04') print('selected'); ?>>Vietnam Era</option>
								  <option value="05" <?php if ($warperiod1 == '05') print('selected'); ?>>Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00" <?php if ($valoraward1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($valoraward1 == '01') print('selected'); ?>>Award One</option>
								  <option value="02" <?php if ($valoraward1 == '02') print('selected'); ?>>Award Two</option>
								  <option value="03" <?php if ($valoraward1 == '03') print('selected'); ?>>Award Three</option>
								  <option value="04" <?php if ($valoraward1 == '04') print('selected'); ?>>Award Four</option>
								  <option value="05" <?php if ($valoraward1 == '05') print('selected'); ?>>Award Five</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span4" name="war-period">
								  <option value="00" <?php if ($warperiod1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($warperiod1 == '01') print('selected'); ?>>World War I</option>
								  <option value="02" <?php if ($warperiod1 == '02') print('selected'); ?>>World War II</option>
								  <option value="03" <?php if ($warperiod1 == '03') print('selected'); ?>>Korean Conflict</option>
								  <option value="04" <?php if ($warperiod1 == '04') print('selected'); ?>>Vietnam Era</option>
								  <option value="05" <?php if ($warperiod1 == '05') print('selected'); ?>>Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00" <?php if ($valoraward1 == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($valoraward1 == '01') print('selected'); ?>>Award One</option>
								  <option value="02" <?php if ($valoraward1 == '02') print('selected'); ?>>Award Two</option>
								  <option value="03" <?php if ($valoraward1 == '03') print('selected'); ?>>Award Three</option>
								  <option value="04" <?php if ($valoraward1 == '04') print('selected'); ?>>Award Four</option>
								  <option value="05" <?php if ($valoraward1 == '05') print('selected'); ?>>Award Five</option>
								</select>
							</p>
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
							&nbsp;<label class="label">Verification Method</label>						
							<p>
								&nbsp;<select class="span3" name="verification-method">
								  <option value="00" <?php if ($verificationmethod == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($verificationmethod == '01') print('selected'); ?>>Automated Check</option>
								  <option value="02" <?php if ($verificationmethod == '02') print('selected'); ?>>Reviewed DD-214</option>
								  <option value="03" <?php if ($verificationmethod == '03') print('selected'); ?>>Reviewed Other Documents</option>
								  <option value="99" <?php if ($verificationmethod == '99') print('selected'); ?>>Other</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
			  			  <input type="checkbox" name="capital-crime" <?php if($capitalcrime) print('checked'); ?>>Capital Crime
							</label>
							&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="person-interest" <?php if($personinterest) print('checked'); ?>>Person of Interest
							</label>
							&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="sexual-criminal" <?php if($sexualcriminal) print('checked'); ?>>Sexual Criminal
							</label>
		  			</td>
					</tr>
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
							  <textarea class="span10" rows="3" name="veteran-remarks"><?php print($veteranremarks); ?></textarea>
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
				<input class="btn btn-primary" type="submit" name="submit" value="Save">
				<input class="btn" type="submit" name="submit" value="Cancel">
      </div>

		  </form>
		</div>

 		<!-- Include Footer Template Code from Include File -->
 		<?php
 			$name="Chuck Sylvester";
		  include "./footer-inc.php";
		?>
		
  </body>
</html>