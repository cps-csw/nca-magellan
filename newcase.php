<?php session_start(); ?>

<!DOCTYPE html>
<!-- Create new Interment Case record -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | New Case</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
  	<link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link href="./bootstrap/css/jquery-ui-1.10.3.custom.css" rel="stylesheet">

  	<style type="text/css">
  		body		{	padding-top: 60px;
  							padding-bottom: 18px;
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

		<!-- PHP Variables and Get User's Station Name-->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
//			$footername = "Chuck Sylvester";  (deprecated, remove after testing)
			$cdate = date("Y-m-d");
			$ctime = date("H:i:s", time());
			$cstatuscode = "01";

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";

			// ********** Get User Station Name **********
			// build SELECT query for station name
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

			// ********** Get Case Status Value **********
			// build SELECT query for station name
			$query_get_casestatus = "SELECT case_status_value FROM case_status_code where case_status_code='" . $cstatuscode . "'";

			// Run SELECT query	against cemetery table
			$result_get_casestatus = mysql_query($query_get_casestatus, $connection);
			if (!$result_get_casestatus)
			{
    		die ('CASE STATUS: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("CASE STATUS: Select Query Successful <br /><br />");
			}			

			// Get Value from selected row		
			$row_casestatus = mysql_fetch_array($result_get_casestatus);
			if (!$row_casestatus)
			{
	    	print("CASE STATUS: No Rows Found" . mysql_error());
  	  	print("<br /><br />");
			}
			else
			{
//				print("CASE STATUS: Row Found <br />");
			}			

			$cstatusvalue = $row_casestatus['case_status_value'];

		?>

    <!-- Page Header -->
		<div class="container">
	    <h2>New Case</h2>
   		<p>This page is used to create a new case for a decedent.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** New Case Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="casesave.php">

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
								<input type="text" class="span2" name="case-id" value="(auto generated)" disabled>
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
							<a href="#" id="tooltip-user-id" rel="popover"><label class="label">Owner ID</label></a>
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

				<hr />
				<label id="docsandimages">Case History</label>
				<table class="table">
					<thead>
					<tr>
						<th>Action</th>
						<th>User ID</th>
						<th>Transaction Date</th>
						<th>Transaction Time</th>
						<th>Case Status</th>
					</tr>
					</thead>
					<tbody>
					<tr class="warning">
						<td>&nbsp;</td>
						<td> </td>
						<td> </td>
						<td> </td>
						<td> </td>
					</tr>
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
								<input id="decedent-fname" type="text" class="span3" name="decedent-fname">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-dec-middle-name" rel="popover"><label class="label">Middle Name</label></a>
							<p>
								&nbsp;<input type="text" class="span3" name="decedent-mname">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-dec-last-name" rel="popover"><label class="label">Last Name</label></a>
							<span class="decedent-lname-error">*Required*</span>
							<p>
								&nbsp;<input id="decedent-lname" type="text" class="span3" name="decedent-lname">
							</p>
						</td>
						<td>
							&nbsp;<a href="#" id="tooltip-dec-suffix" rel="popover"><label class="label">Suffix</label></a>
							<p>
								&nbsp;<input type="text" class="span2" name="decedent-suffix">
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
								&nbsp;<input id="decedent-ssn" type="text" class="span3" name="decedent-ssn">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Gender</label>						
							<p>
								&nbsp;<select class="span2" name="decedent-gender">
									<option value="00" selected>--</option>
							  	<option value="01">Male</option>
							  	<option value="02">Female</option>
									<option value="99">Unknown</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Birth Date</label><span class="help-inline">month/day/year</span>
							<p>
								<input type="date" class="span3" id="dec-birth-date" name="dec-birth-date">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Death Date</label><span class="help-inline">month/day/year</span>
							<p>
								&nbsp;<input type="text" class="span3" id="dec-death-date" name="dec-death-date">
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
							<label class="label">Relationship to Veteran</label>
							<p>
								<select class="span3" name="relation-to-veteran">
								  <option value="00" selected>--</option>
								  <option value="01">Veteran (Self)</option>
				  				<option value="02">Wife</option>
								  <option value="03">Husband</option>
								  <option value="04">Son (Minor Child)</option>
								  <option value="05">Daughter (Minor Child)</option>
								  <option value="06">Stepson (Minor Child)</option>
								  <option value="07">Stepdaughter (Minor Child)</option>
								  <option value="08">Adult Dependent Son</option>
								  <option value="09">Adult Dependent Daughter</option>
								  <option value="10">Adult Dependent Stepson</option>
								  <option value="11">Adult Dependent Stepdaughter</option>
								  <option value="99">Other</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="decedent-active-duty">Active Duty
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
								  <option value="UNK">--</option>
								  <option value="Yes">Yes</option>
								  <option value="No" >No</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Person of Interest</label>
							<p>
								&nbsp;<select class="span2" name="decedent-person-interest">
								  <option value="UNK">--</option>
								  <option value="Yes">Yes</option>
								  <option value="No" >No</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Sexual Criminal</label>
							<p>
								&nbsp;<select class="span2" name="decedent-sexual-criminal">
								  <option value="UNK">--</option>
								  <option value="Yes">Yes</option>
								  <option value="No" >No</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;&nbsp;<label class="checkbox">
		  			  	<input type="checkbox" name="documents-reviewed">Documents Reviewed
		  			  </label>
		  			</td>

					</tr>
				</table>

				<hr />
				<label id="assignvetern">Assign Veteran to Decedent</label>
				<table class="table">
					<thead>
					<tr>
						<th>Assign</th>
						<th>Veteran ID</th>
						<th>Last Name</th>
						<th>First Name</th>
						<th>SSN</th>
						<th>Status</th>
					</tr>
					</thead>
					<tbody>
					<tr class="warning">
						<td><a href ="#assignveteran" class="btn btn-mini btn-info" onclick="alert('Please Establish case prior to assigning a Veteran')" disabled><i class="icon-user"></i></a></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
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
								  <option value="0" selected>--</option>
								  <option value="1">AL - Adamsville - Crestview Memorial Funeral Home</option>
				  				<option value="2">AL - Adamsville - Marshal Gardens Mortuary</option>
								  <option value="3">AL - Birmingham - Eastside Funeral Home</option>
								  <option value="4">AL - Birmingham - Jefferson Memorial Funeral Home</option>
								  <option value="5">AL - Birmingham - Smith & Gaston Funeral Home</option>
								  <option value="6">CA - Los Angeles - Miller Jones Mortuary</option>
								  <option value="7">CA - Los Angeles - Bay Side Mortuary</option>
								  <option value="8">CA - Los Angeles - Rogers Lambert Funeral Home</option>
								  <option value="9">CA - San Diego - Looper & Sons Funeral Home</option>
								  <option value="10">CA - San Diego - Southern California Mortuary</option>
								  <option value="11">CA - San Francisco - Cypress Hill Memorial Park</option>
								  <option value="12">FL - Green Cove Springs - Jones-Gallagher Funeral Home</option>
								  <option value="13">FL - Miami - Florida Funeral Home & Crematory</option>
								  <option value="14">FL - St. Petersburg - Sunnyside Cemetery</option>
								  <option value="15">FL - Starke - Jones-Gallagher Funeral Home</option>
								  <option value="16">NY - New York - Empire State Gardens</option>
								  <option value="17">NY - New York - Harrison Memorial Gardens</option>
								  <option value="18">MN - Minneapolis - Gill Brothers Funeral Chapels</option>
								  <option value="19">MN - Saint Paul - Anderson Funeral Homes</option>
								  <option value="20">VA - Alexandria - First Memorial Chapels</option>
								  <option value="99">Other</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Contact First Name</label>
							<p>
								<input type="text" class="span3" name="funeral-home-firstname">
							</p>
						</td>
						<td colspan="4">
							&nbsp;<label class="label">Contact Last Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-lastname">
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Contact Phone</label><span class="help-inline">555-555-5555</span>
							<p>
								<input type="text" class="span3" name="funeral-home-phone">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Contact Fax</label><span class="help-inline">555-555-5555</span>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-fax">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Email Address</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-email">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;<label class="checkbox" >  
		  				  <input type="checkbox" name="funeral-home-no-email">No Email Exits  
			  			</label>  
						</td>
					</tr>
					<tr>
						<td>
							&nbsp;<label class="label">Address Line 1</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-line1">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Address Line 2</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-line2">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-city">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="funeral-home-address-state">
								  <option value="00" selected>--</option>
								  <option value="AL">AL</option>
								  <option value="AK">AK</option>
								  <option value="AZ">AZ</option>
								  <option value="AR">AR</option>
							  	<option value="CA">CA</option>
					  			<option value="CO">CO</option>
							  	<option value="CT">CT</option>
							  	<option value="DE">DE</option>
								  <option value="DC">DC</option>
								  <option value="FL">FL</option>
								  <option value="GA">GA</option>
								  <option value="GU">GU</option>
								  <option value="HI">HI</option>
								  <option value="ID">ID</option>
								  <option value="IL">IL</option>
								  <option value="IN">IN</option>
								  <option value="IA">IA</option>
								  <option value="KS">KS</option>
								  <option value="KY">KY</option>
								  <option value="LA">LA</option>
								  <option value="MD">MD</option>
								  <option value="MD">MI</option>
								  <option value="MD">MN</option>
								  <option value="MO">MO</option>
								  <option value="MD">MS</option>
								  <option value="NY">NY</option>
								  <option value="VA">VA</option>

								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="funeral-home-address-zipcode">
							</p>
						</td>
					</tr>
						<td>
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="funeral-home-address-country">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="funeral-home-address-option" value="us" checked>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="funeral-home-address-option" value="foreign">Foreign Address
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
								<input type="text" class="span3" name="nok-fname">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Middle Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-mname">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Last Name</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-lname">
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Suffix</label>
							<p>
								&nbsp;<input type="text" class="span2" name="nok-suffix">
							</p>
						</td>
					<tr>
						<td>
							<label class="label">Relationship to Decedent</label>
						  <p>  
								<select class="span3" name="nok-rel-to-decedent">
							  	<option value="00" selected>--</option>
								  <option value="01">Husband</option>
								  <option value="02">Wife</option>
								  <option value="03">Father</option>
								  <option value="04">Mother</option>
								  <option value="05">Son</option>
									<option value="06">Daughter</option>
								  <option value="07">Stepson</option>
									<option value="08">Stepdaughter</option>
								  <option value="09">Brother</option>
									<option value="10">Sister</option>
								  <option value="11">Nephew</option>
									<option value="12">Niece</option>
								  <option value="13">Grandson</option>
								  <option value="14">Granddaughter</option>
								  <option value="15">Family Friend</option>
								  <option value="16">Not Related</option>
				 				  <option value="99">Other Relative</option>
								</select>
					  	</p>
					  </td>
						<td colspan="4">
							&nbsp;<label class="label">Next of Kin SSN</label><span class="help-inline">000-00-0000</span>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-ssn">
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Contact Phone</label><span class="help-inline">555-555-5555</span>
							<p>
								<input type="text" class="span3" name="nok-phone">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Contact Fax</label><span class="help-inline">555-555-5555</span>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-fax">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Email Address</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-email">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;<label class="checkbox" >  
		  				  <input type="checkbox" name="nok-no-email">No Email Exits  
			  			</label>  
						</td>
					</tr>
					<tr>
						<td>
							&nbsp;<label class="label">Address Line 1</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-line1">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Address Line 2</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-line2">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-city">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="nok-address-state">
								  <option value="00" selected>--</option>
								  <option value="AL">AL</option>
								  <option value="AK">AK</option>
								  <option value="AZ">AZ</option>
								  <option value="AR">AR</option>
							  	<option value="CA">CA</option>
					  			<option value="CO">CO</option>
							  	<option value="CT">CT</option>
							  	<option value="DE">DE</option>
								  <option value="DC">DC</option>
								  <option value="FL">FL</option>
								  <option value="GA">GA</option>
								  <option value="GU">GU</option>
								  <option value="HI">HI</option>
								  <option value="ID">ID</option>
								  <option value="IL">IL</option>
								  <option value="IN">IN</option>
								  <option value="IA">IA</option>
								  <option value="KS">KS</option>
								  <option value="KY">KY</option>
								  <option value="LA">LA</option>
								  <option value="MD">MD</option>
								  <option value="MD">MI</option>
								  <option value="MD">MN</option>
								  <option value="MO">MO</option>
								  <option value="MD">MS</option>
								  <option value="NY">NY</option>
								  <option value="VA">VA</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="nok-address-zipcode">
							</p>
						</td>
					</tr>
						<td>
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="nok-address-country">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="nok-address-option" id="nok-address-us" value="us" checked>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="nok-address-option" id="nok-address-foreign" value="foreign">Foreign Address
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
								  <option value="000" selected>---</option>
								  <option value="826">826 &nbsp;Alexandria National Cemetery, VA</option>
								  <option value="832">832 &nbsp;Biloxi National Cemetery, MS</option>
								  <option value="805">805 &nbsp;Calverton National Cemetery, NY</option>
								  <option value="839">839 &nbsp;Culpeper National Cemetery, VA</option>
								  <option value="911">911 &nbsp;Florida National Cemetery, FL</option>
								  <option value="888">888 &nbsp;Ft. Logan National Cemetery, CO</option>
								  <option value="890">890 &nbsp;Ft. McPherson National Cemetery, NE</option>
								  <option value="894">894 &nbsp;Ft. Snelling National Cemetery, MN</option>
								  <option value="923">923 &nbsp;Great Lakes National Cemetery, MI</option>
								  <option value="928">928 &nbsp;Jacksonville National Cemetery, MI</option>
								  <option value="852">852 &nbsp;Jefferson Barracks National Cemetery, MO</option>
								  <option value="858">858 &nbsp;Little Rock National Cemetery, AR</option>
								  <option value="859">859 &nbsp;Marietta National Cemetery, GA</option>
								  <option value="872">872 &nbsp;Quantico National Cemetery, VA</option>
								  <option value="901">901 &nbsp;Riverside National Cemetery, CA</option>
								  <option value="824">824 &nbsp;Woodlawn National Cemetery, NY</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Burial Type</label>						
							<p>
								&nbsp;<select class="span3" name="burial-type">
								  <option value="00" selected>--</option>
								  <option value="01">First Interment</option>
								  <option value="02">Subsequent Interment</option>
									<option value="03">Memorial</option>
								  <option value="04">Disinterment</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Remains Type</label>						
							<p>
								&nbsp;<select class="span3" name="remains-type">
								  <option value="00" selected>--</option>
								  <option value="01">Casket</option>
								  <option value="02">Cremains</option>
								  <option value="03">Memorial Service Only</option>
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
								  <option value="00" selected>--</option>
								  <option value="01">Standard</option>
								  <option value="02">Oversize</option>
							  	<option value="03">Infant</option>
							  	<option value="04">Other</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Cask/Urn Size Other</label>
							<p>
								&nbsp;<input type="text" class="span5" name="casket-urn-size-other">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Liner Type</label>
							<p>
								&nbsp;<select class="span3" name="liner-type">
								  <option value="00" selected>--</option>
								  <option value="01">Government Liner</option>
								  <option value="02">Private Vault</option>
							  	<option value="03">Other</option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Military Honors</label>
							<p>
								<select class="span3" name="military-honors">
								  <option value="00" selected>--</option>
								  <option value="01">US Army</option>
								  <option value="02">US Navy</option>
									<option value="03">US Air Force</option>
								  <option value="04">US Marine Corps</option>
								  <option value="05">US Coast Guard</option>
								  <option value="06">National Guard</option>
								  <option value="07">Cemetery Honor Guard</option>
								  <option value="08">Volunteer Organization</option>
								  <option value="09">Other</option>
								  <option value="99">None Requested</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Religious Emblem</label>
							<p>
								&nbsp;<select class="span5" name="religious-emblem" onchange="changeImage(value);">
								  <option value="00" selected>--</option>
								  <option value="01">01 &nbsp;Latin Cross</option>
								  <option value="02">02 &nbsp;Buddhist (Wheel of Righteousness)</option>
							  	<option value="03">03 &nbsp;Judaism (Star of David)</option>
							  	<option value="04">04 &nbsp;Presbyterian Cross</option>
							  	<option value="05">05 &nbsp;Russian Orthodox Cross</option>
							  	<option value="06">06 &nbsp;Lutheran Cross</option>
							  	<option value="07">07 &nbsp;Episcopal Cross</option>
							  	<option value="08">08 &nbsp;Unitarian Church / Unitarian Universalist Assoc</option>
							  	<option value="09">09 &nbsp;United Methodist Church</option>
							  	<option value="10">10 &nbsp;Aaronic Order Church</option>
							  	<option value="11">11 &nbsp;Mormon-Angel Moroni</option>
							  	<option value="12">12 &nbsp;Native American Church of North America</option>
							  	<option value="13">13 &nbsp;Serbian Orthodox</option>
							  	<option value="14">14 &nbsp;Greek Cross</option>
							  	<option value="16">16 &nbsp;Atheist</option>
							  	<option value="17">17 &nbsp;Muslim Crescent and Star</option>
							  	<option value="18">18 &nbsp;Hindu</option>
							  	<option value="20">20 &nbsp;Community of Christ</option>
							  	<option value="21">21 &nbsp;Sufism Reoriented</option>
							  	<option value="27">27 &nbsp;United Moravian Church</option>
							  	<option value="29">29 &nbsp;Christian Church</option>
							  	<option value="31">31 &nbsp;United Church of Christ</option>
							  	<option value="33">33 &nbsp;Presbyterian Church (USA)</option>
							  	<option value="40">40 &nbsp;Seventh Day Adventist Church</option>
							  	<option value="41">41 &nbsp;Celtic Cross</option>
							  	<option value="46">46 &nbsp;Catholic Celtic Cross</option>
							  	<option value="47">47 &nbsp;The First Church of Christ, Scientist</option>
							  	<option value="48">48 &nbsp;Medicine Wheel</option>
							  	<option value="53">53 &nbsp;Four Directions</option>
					  			<option value="99">99 &nbsp;None Requested</option>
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
								  <option value="0" selected>--</option>
								  <option value="Y">Yes</option>
								  <option value="N">No</option>
								  <option value="U">Unknown</option>
								</select>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="home-record-country">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="home-record-option" id="home-record-us" value="us" checked>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="home-record-option" id="home-record-foreign" value="foreign">Foreign Address
			  			</label>  
		  			</td>
					</tr>
					<tr>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="home-record-city">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="home-record-state">
								  <option value="00" selected>--</option>
								  <option value="AL">AL</option>
								  <option value="AK">AK</option>
								  <option value="AZ">AZ</option>
								  <option value="AR">AR</option>
							  	<option value="CA">CA</option>
					  			<option value="CO">CO</option>
							  	<option value="CT">CT</option>
							  	<option value="DE">DE</option>
								  <option value="DC">DC</option>
								  <option value="FL">FL</option>
								  <option value="GA">GA</option>
								  <option value="GU">GU</option>
								  <option value="HI">HI</option>
								  <option value="ID">ID</option>
								  <option value="IL">IL</option>
								  <option value="IN">IN</option>
								  <option value="IA">IA</option>
								  <option value="KS">KS</option>
								  <option value="KY">KY</option>
								  <option value="LA">LA</option>
								  <option value="MD">MD</option>
								  <option value="MD">MI</option>
								  <option value="MD">MN</option>
								  <option value="MO">MO</option>
								  <option value="MD">MS</option>
								  <option value="NY">NY</option>
								  <option value="VA">VA</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="home-record-zipcode">
							</p>
						</td>
					</tr>
				</table>
		  	
				<hr />
				<label id="scheduleinterment">Schedule Interment</label>
				<table class="table">
					<thead>
					<tr>
						<th>Schedule</th>
						<th>Date</th>
						<th>Time</th>
						<th>Shelter</th>
						<th>Section</th>
						<th>Row</th>
					</tr>
					</thead>
					<tbody>
					<tr class="warning">
						<td><a href ="#scheduleinterment" class="btn btn-mini btn-info" onclick="alert('Please Establish case prior to scheduling Interment')" disabled><i class="icon-calendar"></i></a></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					</tbody>
				</table>

				<hr />
				<label id="assigngravesite">Assign Gravesite</label>
				<table class="table">
					<thead>
					<tr>
						<th>Assign</th>
						<th>Date</th>
						<th>Time</th>
						<th>Shelter</th>
						<th>Section</th>
						<th>Row</th>
					</tr>
					</thead>
					<tbody>
					<tr class="warning">
						<td><a href ="#assigngravesite" class="btn btn-mini btn-info" onclick="alert('Please Establish case prior to assigning Gravesite')" disabled><i class="icon-tasks"></i></a></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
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
							  <textarea class="span10" rows="3" name="case-remarks"></textarea>
							</p>
						</td>
					</tr>
				</table>

				<hr />
				<label id="docsandimages">Documents and Images</label>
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
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					</tbody>
				</table>

			</div>

			<!-- *********************** Form Actions *************************** -->
      <div class="form-actions">
				<input class="btn btn-primary" id="submit" type="submit" name="submit" value="Save">
				<input class="btn" type="submit" name="submit" value="Cancel">
				<span class="submit-error">*Invalid entry, see items in red*</span>
      </div>

		  </form>
		</div>

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./include/footer-inc.php";
		?>
		
  </body>
</html>