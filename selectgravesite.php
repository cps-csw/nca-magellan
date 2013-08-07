<?php session_start(); ?>

<!DOCTYPE html>
<!-- Assign a Gravesite to a Case/Decedent -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Assign Gravesite</title>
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
			$footername = "Chuck Sylvester";
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());
			$cid = $_GET['caseid'];

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// build SELECT query for Interment Case (later, just get handful of needed fields)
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
			$cstatus = $row['case_status_code'];

			$decfname = $row['decedent_firstname'];
			$decmname = $row['decedent_middlename'];
			$declname = $row['decedent_lastname'];
			$decsuffix = $row['decedent_suffix'];
			$decssn = $row['decedent_ssn'];
			$decddate = $row['decedent_death_date'];
			$decreltovetcd = $row['decedent_rel_to_vet_code'];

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

			$decactiveduty = $row['decedent_active_duty'];
			$cemeteryofchoice = $row['cemetery_of_choice'];
			$burialtype = $row['burial_type'];
			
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
			
			$remainstype = $row['remains_type'];

			switch($remainstype)
			{
			case "01":
			  $remainstypevalue="Casket";
			  break;
			case "02":
			  $remainstypevalue="Cremains";
			  break;
			case "03":
			  $remainstypevalue="Memorial Service Only";
			  break;
			default:
			  $remainstypevalue="Unknown";
			}

			$casketurnsize = $row['casket_urn_size'];
			$casketurnsizeother = $row['casket_urn_size_other'];
			$linertype = $row['liner_type'];

			switch($linertype)
			{
			case "01":
			  $linertypevalue="Government Liner";
			  break;
			case "02":
			  $linertypevalue="Private Vault";
			  break;
			case "03":
			  $linertypevalue="Other";
			  break;
			default:
			  $linertypevalue="Unknown";
			}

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

			// build SELECT query for Cemetery of Choice name
			$query_get_station = "SELECT cemetery_name FROM cemetery where cemetery_station_number='" . $cemeteryofchoice . "'";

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

				$cemeteryname = $cemeteryofchoice . "&nbsp;&nbsp;" . $row_station['cemetery_name'];
	
			// ********** Get GRAVESITE records for selected Cemtery **********
			// build SELECT query for gravesite

			$query_get_gravesite = "SELECT * FROM gravesite where cem_station_number='" . $cemeteryofchoice . "' ORDER BY cem_grounds_name, cem_section_name, cem_row_name, gravesite_name";

			// Run SELECT query	against cemetery table
			$result_gravesite = mysql_query($query_get_gravesite, $connection);
			if (!$result_gravesite)
			{
	    	die ('GRAVESITE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("GRAVESITE: Select Query Successful <br /><br />");
			}	

			// *************************** Get Decedent_Gravesite record *****************************
			// build SELECT query for decedent_gravesite
			$query_get_decedentgravesite = "SELECT * FROM decedent_gravesite WHERE case_id='" . $cid . "'";

			// Run SELECT query	
			$result_decedentgravesite = mysql_query($query_get_decedentgravesite, $connection);
			if (!$result_decedentgravesite)
			{
    		die ('DECEDENT_GRAVESITE: Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("DECEDENT_GRAVESITE: Select Query Successful... ");
			}			

			// Get Value from selected row		
			$row_decedentgravesite = mysql_fetch_array($result_decedentgravesite);
			if (!$row_decedentgravesite)
			{
//	    	print("DECEDENT_GRAVESITE: No Rows Found, gravesite not assigned" . mysql_error());
			}
			else
			{
//				print("DECEDENT_GRAVESITE: Row Found... ");
			}

			$decgravesiteid = $row_decedentgravesite['gravesite_id'];
			$containertype = $row_decedentgravesite['container_type'];
			$gravedepth = $row_decedentgravesite['grave_depth'];
			$burialposition = $row_decedentgravesite['burial_position'];
			$oversizetext = $row_decedentgravesite['oversize_text'];
			$contractactivity = $row_decedentgravesite['contract_activity'];
			
//			print("dec gravesite id: " . $decgravesiteid . "<br />");
		?>

		<div class="container">
	    <h2>Assign Gravesite</h2>
   		<p>This page is used to assign a gravesite to a decedent.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** Assign Gravesite Form ****************************** -->
		<div class="container">
			<form class="form-inline" method="post" action="assigngravesite.php">

		<!-- *********************** Hidden Fields *************************** -->
		<input type="hidden" name="case-id" value="<?php print($cid); ?>">
		<input type="hidden" name="gravesite-id" value="<?php print($decgravesiteid); ?>">
		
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

			<!-- *********************** Burial Information *************************** -->
			<div class="well">
				<span class="lead">Burial Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Container</label>
							<p>
								<select class="span4" name="gravesite-container">
								  <option value="00" <?php if ($containertype == '00') print('selected'); ?>>--</option>
								  <option value="81" <?php if ($containertype == '81') print('selected'); ?>>000 &nbsp;&nbsp; None, Memorial</option>
								  <option value="82" <?php if ($containertype == '82') print('selected'); ?>>SCC &nbsp; None, Scattered Cremains</option>
								  <option value="01" <?php if ($containertype == '01') print('selected'); ?>>GL1 &nbsp; Government Polypropylene Liner</option>
								  <option value="02" <?php if ($containertype == '02') print('selected'); ?>>GL2 &nbsp; Government Concrete Liner</option>
								  <option value="03" <?php if ($containertype == '03') print('selected'); ?>>GL3 &nbsp; Government Fiberglass Liner</option>
								  <option value="04" <?php if ($containertype == '04') print('selected'); ?>>GL4 &nbsp; Government Steel Liner</option>
								  <option value="05" <?php if ($containertype == '05') print('selected'); ?>>GL5 &nbsp; Government Concrete - Small</option>
								  <option value="06" <?php if ($containertype == '06') print('selected'); ?>>GL6 &nbsp; Government Concrete - Medium</option>
								  <option value="07" <?php if ($containertype == '07') print('selected'); ?>>GL7 &nbsp; Government Concrete - Oversize</option>
								  <option value="08" <?php if ($containertype == '08') print('selected'); ?>>GL8 &nbsp; Government Concrete - X-Large</option>
								  <option value="09" <?php if ($containertype == '09') print('selected'); ?>>GL9 &nbsp; Government Concrete - Double</option>
								  <option value="29" <?php if ($containertype == '29') print('selected'); ?>>GP9 &nbsp; Government Preplaced Crypt</option>
								  <option value="31" <?php if ($containertype == '31') print('selected'); ?>>PV1 &nbsp; Private Polypropylene Vault</option>
								  <option value="32" <?php if ($containertype == '32') print('selected'); ?>>PV2 &nbsp; Private Concrete Vault</option>
								  <option value="33" <?php if ($containertype == '33') print('selected'); ?>>PV3 &nbsp; Private Fiberglass Vault</option>
								  <option value="34" <?php if ($containertype == '34') print('selected'); ?>>PV4 &nbsp; Private Steel Vault</option>
								  <option value="35" <?php if ($containertype == '35') print('selected'); ?>>PV5 &nbsp; Private Wood Vault</option>
								  <option value="36" <?php if ($containertype == '36') print('selected'); ?>>PV6 &nbsp; Private Cremation Vault</option>
								  <option value="37" <?php if ($containertype == '37') print('selected'); ?>>PV7 &nbsp; Urn, No Liner</option>
								  <option value="99" <?php if ($containertype == '99') print('selected'); ?>>999 &nbsp; Casket without Liner</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Grave Depth</label>
							<p>
								&nbsp;<select class="span3" name="grave-depth">
								  <option value="00" <?php if ($gravedepth == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($gravedepth == '01') print('selected'); ?>>0 &nbsp; Memorial/Columbarium</option>
								  <option value="02" <?php if ($gravedepth == '02') print('selected'); ?>>3 &nbsp; Cremains</option>
								  <option value="03" <?php if ($gravedepth == '03') print('selected'); ?>>4 &nbsp; Single Casket</option>
								  <option value="04" <?php if ($gravedepth == '04') print('selected'); ?>>5 &nbsp; Single Casket</option>
								  <option value="05" <?php if ($gravedepth == '05') print('selected'); ?>>6 &nbsp; Single Casket</option>
								  <option value="06" <?php if ($gravedepth == '07') print('selected'); ?>>7 &nbsp; More Than One Casket</option>								  
								  <option value="07" <?php if ($gravedepth == '09') print('selected'); ?>>9 &nbsp; More Than Two Caskets</option>								  
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Burial Position</label>
							<p>
								&nbsp;<select class="span3" name="burial-position">
								  <option value="00" <?php if ($burialposition == '00') print('selected'); ?>>--</option>
								  <option value="01" <?php if ($burialposition == '01') print('selected'); ?>>BH &nbsp; Bottom Half</option>
								  <option value="02" <?php if ($burialposition == '02') print('selected'); ?>>CL &nbsp; Center Line</option>
								  <option value="03" <?php if ($burialposition == '03') print('selected'); ?>>LH &nbsp; Left Half</option>
								  <option value="04" <?php if ($burialposition == '04') print('selected'); ?>>LL &nbsp; Left Line</option>
								  <option value="05" <?php if ($burialposition == '05') print('selected'); ?>>NA &nbsp; Not Applicable</option>
								  <option value="06" <?php if ($burialposition == '06') print('selected'); ?>>RH &nbsp; Right Half</option>
								  <option value="07" <?php if ($burialposition == '07') print('selected'); ?>>TH &nbsp; Top Half</option>
								  <option value="08" <?php if ($burialposition == '08') print('selected'); ?>>UH &nbsp; Under Headstone</option>
								</select>
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<label class="label">Oversize Text</label>
							<p>
								<input type="text" class="span7" name="oversize-text" value="<?php print($oversizetext); ?>">
							</p>
						</td>
						<td>
							&nbsp;&nbsp;
							<label class="checkbox">
		  			  	<input type="checkbox" name="contract-activity" <?php if($contractactivity) print('checked'); ?>>Contract Activity
		  			  </label>
		  			</td>
					</tr>
				</table>
			</div>

			<!-- *********************** Gravesite Assignment *************************** -->
			<div class="well">
				<span class="lead">Gravesite Assignment</span>
				<br />
				<h4><?php print($cemeteryname); ?></h4>
				<br />
				
				<div class="well" style="background:white">
				<table id="sitetable" class="table">
					<thead>
						<tr>
							<th>Select</th>
							<th>Grounds</th>
							<th>Section</th>
							<th>Row</th>
							<th>Site</th>
							<th>Type</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>

				<?php
					// Loop through result set to build gravesite table
					while($row_gravesite = mysql_fetch_array($result_gravesite))
					{
						if (!$row_gravesite)
						{
			  	  	print("GRAVESITE: No Rows Found" . mysql_error());
	  		  		print("<br /><br />");
						}
						else
						{
							$gravesiteid = $row_gravesite['id'];
							$gravesitename = $row_gravesite['gravesite_name'];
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

							if($gravesiteid == $decgravesiteid)
							{
								print("<tr class='warning'>");
							}
							else
							{
								print("<tr>");
							}

							print("<td><input type='radio' name='optionGravesite' value='$gravesiteid' ");
							if ($gravesiteid == $decgravesiteid) print("checked>");
							print("</td>");

							print("<td>$cemgroundsname</td>");
							print("<td>$cemsectionname</td>");
							print("<td>$cemrowname</td>");
							print("<td>$gravesitename</td>");
							print("<td>$gravesitetype</td>");
							print("<td>$sitestatusvalue</td>");
							print("</tr>");
						}			
					}
					mysql_close($connection);
?>
					</tbody>
				</table>

		<script>
		//	<![CDATA[
		var sitetable_props =
			{
				col_0: "none",
				btn: true,
				btn_text:"go",
				enter_key: false,
				col_width: ["8%", "15%", "12%", "12%", "12%"],
				paging: false,
				paging_length: 10,
				rows_counter: true,
				rows_counter_text: "Total rows: ",
				btn_reset: true,
				bnt_reset_text: "Clear all "
			};
		setFilterGrid( "sitetable", sitetable_props );
		//	]]>
		</script>
		
		</div>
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
		  include "./include/footer-inc.php";
		?>
		
  </body>
</html>