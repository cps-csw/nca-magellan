<?php session_start(); ?>

<!DOCTYPE html>
<!-- Typical HTML file provided by the Bootstrap Getting Started site -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Add Veteran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link rel="stylesheet" href="./bootstrap/css/bootstrap-responsive.css" media="screen">
    
  	<style type="text/css">
  		body	{	padding-top: 60px;
  						padding-bottom: 18px;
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

		<!-- PHP Variables -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$footername = "Chuck Sylvester";
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());
			$vetstatus = "01";
		?>

    <!-- Page Header -->
		<div class="container">
	    <h2>Add Veteran</h2>
   		<p>This page is used to create a new Veteran record.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** New Case Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="veteransave.php">

			<!-- *********************** Hidden Fields *************************** -->
			<input type="hidden" name="user-id" value="<?php print($uname); ?>">
			<input type="hidden" name="veteran-id" value="0">
			<input type="hidden" name="create-date" value="<?php print($createdate); ?>">
			<input type="hidden" name="create-time" value="<?php print($createtime); ?>">
			<input type="hidden" name="station" value="<?php print($ustation); ?>">
			<input type="hidden" name="veteran-status-code" value="<?php print($vetstatus); ?>">

			<!-- *********************** Record Information *************************** -->
			<div class="well">
				<span class="lead">Record Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Veteran ID</label>
							<p>
								<input type="text" class="span2" name="veteran-id" value="(auto generated)" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Veteran Status</label>
							<p>
							  &nbsp;<input type="text" class="span3" name="veteran-status" value="New" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Create Date</label>
							<p>
								&nbsp;<input type="text" class="span2" name="create-date-ro" value="<?php print($createdate); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Create Time</label>
							<p>
								&nbsp;<input type="text" class="span2" name="create-time-ro" value="<?php print($createtime); ?>" disabled>
							</p>
						</td>

<!-- (don't need here, since we check docs for decedent and also have similar section below in eligibility)
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="documents-reviewed" value="reviewed">Documents Reviewed
		  			  </label>
		  			</td>
-->
					</tr>
				</table>

				<table>
					<tr>
						<td>
							<label class="label">Owner ID</label>
							<p>
								<input type="text" class="span2" name="user-id-ro" value="<?php print($uname); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Owner Station</label>
							<p>
								&nbsp;<select class="span5" name="station-ro" disabled>
								  <option value="826" <?php if ($ustation == '826') print('selected'); ?>>826 &nbsp;Alexandria National Cemetery, VA</option>
								  <option value="832" <?php if ($ustation == '832') print('selected'); ?>>832 &nbsp;Biloxi National Cemetery, MS</option>
								  <option value="839" <?php if ($ustation == '839') print('selected'); ?>>839 &nbsp;Culpeper National Cemetery, VA</option>
								  <option value="911" <?php if ($ustation == '911') print('selected'); ?>>911 &nbsp;Florida National Cemetery, FL</option>
								  <option value="888" <?php if ($ustation == '888') print('selected'); ?>>888 &nbsp;Ft. Logan National Cemetery, CO</option>
								  <option value="890" <?php if ($ustation == '890') print('selected'); ?>>890 &nbsp;Ft. McPherson National Cemetery, NE</option>
								  <option value="894" <?php if ($ustation == '894') print('selected'); ?>>894 &nbsp;Ft. Snelling National Cemetery, MN</option>
								  <option value="923" <?php if ($ustation == '923') print('selected'); ?>>923 &nbsp;Great Lakes National Cemetery, MI</option>
								  <option value="928" <?php if ($ustation == '928') print('selected'); ?>>928 &nbsp;Jacksonville National Cemetery, MI</option>
								  <option value="852" <?php if ($ustation == '852') print('selected'); ?>>852 &nbsp;Jefferson Barracks National Cemetery, MO</option>
								  <option value="858" <?php if ($ustation == '858') print('selected'); ?>>858 &nbsp;Little Rock National Cemetery, AR</option>
								  <option value="859" <?php if ($ustation == '859') print('selected'); ?>>859 &nbsp;Marietta National Cemetery, GA</option>
								  <option value="101" <?php if ($ustation == '101') print('selected'); ?>>101 &nbsp;National Cemetery Scheduling Office</option>
								  <option value="101" <?php if ($ustation == '101') print('selected'); ?>>101 &nbsp;National Cemetery Scheduling Office</option>
								  <option value="872" <?php if ($ustation == '872') print('selected'); ?>>872 &nbsp;Quantico National Cemetery, VA</option>
								  <option value="901" <?php if ($ustation == '901') print('selected'); ?>>901 &nbsp;Riverside National Cemetery, CA</option>
								  <option value="824" <?php if ($ustation == '824') print('selected'); ?>>824 &nbsp;Woodlawn National Cemetery, NY</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="duplicate-record" value="duplicate">Duplicate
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
							<label class="label">First Name</label>
							<p>
								<input type="text" class="span3" name="veteran-fname">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Middle Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="veteran-mname">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Last Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="veteran-lname">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Suffix</label>
							<p>
								&nbsp;<input type="text" class="span2" name="veteran-suffix">
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<label class="label">Master Veteran Index ID</label>
							<p>
								<input type="text" class="span3 name="veteran-mvi-id" value="(auto generated)" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">SSN</label><span class="help-inline">000-00-0000</span>
							<p>
								&nbsp;<input type="text" class="span3" name="veteran-ssn">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Gender</label>						
							<p>
								&nbsp;<select class="span2" name="veteran-gender">
									<option value="00" selected>--</option>
							  	<option value="01">Male</option>
							  	<option value="02">Female</option>
									<option value="99">Unknown</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Race</label>
							<p>
								&nbsp;<select class="span3" name="veteran-race">
									<option value="00" selected>--</option>
							  	<option value="01">American Indian or Alaska Native</option>
							  	<option value="02">Asian</option>
							  	<option value="03">Black or African American</option>
							  	<option value="04">Native Hawaiian or Other Pacific Islander</option>
							  	<option value="05">White</option>
									<option value="99">Unknown</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Birth Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								<input type="text" class="span3" name="veteran-birth-date">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Death Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								&nbsp;<input type="text" class="span3" name="veteran-death-date">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Age</label>
							<p>
								&nbsp;<input type="text" class="span2" value="(auto generated)" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Marital Status</label>
							<p>
								<select class="span3" name="veteran-marital-status">
								  <option value="00" selected>--</option>
								  <option value="01">Single</option>
				  				<option value="02">Married</option>
								  <option value="03">Divorced</option>
								  <option value="04">Widowed</option>
								  <option value="05">Separated</option>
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
								<input type="text" class="span3" name="veteran-service-number">
							</p>
						</td>
						<td>
						<td>
							&nbsp;<label class="label">Military Status</label>						
							<p>
								&nbsp;<select class="span3" name="military-status">
								  <option value="00" selected>--</option>
								  <option value="01">Active Duty</option>
								  <option value="02">Military Reserve</option>
								  <option value="03">Retired</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Discharge Type</label>						
							<p>
								&nbsp;<select class="span3" name="discharge-type">
								  <option value="00" selected>--</option>
								  <option value="01">Honorable</option>
								  <option value="02">Dishonorable</option>
								  <option value="03">Medical</option>
								  <option value="99">Other</option>
								</select>
							</p>
						</td>
					</tr>
				</table>
			</div>


			<!-- *********************** Period of Service *************************** -->
			<div class="well">
				<span class="lead">Period of Service</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Branch of Service</label>						
							<p>
								<select class="span2" name="branch-of-service1">
								  <option value="00" selected>--</option>
								  <option value="01">Army</option>
								  <option value="02">Navy</option>
								  <option value="03">Air Force</option>
								  <option value="04">Marine Corps</option>
								  <option value="05">US Coast Guard</option>
								  <option value="06">National Guard</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Highest Rank</label>						
							<p>
								&nbsp;<select class="span3" name="highest-rank1">
								  <option value="00" selected>--</option>
								  <option value="01">Rank One</option>
								  <option value="02">Rank Two</option>
								  <option value="03">Rank Three</option>
								  <option value="04">Rank Four</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">EOD Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								&nbsp;<input type="text" class="span2" name="eod-date1">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">RAD Date</label><span class="help-inline">yyyy-mm-dd</span>
							<p>
								&nbsp;<input type="text" class="span2" name="rad-date1">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Years of Service</label>
							<p>
								&nbsp;<input type="text" class="span2" value="(auto generated)" disabled>
							</p>
						</td>
					<tr>
					<tr>
						<td>
							<p>
								<select class="span2" name="branch-of-service2">
								  <option value="00" selected>--</option>
								  <option value="01">Army</option>
								  <option value="02">Navy</option>
								  <option value="03">Air Force</option>
								  <option value="04">Marine Corps</option>
								  <option value="05">US Coast Guard</option>
								  <option value="06">National Guard</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;<select class="span3" name="highest-rank2">
								  <option value="00" selected>--</option>
								  <option value="01">Rank One</option>
								  <option value="02">Rank Two</option>
								  <option value="03">Rank Three</option>
								  <option value="04">Rank Four</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;<input type="text" class="span2" name="eod-date2">
							</p>
						</td>
						<td>
							<p>
								&nbsp;<input type="text" class="span2" name="rad-date2">
							</p>
						</td>
						<td>
							<p>
								&nbsp;<input type="text" class="span2" value="(auto generated)" disabled>
							</p>
						</td>
					<tr>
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
								  <option value="00">--</option>
								  <option value="01">World War I</option>
								  <option value="02">World War II</option>
								  <option value="03">Korean Conflict</option>
								  <option value="04">Vietnam Era</option>
								  <option value="05">Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;&nbsp;&nbsp;<label class="label">Valor / Non Valor Award</label>						
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00">--</option>
								  <option value="01">Award One</option>
								  <option value="02">Award Two</option>
								  <option value="03">Award Three</option>
								  <option value="04">Award Four</option>
								  <option value="05">Award Five</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span4" name="war-period">
								  <option value="00">--</option>
								  <option value="01">World War I</option>
								  <option value="02">World War II</option>
								  <option value="03">Korean Conflict</option>
								  <option value="04">Vietnam Era</option>
								  <option value="05">Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00">--</option>
								  <option value="01">Award One</option>
								  <option value="02">Award Two</option>
								  <option value="03">Award Three</option>
								  <option value="04">Award Four</option>
								  <option value="05">Award Five</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span4" name="war-period">
								  <option value="00">--</option>
								  <option value="01">World War I</option>
								  <option value="02">World War II</option>
								  <option value="03">Korean Conflict</option>
								  <option value="04">Vietnam Era</option>
								  <option value="05">Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00">--</option>
								  <option value="01">Award One</option>
								  <option value="02">Award Two</option>
								  <option value="03">Award Three</option>
								  <option value="04">Award Four</option>
								  <option value="05">Award Five</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<p>
								<select class="span4" name="war-period">
								  <option value="00">--</option>
								  <option value="01">World War I</option>
								  <option value="02">World War II</option>
								  <option value="03">Korean Conflict</option>
								  <option value="04">Vietnam Era</option>
								  <option value="05">Gulf War</option>
								</select>
							</p>
						</td>
						<td>
							<p>
								&nbsp;&nbsp;&nbsp;&nbsp;<select class="span4" name="valor-award">
								  <option value="00">--</option>
								  <option value="01">Award One</option>
								  <option value="02">Award Two</option>
								  <option value="03">Award Three</option>
								  <option value="04">Award Four</option>
								  <option value="05">Award Five</option>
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
								  <option value="00" selected>--</option>
								  <option value="01">Automated Check</option>
								  <option value="02">Reviewed DD-214</option>
								  <option value="03">Reviewed Other Documents</option>
								  <option value="99">Other</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
			  			  <input type="checkbox" name="capital-crime">Capital Crime
							</label>
							&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="person-interest">Person of Interest
							</label>
							&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="sexual-criminal">Sexual Criminal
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
							  <textarea class="span10" rows="3" name="veteran-remarks"></textarea>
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
						<td><a href ="#" class="btn btn-mini btn-info "><i class="icon-file"></i></a></td>
						<td>(unassigned)</td>
						<td>(unassigned)</td>
						<td>(unassigned)</td>
						<td>(unassigned)</td>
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
		  include "./footer-inc.php";
		?>
		
  </body>
</html>