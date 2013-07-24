<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Cemetery Record to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Save Cemetery Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Le styles -->
    <link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

    <style type="text/css">
      body {
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: <?php print($_SESSION['fav_color']); ?>;	}
    </style>
    
    <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="../bootstrap/js/html5shiv.js"></script>
    <![endif]-->

    <!-- Fav and touch icons -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="../assets/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="../assets/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="../assets/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="../assets/ico/apple-touch-icon-57-precomposed.png">
    <link rel="shortcut icon" href="../assets/ico/favicon.png">
  </head>

  <body>
 		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>
  
  	<div class="container">  	
  	
		<!-- ********** PHP Code Section ********** -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];

			$cemstationnumber = $_POST['cem-station-number'];
			$cemname = $_POST['cem-name'];
			$cemstatuscode = $_POST['cem-status-code'];
			$cemmsnid = $_POST['cem-msn-id'];
			$cemdirectorid = $_POST['cem-director-id'];
			$cemphone = $_POST['cem-phone'];	
			$cemfax = $_POST['cem-fax'];
			$cememail = $_POST['cem-email'];
	
			$cemmailaddrline1 = $_POST['cem-mail-addr-line1'];
			$cemmailaddrline2 = $_POST['cem-mail-addr-line2'];
			$cemmailaddrcity = $_POST['cem-mail-addr-city'];
			$cemmailaddrstate = $_POST['cem-mail-addr-state'];
			$cemmailaddrzip = $_POST['cem-mail-addr-zip'];
			$cemmailaddrcountry = $_POST['cem-mail-addr-country'];
			$cemmailaddroption = $_POST['cem-mail-addr-option'];

			$cemshipaddrline1 = $_POST['cem-ship-addr-line1'];
			$cemshipaddrline2 = $_POST['cem-ship-addr-line2'];
			$cemshipaddrcity = $_POST['cem-ship-addr-city'];
			$cemshipaddrstate = $_POST['cem-ship-addr-state'];
			$cemshipaddrzip = $_POST['cem-ship-addr-zip'];
			$cemshipaddrcountry = $_POST['cem-ship-addr-country'];
			$cemshipaddroption = $_POST['cem-ship-addr-option'];

			$vendordestid = $_POST['vendor-dest-id'];
			$madssindicator = isset($_POST['madss-indicator']) ? 1 : 0;
			$mapindicator = isset($_POST['map-indicator']) ? 1 : 0;
			$kioskextract = isset($_POST['kiosk-extract']) ? 1 : 0;

			$cemremarks = $_POST['cem-remarks'];
			
			$action = $_POST['submit'];

			if($action == "Save")
			{
				// build UPDATE query for Cemetery
				$query_update_cemetery = "UPDATE cemetery SET cemetery_phone='" . $cemphone . "', cemetery_fax='" . $cemfax . "', cemetery_email='" . $cememail . "', cemetery_mail_address_line1='" . $cemmailaddrline1 . "', cemetery_mail_address_line2='" . $cemmailaddrline2 . "', cemetery_mail_address_city='" . $cemmailaddrcity . "', cemetery_mail_address_state='" . $cemmailaddrstate . "', cemetery_mail_address_zipcode='" . $cemmailaddrzip . "', cemetery_mail_address_country='" . $cemmailaddrcountry .  "', cemetery_mail_address_option='" . $cemmailaddroption . "', cemetery_ship_address_line1='" . $cemshipaddrline1 . "', cemetery_ship_address_line2='" . $cemshipaddrline2 . "', cemetery_ship_address_city='" . $cemshipaddrcity . "', cemetery_ship_address_state='" . $cemshipaddrstate . "', cemetery_ship_address_zipcode='" . $cemshipaddrzip . "', cemetery_ship_address_country='" . $cemshipaddrcountry .  "', cemetery_ship_address_option='" . $cemshipaddroption .   "', cemetery_vendor_dest_id='" . $vendordestid . "', cemetery_madss_indicator='" . $madssindicator . "', cemetery_map_indicator='" . $mapindicator . "', cemetery_kiosk_extract='" . $kioskextract . "', cemetery_remarks='" . $cemremarks . "' WHERE cemetery_station_number='" . $cemstationnumber . "'";
			
		 		// Include MySQL server and Magellan database connection Include File
				include "./dbconnect-inc.php";

				// Run UPDATE query	
				$result = mysql_query($query_update_cemetery, $connection);
				if (!$result)
				{
	   			die ('Update Query Failed <br /> ' . mysql_error());
				}
				else
				{
//						print("CEMETERY: Update Query Successful... ");
				}

				mysql_close($connection);						

		  	print("<div class='hero-unit'>");
			  print("<h1>Cemetery Saved</h1>");
			  print("<hr />");
			  print("<p>");
   			print("<a href='./editcemetery.php' class='btn btn-primary btn-large'>Edit Cemetery</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
			else
			{
		  	print("<div class='hero-unit'>");
			  print("<h1>Canceled</h1>");
			  print("<hr />");
			  print("<p>");
   			print("<a href='./editcemetery.php' class='btn btn-primary btn-large'>Edit Cemetery</a>");
	  		print("&nbsp;");
  	  	print("<a href='./home.php' class='btn btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
		?>

	</div> <!-- /container -->
  </body>
</html>
