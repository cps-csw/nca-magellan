<?php session_start(); ?>

<!DOCTYPE html>
<!-- View all Gravesites across NCA -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Find Gravesite</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link href="./bootstrap/css/filtergrid.css" rel="stylesheet">

  	<style type="text/css">
  		body	{	padding-top: 60px;
  						padding-bottom: 18px;
  						background-color: <?php print($_SESSION['fav_color']); ?>;
  					}
  	</style>
  	
		<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="./bootstrap/js/html5.js"></script>
    <![endif]-->

		<script>
			function selectCemetery(val)
			{
				window.location = "./managegravesite.php?cem=" + val;
			}
		</script>

  </head>
  <body>
		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>

		<!-- Include Menu Template Code from Include File -->

		<?php include "./menu-cemetery-inc.php"; ?>  

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/tablefilter.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>

		<!-- PHP Variables -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$stid = $_SESSION['station_id'];
			$cemetery = $_GET['cem'];
			$footername = "Chuck Sylvester";

			// If no cemetery/station passed in, set to user station
			if(!$cemetery || $cemetery == '0')
			{
				$cemetery = $stid;
			}
		?>

		<div class="container">
	    <h2>Manage Gravesite</h2>
   		<p>This page is used to find and view gravesite inventory.<br /><br /></p>
		</div> <!-- container -->

<!-- ********************** List Filter ******************** -->
		<div class="container">
			<form class="form-inline">
				<div class="well">

					<!-- ******************** Display Cemetery for selected or default Station ******************** -->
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

					<br /><br />
				
<!-- ********************** Retrieve and present list of all gravesites ******************** -->
				<div class="well" style="background:white">
				<!-- PHP Database Select -->
				<?php
					// If no cemetery/station passed in, set to user station
					if(!$cemetery || $cemetery == '0')
					{
						$cemetery = $stid;
					}

			 		// Include MySQL server and Magellan database connection Include File
					include "./dbconnect-inc.php";

					// build SELECT query for gravesite
					$query_get_gravesite = "SELECT * FROM gravesite WHERE cem_station_number='$cemetery' ORDER BY cem_station_number, cem_grounds_name, cem_section_name, cem_row_name, gravesite_name";

					// Create table and header row
					print("<table id='findGravesite' class='table'>");
					print("<thead>");
					print("<tr>");
					print("<th>Cemetery</th>");
		      print("<th>Grounds</th>");
    		  print("<th>Section</th>");
		      print("<th>Row</th>");
		      print("<th>Site</th>");
					print("<th>Type</th>");
					print("<th>Status</th>");
					print("</tr>");
    		  print("</thead>");
		      print("<tbody>");

					// Run Select Query to Get all Cases
					$result_get_gravesite = mysql_query($query_get_gravesite, $connection);

					// Loop through result set to build table
					while($row_get_gravesite = mysql_fetch_array($result_get_gravesite))
					{
						$cemstationnumber = $row_get_gravesite['cem_station_number'];
						$cemgroundsname = $row_get_gravesite['cem_grounds_name'];
						$cemsectionname = $row_get_gravesite['cem_section_name'];
						$cemrowname = $row_get_gravesite['cem_row_name'];
						$gravesitename = $row_get_gravesite['gravesite_name'];
						$gravesitetype = $row_get_gravesite['gravesite_type'];
						$gravesitestatus = $row_get_gravesite['gravesite_status'];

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

			      print("<tr>");
						print("<td>$cemstationnumber</td>");
						print("<td>$cemgroundsname</td>");
						print("<td>$cemsectionname</td>");
						print("<td>$cemrowname</td>");
						print("<td>$gravesitename</td>");
						print("<td>$gravesitetype</td>");
						print("<td>$sitestatusvalue</td>");
		    	  print("</tr>");
		    	}
	
					mysql_close($connection);				
				?>

		    </tbody>
  		</table>

			<script>
			//	<![CDATA[
			var findgravesite_props =
				{
					btn: true,
					btn_text:"go",
					enter_key: false,
					col_width: ["10%", "15%", "10%", "10%", "10%", "15%", "20%"],
					paging: false,
					paging_length: 10,
					rows_counter: true,
					rows_counter_text: "Total rows: ",
					btn_reset: true,
					bnt_reset_text: "Clear all "
				};
			setFilterGrid( "findGravesite", findgravesite_props );
			//	]]>
			</script>

				</div>
			</div>
			
				</form>

		</div>  <!-- /container -->

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./footer-inc.php";
		?>
				
  </body>
</html>