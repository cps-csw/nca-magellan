<?php session_start(); ?>

<!DOCTYPE html>
<!-- View and Manage User Profile -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | Edit Resource</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link rel="stylesheet" href="./bootstrap/css/bootstrap-responsive.css" media="screen">

  	<style type="text/css">
  		body	{	padding-top: 60px;
  						padding-bottom: 20px;
  						background-color: <?php print($_SESSION['fav_color']); ?>;	}
  	</style>
  	
		<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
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

		<!-- ********** PHP Section to Fetch Information ********** -->
		
		<div class="container">
		
		<!-- PHP Variables and Database Select -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$resourceid = $_GET['resourceid'];
			
			// build SELECT query for resource
			$query_get_resource = "SELECT * FROM resource WHERE id='" . $resourceid . "'";

	 		// Include MySQL server and Magellan database connection Include File
			include "./dbconnect-inc.php";			

			// Run SELECT query	
			$result_resource = mysql_query($query_get_resource, $connection);
			if (!$result_resource)
			{
	    	die ('Select Query Failed: ' . mysql_error());
			}
			else
			{
//				print("RESOURCE: Select Query Successful... ");
			}			
	
			// Get Value from selected row		
			$row_resource = mysql_fetch_array($result_resource);
			if (!$row_resource)
			{
	    	print("No Rows Found" . mysql_error());
	    	print("<br /><br />");
			}
			else
			{
//				print("Resource: Row Found... ");
			}
			
			$stationid=$row_resource['cemetery_id'];
			$resourcename = $row_resource['resource_name'];
			$resourcetypecode = $row_resource['resource_type_code'];
			$resourcestatuscode = $row_resource['resource_status_code'];	
			$resourceremarks = $row_resource['resource_remarks'];	
			
			mysql_close($connection);						
		?>

		</div>  <!-- /container -->

    <!-- Page Header -->
		<div class="container">
	    <h2>Edit Resource</h2>
				<p>Edit a cemetery resource.<br /><br /></p>
		</div> <!-- container -->

		<!-- *********************** User Profile Form ****************************** -->
		<div class="container">
			<form class="form" method="post" action="resourcesave.php">

			<!-- *********************** Hidden Fields *************************** -->
			<input type="hidden" name="resource-id" value="<?php print($resourceid); ?>">
			<input type="hidden" name="station-number" value="<?php print($stationid); ?>">
			<input type="hidden" name="resource-name" value="<?php print($resourcename); ?>">
			<input type="hidden" name="contact-date" value="<?php print($cdate); ?>">
			<input type="hidden" name="contact-time" value="<?php print($ctime); ?>">

			<!-- *********************** Resource Information *************************** -->
			<div class="well">
				<span class="lead">Resource Information</span>
				<br /><br />
				<table>
					<tr>
						<td>
							<label class="label">Station Number</label>
							<p>
								<input type="text" class="span3" name="station-number-ro" value="<?php print($stationid); ?>" disabled>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Resource Name</label>
							<p>
								&nbsp;<input type="text" class="span4" name="resource-name-ro" value="<?php print($resourcename); ?>" disabled>
							</p>
						</td>
					</tr>
					<tr>
						<td>
							<label class="label">Resource Type</label>
							<p>
								<select class="span3" name="resource-type">
							  	<option value="01" <?php if ($resourcetypecode == '01') print('selected'); ?>>Committal Shelter</option>
							  	<option value="02" <?php if ($resourcetypecode == '02') print('selected'); ?>>Gathering Area</option>
							  	<option value="03" <?php if ($resourcetypecode == '03') print('selected'); ?>>Lodge</option>
							  	<option value="04" <?php if ($resourcetypecode == '04') print('selected'); ?>>04 - Other</option>
							  	<option value="05" <?php if ($resourcetypecode == '05') print('selected'); ?>>05 - Other</option>
								</select>
							</p>
						</td>
						<td>
							&nbsp;<label class="label">Resource Status</label>
							<p>
								&nbsp;<select class="span3" name="resource-status">
							  	<option value="01" <?php if ($resourcestatuscode == '01') print('selected'); ?>>Active</option>
							  	<option value="02" <?php if ($resourcestatuscode == '02') print('selected'); ?>>Inactive</option>
							  	<option value="03" <?php if ($resourcestatuscode == '03') print('selected'); ?>>03 - Other</option>
								</select>
							</p>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<td>
							<label class="label">Remarks</label>
							<p>
							  <textarea class="span10" rows="3" name="resource-remarks"><?php print($resourceremarks); ?></textarea>
							</p>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<input class="btn btn-primary" type="submit" name="submit" value="Save">
							<input class="btn" type="submit" name="submit" value="Cancel">
						</td>
					</tr>
				</table>
				
				</div>  <!-- /well -->

				</form>
		</div>  <!-- /container -->

		<!-- ********** New HTML5 tag: footer ********** -->
		<div class="container">
			<hr />
			<footer>
  			<p>Copyright (c) 2013 by Chuck Sylvester</p>
			</footer>
		</div>
		
  </body>
</html>