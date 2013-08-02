<?php session_start(); ?>

<!DOCTYPE html>
<!-- Dynamically create calendar month and populate with events -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Calendar</title>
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

		<script>
			function selectCemetery(val)
			{
				window.location = "./calendar.php?cem=" + val;
//				window.location = "./calendar.php?cem=" + val + "&caseid=" + *figure out how to parse URL to get caseid*;
			}
		</script>
  	
  </head>
  <body>
		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>

 		<!-- Include Menu Template Code from Include File -->
		<?php include "./menu-schedule-inc.php"; ?>  

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-transition.js"></script>

		<?php
		// Variables
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
//			$footername = "Chuck Sylvester";  (deprecated, remove after testing)
			$cid = $_GET['caseid'];
			$stid = $_SESSION['station_id'];
			$calyear = $_GET['y'];
			$calmonth = $_GET['m'];
			$createdate = date("Y-m-d");
			$createtime = date("H:i:s", time());
			$cemetery = $_GET['cem'];

			if(!$calyear) $calyear = date("Y");
			if(!$calmonth) $calmonth = date("m");
			
			if(!$cid) $cid = 0;
			if(!$cemetery) $cemetery = $stid;
			
			if($calmonth == 1)
			{
				$prioryear = $calyear - 1;
				$priormonth = 12;
			}
			else
			{
				$prioryear = $calyear;
				$priormonth = $calmonth - 1;
			}
			
			if($calmonth == 12)
			{
				$nextyear = $calyear + 1;
				$nextmonth = 1;
			}
			else
			{
				$nextyear = $calyear;
				$nextmonth = $calmonth + 1;
			}

			// build SELECT query for calendar "helper" table
			$query_get_calendar = "SELECT * FROM calendar WHERE calendar_year='" . $calyear . "'";

			// build SELECT query for resource table
			$query_get_resource = "SELECT * FROM resource WHERE cemetery_id='" . $cemetery . "' ORDER BY id";

			// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// Run SELECT query	to get calendar helper information for selected year
			$result = mysql_query($query_get_calendar, $connection);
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
	   		print("CALENDAR: No Rows Found" . mysql_error());
		   	print("<br /><br />");
			}
			else
			{
//				print("Row Found... ");
			}
			
			$leapflag=$row['leap_flag'];
			$startday=$row['start_day'];

			// Run SELECT query	to get resources for selected cemetery
			$result_resource = mysql_query($query_get_resource, $connection);
			if (!$result_resource)
			{
		   	die ('GET_EVENT Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("RESOURCE Select Query Successful... ");
			}			

			// build SELECT query to get all events for for year+month
			$query_get_event = "SELECT * FROM event WHERE station_id='" . $cemetery . "' AND event_year='" . $calyear . "' AND event_month='" . $calmonth . "' ORDER BY event_day";

			// Run SELECT query	
			$result2 = mysql_query($query_get_event, $connection);
			if (!$result2)
			{
		   	die ('GET_EVENT Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("GET_EVENT Select Query Successful... ");
			}			
	
			mysql_close($connection);
				
			// Process Calendar Helper Information to display calendar (does not yet factor in Leap Year)
			
			switch ($calmonth)
			{
			case 1:
			  $displaydate = "January " . $calyear;
			  $monthdays = 31;
			  $startday = $startday;
			  break;
			case 2:
			  $displaydate = "February " . $calyear;
				$monthdays = 28;
			  if($startday <= 3)
			  {
			  	$startday = $startday + 3;
			  }
			  else
			  {
			  	$startday = $startday - 4;
			  }
			  break;
			case 3:
			  $displaydate = "March " . $calyear;
				$monthdays = 31;
				if($startday <= 3)
			  {
			  	$startday = $startday + 3;
			  }
			  else
			  {
			  	$startday = $startday - 4;
			  }
			  break;
			case 4:
			  $displaydate = "April " . $calyear;
				$monthdays = 30;
				if($startday >= 1)
			  {
			  	$startday = $startday - 1;
			  }
			  else
			  {
			  	$startday = 6 - $startday;
			  }
			  break;
			case 5:
			  $displaydate = "May " . $calyear;
				$monthdays = 31;
				if($startday <= 5)
			  {
			  	$startday = $startday + 1;
			  }
			  else
			  {
			  	$startday = $startday - 6;
			  }
			  break;
			case 6:
			  $displaydate = "June " . $calyear;
				$monthdays = 30;
				if($startday <= 2)
			  {
			  	$startday = $startday + 4;
			  }
			  else
			  {
			  	$startday = $startday - 3;
			  }
			  break;
			case 7:
			  $displaydate = "July " . $calyear;
				$monthdays = 31;
				if($startday >= 1)
			  {
			  	$startday = $startday - 1;
			  }
			  else
			  {
			  	$startday = 6 - $startday;
			  }
			  break;
			case 8:
			  $displaydate = "August " . $calyear;
				$monthdays = 31;
				if($startday <= 4)
			  {
			  	$startday = $startday + 2;
			  }
			  else
			  {
			  	$startday = $startday - 5;
			  }
			  break;
			case 9:
			  $displaydate = "September " . $calyear;
				$monthdays = 30;
				if($startday >= 1)
			  {
			  	$startday = $startday - 2;
			  }
			  else
			  {
			  	$startday = 6 - $startday;
			  }
			  break;
			case 10:
			  $displaydate = "October " . $calyear;
			  $startday = $startday;
				$monthdays = 31;
			  break;
			case 11:
			  $displaydate = "November " . $calyear;
				$monthdays = 30;
				if($startday <= 3)
			  {
			  	$startday = $startday + 3;
			  }
			  else
			  {
			  	$startday = $startday - 4;
			  }
			  break;
			case 12:
			  $displaydate = "December " . $calyear;
				$monthdays = 31;
				if($startday >= 1)
			  {
			  	$startday = $startday - 2;
			  }
			  else
			  {
			  	$startday = 6 - $startday;
			  }
			  break;
			default:
			  $displaydate = "Invalid Month Year";
			}
	?>

<!-- ********************** Header ******************** -->
		<div class="container">
			<div class="row">
				<div class="span12">
			    <h2>Cemetery Calendar</h2>
   				<p>Cemetery Calendar of Events by Resource</p><br />
   			</div>
   		</div>
		</div> <!-- container -->

<!-- ********************** Calendar ******************** -->
		<div class="container">
			<form class="form-inline">
				<div class="well">
		      <div class="row">
	  		    <div class="span11">

							<table>
								<tr>
									<td>

							<!-- ******************** Display Cemetery for default Station ******************** -->
							<select class="span4" name="station" onchange="selectCemetery(this.value)">
							  <option value="000" <?php if ($cemetery == '000') print('selected'); ?>>---</option>
							  <option value="826" <?php if ($cemetery == '826') print('selected'); ?>>826 &nbsp;Alexandria National Cemetery, VA</option>
							  <option value="832" <?php if ($cemetery == '832') print('selected'); ?>>832 &nbsp;Biloxi National Cemetery, MS</option>
							  <option value="805" <?php if ($cemetery == '805') print('selected'); ?>>805 &nbsp;Calverton National Cemetery, NY</option>
							  <option value="839" <?php if ($cemetery == '839') print('selected'); ?>>839 &nbsp;Culpeper National Cemetery, VA</option>
							  <option value="911" <?php if ($cemetery == '911') print('selected'); ?>>911 &nbsp;Florida National Cemetery, FL</option>
							  <option value="888" <?php if ($cemetery == '888') print('selected'); ?>>888 &nbsp;Ft. Logan National Cemetery, CO</option>
							  <option value="890" <?php if ($cemetery == '890') print('selected'); ?>>890 &nbsp;Ft. McPherson National Cemetery, NE</option>
							  <option value="894" <?php if ($cemetery == '894') print('selected'); ?>>894 &nbsp;Ft. Snelling National Cemetery, MN</option>
							  <option value="923" <?php if ($cemetery == '923') print('selected'); ?>>923 &nbsp;Great Lakes National Cemetery, MI</option>
							  <option value="928" <?php if ($cemetery == '928') print('selected'); ?>>928 &nbsp;Jacksonville National Cemetery, MI</option>
							  <option value="852" <?php if ($cemetery == '852') print('selected'); ?>>852 &nbsp;Jefferson Barracks National Cemetery, MO</option>
							  <option value="858" <?php if ($cemetery == '858') print('selected'); ?>>858 &nbsp;Little Rock National Cemetery, AR</option>
							  <option value="859" <?php if ($cemetery == '859') print('selected'); ?>>859 &nbsp;Marietta National Cemetery, GA</option>
							  <option value="101" <?php if ($cemetery == '101') print('selected'); ?>>101 &nbsp;National Cemetery Scheduling Office</option>
							  <option value="872" <?php if ($cemetery == '872') print('selected'); ?>>872 &nbsp;Quantico National Cemetery, VA</option>
							  <option value="901" <?php if ($cemetery == '901') print('selected'); ?>>901 &nbsp;Riverside National Cemetery, CA</option>
							  <option value="824" <?php if ($cemetery == '824') print('selected'); ?>>824 &nbsp;Woodlawn National Cemetery, NY</option>
							</select>

							</td>
							<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
							<td>
									
							<!-- ******************** Display Resources, with checkbox checked  ******************** -->	  		    

							<?php
								$count="1";
								
								while($row_resource = mysql_fetch_array($result_resource))
								{
									switch ($count)
									{
									case 1:
									  $badgetype = "badge-success";
									  break;
									case 2:
									  $badgetype = "badge-warning";
									  break;
									case 3:
									  $badgetype = "badge-important";
									  break;
									case 4:
									  $badgetype = "badge-info";
									  break;
									case 5:
									  $badgetype = "";
									  break;
									case 6:
									  $badgetype = "badge-inverse";
									  break;
									case 7:
									  $badgetype = "badge-success";
									  break;
									case 8:
									  $badgetype = "badge-warning";
									  break;
									case 9:
									  $badgetype = "badge-important";
									  break;
									case 10:
									  $badgetype = "badge-info";
									  break;
									case 11:
									  $badgetype = "";
									  break;
									case 12:
									  $badgetype = "badge-inverse";
									  break;
									default:
									  $badgetype = "";
									}
								
									print("<label class='checkbox'>");
			  			  	print("<input type='checkbox' name='resource' value='A' checked><span class='badge " . $badgetype . "'>" . $row_resource['resource_name']. "</span>");
		  			  		print("</label>");
									print("&nbsp;&nbsp;&nbsp;&nbsp;");
		  			  		
		  			  		++$count;
								}
							?>
								</tr>
							</table>

	  		    		<hr />

								<!-- ******************** Display Prior/Next Month Selectors ******************** -->
      	        <ul class="pager">
        	      	<li class="previous">
          	    		<a href="./calendar.php?y=<?php print($prioryear); ?>&m=<?php print($priormonth); ?>&cem=<?php print($cemetery); ?>&caseid=<?php print($cid); ?>" title="view previous month">&larr; Prior Month</a>
            	  	</li>

              	  <li>
          	    		<a href="./calendar.php?cem=<?php print($cemetery); ?>&caseid=<?php print($cid); ?>" title="view current month"><?php print($displaydate); ?></a>
	                </li>

  	              <li class="next">
    	            	<a href="./calendar.php?y=<?php print($nextyear); ?>&m=<?php print($nextmonth); ?>&cem=<?php print($cemetery); ?>&caseid=<?php print($cid); ?>" title="view next month">Next Month &rarr;</a>
      	          </li>
        	      </ul>

								<!-- ********** Table ********** -->
            	  <table class="table table-bordered">
									<thead>
  	              	<tr style="background:lightgray">
    	              	<th>Sunday</th>
	    	              <th>Monday</th>
  	    	            <th>Tuesday</th>
    	    	          <th>Wednesday</th>
      	    	        <th>Thursday</th>
        	    	      <th>Friday</th>
          	    	    <th>Saturday</th>
	                  </tr>
  	              </thead>
    	            <tbody>

									<!-- ********** Dynamically build each row/week ********** -->
									<?php
										$daycount = 1;
										
										while($daycount <= $monthdays)
										{
	      	          	print("<tr class='warning'>");
											for ($i=0; $i<=6; $i++)
										  {
										  	print("<td>");
												if($startday > $i and ($startday + $daycount <= 7) or $daycount > $monthdays)
												{
													print("");
												}
												else
												{
													print("<strong>" . $daycount . "</strong><br />");
													while($row2 = mysql_fetch_array($result2))
													{
														if($row2['event_day'] == $daycount)
														{
															switch ($row2['event_type_code'])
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
															print("<div style='color: darkblue;'>");
															print(substr($row2['event_time'], 0,5) . " ");
															print($eventvalue . "<br />");
															print("</div>");
														}
													}
													++$daycount;
													if ( mysql_num_rows ($result2) > 0 ) mysql_data_seek($result2, 0);
												}
                				print("</td>");
											}
										print("</tr>");
									} 

									?>

									</tbody>
								</table>								
  	            <!-- ********** End of Table ********** -->

	  	      </div> <!-- span11 -->
      		</div> <!-- row -->
				</div> <!-- well -->
			</form>

			<!-- *********************** Cemetery Rules and Regulations *************************** -->
			<div class="well">
				<span class="lead">Cemetery Rules and Regulations</span>
				<br /><br />

				<ul class="nav nav-tabs" id="myTab">
				  <li><a href="#notice">Cemetery Notice</a></li>
				  <li><a href="#interments">Cemetery Interments</a></li>
				  <li><a href="#shelters">Committal Shelters</a></li>
				  <li><a href="#directions">Directions and Entry</a></li>
				</ul>
 
				<div class="tab-content">
				  <div class="tab-pane" id="notice">
						<strong>Cemetery is Closed, 6/17/13 due to inclemental weather.</strong><br />
						We plan to return to work, for business as usual 5/20/13. We apologize for any inconvenience.
				  </div>
				  <div class="tab-pane" id="interments">
						Operating Schedule
		        <ul>
		        	<li>Interment Activity may be scheduled between 9am and 4pm, Monday - Friday</li>
		        	<li>For weekend committals contact the cemetery directly xxx-xxx-xxxx, ext. xxx</li>
		        	<li>For Federal Holiday Interments, see Federal Holiday Burial Schedule</li>
		        </ul>
		        Interment Activity
		        <ul>
		        	<li>Multiple Casket Interments - schedule every 45 minutes, not to exceed 1 per hour per commital shelter</li>
		        	<li>Cremains- Schedule every 30 minutes, not to exceed 2 per hour per committal shelter</li>
		        	<li>Scatter Garden - Schedule every 30 minutes, not to exceed 2 per hour</li>
		        	<li>Direct/Indigent - schedule ever 15 minutes between 11am to 3pm</li>
		        </ul>
				  </div>
				  <div class="tab-pane" id="shelters">
		      	There are four committal shelters
		        <ul>
		        	<li>Shelter 1 is reserved for Notable and KIA interments</li>
		        	<li>Shelters 2 through 4 are used for all other interment activities</li>
		        </ul>
				  </div>
				  <div class="tab-pane" id="directions">
						<strong>Directions from nearest airport</strong><br />
						The cemetery is located on south spur 56A, four miles south of Maxwell, or two miles south of exit 190 on I-80.<br />The nearest commercial airport is Lee Bird Field, 11 miles west of Maxwell on Highway 30.<br />Access to 56A is gained from Highway 30 through Maxwell or from I-80, exit 190.<br />	Please enter through the main gate.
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

				<!-- *********************** Schedule Event Modal Dialog *************************** -->
				<?php
				
					if($cid and $cemetery != '000')
					{
						// Button to trigger modal
	    		  print("<div class='form-actions'>");
						print("<a href='#myModal' role='button' class='btn btn-primary' data-toggle='modal'>Schedule Event</a>");
		    	  print("</div>");

						print("<form class='form-horizontal' method='post' action='calendarsave.php'>");
 
						// Modal
						print("<div id='myModal' class='modal hide fade' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>");
					  print("<div class='modal-header'>");
				    print("<button type='button' class='close' data-dismiss='modal' aria-hidden='true'>×</button>");
				    print("<h3 id='myModalLabel'>Schedule Event</h3>");
					  print("</div>");
					  print("<div class='modal-body'>");

						print("<p class='text-info'> Date: " . $calyear . "-" . $calmonth . ", Case: " . $cid . ", Cemetery: " . $cemetery . "</p><br />");

						// Hidden Form Fields I may need to pass to calendarsave
						print("<input type='hidden' name='userid' value='" . $uname . "'>");
						print("<input type='hidden' name='caseid' value='" . $cid . "'>");
						print("<input type='hidden' name='calendar-year' value='" . $calyear . "'>");
						print("<input type='hidden' name='calendar-month' value='" . $calmonth . "'>");
						print("<input type='hidden' name='cemetery' value='" . $cemetery . "'>");
						print("<input type='hidden' name='monthdays' value='" . $monthdays . "'>");

						// Prompt for Input Values
  					print("<div class='control-group'>");
    				print("<label class='control-label' for='inputDay'>Day</label>");
    				print("<div class='controls'>");
						print("<select name='day' id='inputDay'>");
						print("<option value='0' selected>--</option>");
						print("<option value='1'>1</option>");
						print("<option value='2'>2</option>");
						print("<option value='3'>3</option>");
						print("<option value='4'>4</option>");
						print("<option value='5'>5</option>");
						print("<option value='6'>6</option>");
						print("<option value='7'>7</option>");
						print("<option value='8'>8</option>");
						print("<option value='9'>9</option>");
						print("<option value='10'>10</option>");
						print("<option value='11'>11</option>");
						print("<option value='12'>12</option>");
						print("<option value='13'>13</option>");
						print("<option value='14'>14</option>");
						print("<option value='15'>15</option>");
						print("<option value='16'>16</option>");
						print("<option value='17'>17</option>");
						print("<option value='18'>18</option>");
						print("<option value='19'>19</option>");
						print("<option value='20'>20</option>");
						print("<option value='21'>21</option>");
						print("<option value='22'>22</option>");
						print("<option value='23'>23</option>");
						print("<option value='24'>24</option>");
						print("<option value='25'>25</option>");
						print("<option value='26'>26</option>");
						print("<option value='27'>27</option>");
						print("<option value='28'>28</option>");
						print("<option value='29'>29</option>");
						print("<option value='30'>30</option>");
						print("<option value='31'>31</option>");
						print("</select>");
				    print("</div>");
  					print("</div>");

  					print("<div class='control-group'>");
    				print("<label class='control-label' for='inputStart'>Start Time</label>");
    				print("<div class='controls'>");
						print("<select name='start' id='inputStart'>");
						print("<option value='00:00:00' selected>--</option>");
						print("<option value='FirstAvailable'>First Available</option>");
						print("<option value='Morning'>Morning</option>");
						print("<option value='Afternoon'>Afternoon</option>");
						print("<option value='08:00:00'>8:00 AM</option>");
						print("<option value='08:30:00'>8:30 AM</option>");
						print("<option value='09:00:00'>9:00 AM</option>");
						print("<option value='09:30:00'>9:30 AM</option>");
						print("<option value='10:00:00'>10:00 AM</option>");
						print("<option value='10:30:00'>10:30 AM</option>");
						print("<option value='11:00:00'>11:00 AM</option>");
						print("<option value='11:30:00'>11:30 AM</option>");
						print("<option value='12:00:00'>12:00 PM</option>");
						print("<option value='12:30:00'>12:30 PM</option>");
						print("<option value='13:00:00'>1:00 PM</option>");
						print("<option value='13:30:00'>1:30 PM</option>");
						print("<option value='14:00:00'>2:00 PM</option>");
						print("<option value='14:30:00'>2:30 PM</option>");
						print("<option value='15:00:00'>3:00 PM</option>");
						print("<option value='15:30:00'>3:30 PM</option>");
						print("<option value='16:00:00'>4:00 PM</option>");
						print("<option value='16:30:00'>4:30 PM</option>");
						print("</select>");
				    print("</div>");
  					print("</div>");

  					print("<div class='control-group'>");
    				print("<label class='control-label' for='inputDuration'>Duration</label>");
    				print("<div class='controls'>");
						print("<select name='duration' id='inputDuration'>");
						print("<option value='00' selected>--</option>");
						print("<option value='15'>15 Minutes</option>");
						print("<option value='30'>30 Minutes</option>");
						print("<option value='45'>45 Minutes</option>");
						print("<option value='60'>1.0 Hours</option>");
						print("<option value='90'>1.5 Hours</option>");
						print("<option value='120'>2.0 Hours</option>");
						print("</select>");
				    print("</div>");
  					print("</div>");

  					print("<div class='control-group'>");
    				print("<label class='control-label' for='inputType'>Event Type</label>");
    				print("<div class='controls'>");
						print("<select name='type' id='inputType'>");
						print("<option value='00' selected>--</option>");
						print("<option value='01'>First Interment</option>");
						print("<option value='02'>Subsequent Interment</option>");
						print("<option value='03'>Memorial Service</option>");
						print("<option value='04'>Disinterment</option>");
						print("</select>");
				    print("</div>");
  					print("</div>");

						// Resource
						print("<div class='control-group'>");
    				print("<label class='control-label' for='inputResource'>Resource</label>");
    				print("<div class='controls'>");
						print("<select name='resource' id='inputResource'>");
						print("<option value='00' selected>--</option>");
						print("<option value='99'>Select All</option>");

						if (mysql_num_rows($result_resource) > 0)
						{
							mysql_data_seek($result_resource, 0);
							while($row_resource = mysql_fetch_array($result_resource))
							{
								print("<option value='" . $row_resource['id'] . "'>" . $row_resource['resource_name'] . "</option>");
							}
							print("</select>");
						}
    				print("</div>");
				  	print("</div>");

						print("<div class='control-group'>");
    				print("<label class='control-label' for='inputRemark'>Remark</label>");
    				print("<div class='controls'>");
      			print("<input type='text' name='remark' id='inputRemark'>");
    				print("</div>");
				  	print("</div>");

					  print("</div>");
					  print("<div class='modal-footer'>");
				    print("<button class='btn' data-dismiss='modal' aria-hidden='true'>Close</button>");
				    print("<button class='btn btn-primary'>Save</button>");
					  print("</div>");
						print("</div>");

						print("</form>");
		    	}
		    	else
					{
//						print("No actions, since you haven't selected a case...");
		    	}
		    ?>

		</div> <!-- container -->

<!-- ********************** Footer ******************** -->
 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./include/footer-inc.php";
		?>
		
  </body>
</html>