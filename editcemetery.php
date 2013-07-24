<?php session_start(); ?>

<!DOCTYPE html>
<!-- Edit User's default Cemetery based on Station ID -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Edit Cemetery</title>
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
		<?php include "./menu-cemetery-inc.php"; ?>

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>

		<!-- Custom jquery script (via StackOverflow) to pass variables to EditResourceDialog modal -->
		<!-- But, how can I use value in PHP in resource section? -->

		<!-- PHP Variables and Database Select -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());

			// build SELECT query for Cemetery based on user Station ID
			$query_get_cemetery = "SELECT * FROM cemetery WHERE cemetery_station_number ='" . $ustation . "'";

			// build SELECT query for Resource based on user Station ID (later fix to use proper foreign key)
			$query_get_resource = "SELECT * FROM resource WHERE cemetery_id='" . $ustation . "' ORDER BY id";

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// Run SELECT query	to get Cemetery
			$result_cemetery = mysql_query($query_get_cemetery, $connection);
			if (!$result_cemetery)
			{
    		die ('Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("CEMETERY: Select Query Successful... <br />");
			}			
	
			// Get Value from selected row		
			$row_cemetery = mysql_fetch_array($result_cemetery);
			if (!$row_cemetery)
			{
	    	print("No Rows Found, try a lower cemetery id number" . mysql_error());
	    	die("<body /><html />");
			}
			else
			{
//				print("CEMETERY Row Found... ");
			}

			// Run SELECT query	to get Resources
			$result_resource = mysql_query($query_get_resource, $connection);
			if (!$result_resource)
			{
    		die ('Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("RESOURCE: Select Query Successful... <br />");
			}
			
			// Fetch record attributes from cemetery record to populate form
			$cemstationnumber = $row_cemetery['cemetery_station_number'];
			$cemname = $row_cemetery['cemetery_name'];
			$cemstatuscode = $row_cemetery['cemetery_status_code'];

			switch ($cemstatuscode)
			{
			case '01':
			  $cemstatusvalue = "Open";
			  break;
			case '02':
			  $cemstatusvalue = "Closed";
			  break;
			case '03':
			  $cemstatusvalue = "Cremation Only";
			  break;
			default:
			  $cemstatusvalue = "Unknown";
			}

			$operatingcalendarid = $row_cemetery['operating_calendar_id'];

			switch ($operatingcalendarid)
			{
			case 1:
			  $operatingcalendarvalue = "Monday - Friday";
			  break;
			case 2:
			  $cemstatusvalue = "M-F, Veterans and Memorial Day";
			  break;
			case 3:
			  $cemstatusvalue = "M-F, Veterans Day";
			  break;
			case 4:
			  $cemstatusvalue = "M-F, Memorial Day";
			  break;
			default:
			  $cemstatusvalue = "Unknown";
			}

			$dailystarttime = $row_cemetery['daily_start_time'];
			$dailyclosetime = $row_cemetery['daily_close_time'];
			$hoursofoperation = substr($dailystarttime, 0, 5) . " - " . substr($dailyclosetime, 0, 5);

			$cemmsnid = $row_cemetery['cemetery_msn_id'];
			$cemdirectorid = $row_cemetery['cemetery_director_id'];
			$cemdirectorvalue = "Cemetery Director ID: " . $cemdirectorid;

			$cemphone = $row_cemetery['cemetery_phone'];
			$cemfax = $row_cemetery['cemetery_fax'];
			$cememail = $row_cemetery['cemetery_email'];

			$cemmailaddrline1 = $row_cemetery['cemetery_mail_address_line1'];
			$cemmailaddrline2 = $row_cemetery['cemetery_mail_address_line2'];
			$cemmailaddrcity = $row_cemetery['cemetery_mail_address_city'];
			$cemmailaddrstate = $row_cemetery['cemetery_mail_address_state'];
			$cemmailaddrzip = $row_cemetery['cemetery_mail_address_zipcode'];
			$cemmailaddrcountry = $row_cemetery['cemetery_mail_address_country'];
			$cemmailaddroption = $row_cemetery['cemetery_mail_address_option'];

			$cemshipaddrline1 = $row_cemetery['cemetery_ship_address_line1'];
			$cemshipaddrline2 = $row_cemetery['cemetery_ship_address_line2'];
			$cemshipaddrcity = $row_cemetery['cemetery_ship_address_city'];
			$cemshipaddrstate = $row_cemetery['cemetery_ship_address_state'];
			$cemshipaddrzip = $row_cemetery['cemetery_ship_address_zipcode'];
			$cemshipaddrcountry = $row_cemetery['cemetery_ship_address_country'];
			$cemshipaddroption = $row_cemetery['cemetery_ship_address_option'];

			$vendordestid = $row_cemetery['cemetery_vendor_dest_id'];
			$madssindicator = $row_cemetery['cemetery_madss_indicator'];
			$mapindicator = $row_cemetery['cemetery_map_indicator'];
			$kioskextract = $row_cemetery['cemetery_kiosk_extract'];

			$cemremarks = $row_cemetery['cemetery_remarks'];
									
			mysql_close($connection);						
		?>

    <!-- Page Header -->
		<div class="container">
	    <h2>Edit Cemetery</h2>
   		<p>This page is used to edit a Cemetery Record.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** Edit Cemetery Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="cemeterysave.php">

		<!-- *********************** Hidden Fields *************************** -->
		<input type="hidden" name="cem-station-number" value="<?php print($cemstationnumber); ?>">
		<input type="hidden" name="cem-name" value="<?php print($cemstationnumber); ?>">
		<input type="hidden" name="cem-status-code" value="<?php print($cemstatuscode); ?>">
		<input type="hidden" name="cem-msn-id" value="<?php print($cemmsnid); ?>">
		<input type="hidden" name="cem-director-id" value="<?php print($cemdirectorid); ?>">

			<!-- *********************** Cemetery Information *************************** -->
			<div class="well">
				<span class="lead">Cemetery Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Station Number</label>
							<p>
								<input type="text" class="span2" name="cem-station-number-ro" value="<?php print($cemstationnumber); ?>" disabled>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Cemetery Name</label>
							<p>
								&nbsp;<input type="text" class="span5" name="cem-name-ro" value="<?php print($cemname); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Operational Status</label>
							<p>
								&nbsp;<input type="text" class="span2" name="cem-status-value" value="<?php print($cemstatusvalue); ?>" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">MSN</label>
							<p>
								<input type="text" class="span2" name="cem-msn-id-ro" value="<?php print($cemmsnid); ?>" disabled>
							</p>
						</td>
						<td colspan="2">
							&nbsp;<label class="label">Cemetery Director</label>
							<p>
								&nbsp;<input type="text" class="span5" name="cem-director-value" value="<?php print($cemdirectorvalue); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Operating Calendar</label>
							<p>
								&nbsp;<input type="text" class="span2" name="operating-calendar-value" value="<?php print($operatingcalendarvalue); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Hours of Operation</label>
							<p>
								&nbsp;<input type="text" class="span2" name="hours-of-operation" value="<?php print($hoursofoperation); ?>" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Phone</label><span class="help-inline">555-555-5555</span>
							<p>
								<input type="text" class="span2" name="cem-phone" value="<?php print($cemphone); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Fax</label><span class="help-inline">555-555-5555</span>
							<p>
								&nbsp;<input type="text" class="span2" name="cem-fax" value="<?php print($cemfax); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Email Address</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-email" value="<?php print($cememail); ?>">
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Mailing Address *************************** -->
			<div class="well">
				<span class="lead">Mailing Address</span>
				<br /><br />
				<table>
						<td>
							&nbsp;<label class="label" >Address Line 1</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-mail-addr-line1" value="<?php print($cemmailaddrline1); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Address Line 2</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-mail-addr-line2" value="<?php print($cemmailaddrline2); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-mail-addr-city" value="<?php print($cemmailaddrcity); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="cem-mail-addr-state">
								  <option value="00" <?php if ($cemmailaddrstate == '00') print('selected'); ?>>--</option>
								  <option value="AL" <?php if ($cemmailaddrstate == 'AL') print('selected'); ?>>AL</option>
								  <option value="AK" <?php if ($cemmailaddrstate == 'AK') print('selected'); ?>>AK</option>
								  <option value="AZ" <?php if ($cemmailaddrstate == 'AZ') print('selected'); ?>>AZ</option>
								  <option value="AR" <?php if ($cemmailaddrstate == 'AR') print('selected'); ?>>AR</option>
							  	<option value="CA" <?php if ($cemmailaddrstate == 'CA') print('selected'); ?>>CA</option>
					  			<option value="CO" <?php if ($cemmailaddrstate == 'CO') print('selected'); ?>>CO</option>
							  	<option value="CT" <?php if ($cemmailaddrstate == 'CT') print('selected'); ?>>CT</option>
							  	<option value="DE" <?php if ($cemmailaddrstate == 'DE') print('selected'); ?>>DE</option>
								  <option value="DC" <?php if ($cemmailaddrstate == 'DC') print('selected'); ?>>DC</option>
								  <option value="FL" <?php if ($cemmailaddrstate == 'FL') print('selected'); ?>>FL</option>
								  <option value="GA" <?php if ($cemmailaddrstate == 'GA') print('selected'); ?>>GA</option>
								  <option value="GU" <?php if ($cemmailaddrstate == 'GU') print('selected'); ?>>GU</option>
								  <option value="HI" <?php if ($cemmailaddrstate == 'HI') print('selected'); ?>>HI</option>
								  <option value="ID" <?php if ($cemmailaddrstate == 'ID') print('selected'); ?>>ID</option>
								  <option value="IL" <?php if ($cemmailaddrstate == 'IL') print('selected'); ?>>IL</option>
								  <option value="IN" <?php if ($cemmailaddrstate == 'IN') print('selected'); ?>>IN</option>
								  <option value="IA" <?php if ($cemmailaddrstate == 'IA') print('selected'); ?>>IA</option>
								  <option value="KS" <?php if ($cemmailaddrstate == 'KS') print('selected'); ?>>KS</option>
								  <option value="KY" <?php if ($cemmailaddrstate == 'KY') print('selected'); ?>>KY</option>
								  <option value="LA" <?php if ($cemmailaddrstate == 'LA') print('selected'); ?>>LA</option>
								  <option value="MD" <?php if ($cemmailaddrstate == 'MD') print('selected'); ?>>MD</option>
								  <option value="MN" <?php if ($cemmailaddrstate == 'MN') print('selected'); ?>>MN</option>
								  <option value="MO" <?php if ($cemmailaddrstate == 'MO') print('selected'); ?>>MO</option>
								  <option value="VA" <?php if ($cemmailaddrstate == 'VA') print('selected'); ?>>VA</option>

								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="cem-mail-addr-zip" value="<?php print($cemmailaddrzip); ?>">
							</p>
						</td>
					</tr>
						<td>
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-mail-addr-country" value="<?php print($cemmailaddrcountry); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="cem-mail-addr-option" value="us" <?php if ($cemmailaddroption == 'us') print('checked'); ?>>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="cem-mail-addr-option" value="foreign" <?php if ($cemmailaddroption == 'foreign') print('checked'); ?>>Foreign Address
			  			</label>  
			  			</td>
						</tr>						
				</table>
			</div>

			<!-- *********************** Shipping Address *************************** -->
			<div class="well">
				<span class="lead">Shipping Address</span>
				<br /><br />
				<table>
						<td>
							&nbsp;<label class="label" >Address Line 1</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-ship-addr-line1" value="<?php print($cemshipaddrline1); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Address Line 2</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-ship-addr-line2" value="<?php print($cemshipaddrline2); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">City</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-ship-addr-city" value="<?php print($cemshipaddrcity); ?>">
							</p>
						</td>
						<td>
							&nbsp;<label class="label">State</label>						
							<p>
								&nbsp;<select class="span1" name="cem-ship-addr-state">
								  <option value="00" <?php if ($cemshipaddrstate == '00') print('selected'); ?>>--</option>
								  <option value="AL" <?php if ($cemshipaddrstate == 'AL') print('selected'); ?>>AL</option>
								  <option value="AK" <?php if ($cemshipaddrstate == 'AK') print('selected'); ?>>AK</option>
								  <option value="AZ" <?php if ($cemshipaddrstate == 'AZ') print('selected'); ?>>AZ</option>
								  <option value="AR" <?php if ($cemshipaddrstate == 'AR') print('selected'); ?>>AR</option>
							  	<option value="CA" <?php if ($cemshipaddrstate == 'CA') print('selected'); ?>>CA</option>
					  			<option value="CO" <?php if ($cemshipaddrstate == 'CO') print('selected'); ?>>CO</option>
							  	<option value="CT" <?php if ($cemshipaddrstate == 'CT') print('selected'); ?>>CT</option>
							  	<option value="DE" <?php if ($cemshipaddrstate == 'DE') print('selected'); ?>>DE</option>
								  <option value="DC" <?php if ($cemshipaddrstate == 'DC') print('selected'); ?>>DC</option>
								  <option value="FL" <?php if ($cemshipaddrstate == 'FL') print('selected'); ?>>FL</option>
								  <option value="GA" <?php if ($cemshipaddrstate == 'GA') print('selected'); ?>>GA</option>
								  <option value="GU" <?php if ($cemshipaddrstate == 'GU') print('selected'); ?>>GU</option>
								  <option value="HI" <?php if ($cemshipaddrstate == 'HI') print('selected'); ?>>HI</option>
								  <option value="ID" <?php if ($cemshipaddrstate == 'ID') print('selected'); ?>>ID</option>
								  <option value="IL" <?php if ($cemshipaddrstate == 'IL') print('selected'); ?>>IL</option>
								  <option value="IN" <?php if ($cemshipaddrstate == 'IN') print('selected'); ?>>IN</option>
								  <option value="IA" <?php if ($cemshipaddrstate == 'IA') print('selected'); ?>>IA</option>
								  <option value="KS" <?php if ($cemshipaddrstate == 'KS') print('selected'); ?>>KS</option>
								  <option value="KY" <?php if ($cemshipaddrstate == 'KY') print('selected'); ?>>KY</option>
								  <option value="LA" <?php if ($cemshipaddrstate == 'LA') print('selected'); ?>>LA</option>
								  <option value="MD" <?php if ($cemshipaddrstate == 'MD') print('selected'); ?>>MD</option>
								  <option value="MN" <?php if ($cemshipaddrstate == 'MN') print('selected'); ?>>MN</option>
								  <option value="MO" <?php if ($cemshipaddrstate == 'MO') print('selected'); ?>>MO</option>
								  <option value="VA" <?php if ($cemshipaddrstate == 'VA') print('selected'); ?>>VA</option>

								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Zipcode</label>
							<p>
								&nbsp;<input type="text" class="span2" name="cem-ship-addr-zip" value="<?php print($cemshipaddrzip); ?>">
							</p>
						</td>
					</tr>
						<td>
							&nbsp;<label class="label">Country</label>
							<p>
								&nbsp;<input type="text" class="span3" name="cem-ship-addr-country" value="<?php print($cemshipaddrcountry); ?>">
							</p>
						</td>
						<td colspan="2">
						  &nbsp;&nbsp;<label class="radio">  
			  			  <input type="radio" name="cem-ship-addr-option" value="us" <?php if ($cemshipaddroption == 'us') print('checked'); ?>>U.S. Address
		  				</label>
		  				&nbsp;&nbsp;<label class="radio"> 
		  		  		<input type="radio" name="cem-ship-addr-option" value="foreign" <?php if ($cemshipaddroption == 'foreign') print('checked'); ?>>Foreign Address
			  			</label>  
			  			</td>
						</tr>						
				</table>
			</div>

			<!-- *********************** Cemetery Indicators *************************** -->
			<div class="well">
				<span class="lead">Settings and Indicators</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Vendor Destination ID</label>
							<p>
								<input type="text" class="span3" name="vendor-dest-id" value="<?php print($vendordestid); ?>">
							</p>
						</td>
						<td>
							&nbsp;&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
			  			  <input type="checkbox" name="madss-indicator" <?php if($madssindicator) print('checked'); ?>>MADSS Indicator
							</label>
							&nbsp;&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="map-indicator" <?php if($mapindicator) print('checked'); ?>>Map Indicator
							</label>
							&nbsp;&nbsp;&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="kiosk-extract" <?php if($kioskextract) print('checked'); ?>>Kiosk Extract
							</label>
		  			</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Cemetery Resources *************************** -->
			<div class="well">
				<span class="lead">Cemetery Resources</span>
				<br /><br />
				<table class="table">
					<thead>
					<tr>
						<th>Edit</th>
						<th>Resource Name</th>
						<th>Resource Type</th>
						<th>Resource Status</th>
					</tr>
					</thead>
					<tbody>

			<!-- Loop through result set to build table -->
			<?php
				$resource_rows = 0;
				
				while ($row_resource = mysql_fetch_array($result_resource))
				{
					$resourceid = $row_resource['id'];
					$resourcename = $row_resource['resource_name'];
					$resourcetypecode = $row_resource['resource_type_code'];
					$resourcestatuscode = $row_resource['resource_status_code'];
					
					$resource_rows += 1;

					switch ($resourcetypecode)
					{
					case '01':
					  $resourcetypevalue = 'Committal Shelter';
					  break;
					case '02':
					  $resourcetypevalue = 'Gathering Area';
					  break;
					case '03':
					  $resourcetypevalue = 'Lodge';
					  break;
					case '04':
					  $resourcetypevalue = '04 - Other';
					  break;
					case '05':
					  $resourcetypevalue = '05 - Other';
					  break;
					default:
					  $transvalue = 'Undefined Resource Type';
					}

					switch ($resourcestatuscode)
					{
					case '01':
					  $resourcestatusvalue = 'Active';
					  break;
					case '02':
					  $resourcestatusvalue = 'Inactive';
					  break;
					case '03':
					  $resourcestatusvalue = '03 - Other';
					  break;
					default:
					  $resourcestatusvalue = 'Undefined Resource Code';
					}

					print("<tr class='warning'>");
					
					// First column is link to edit associated resource
					print("<td><a class='btn btn-mini btn-info' title='Edit this Veteran' href='./editresource.php?resourceid=$resourceid'><i class='icon-home'></i></a></td>");

					// Print remaining columns of resource table
					print("<td>" . $resourcename . "</td>");
					print("<td>" . $resourcetypevalue . "</td>");
					print("<td>" . $resourcestatusvalue . "</td>");
					print("</tr>");
				}

				if($resource_rows == 0)
				{
					print("<tr class='warning'>");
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

			<!-- *********************** Additional Information *************************** -->
			<div class="well">
				<span class="lead">Additional Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Remarks</label>
							<p>
							  <textarea class="span10" rows="3" name="cem-remarks"><?php print($cemremarks); ?></textarea>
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