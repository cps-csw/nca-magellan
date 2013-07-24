<?php	session_start(); ?>

<!DOCTYPE html>
<!-- Sample Cemetery Screen -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Cemetery Map</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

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
			function showSiteInfo(x)
			{
				switch(x)
				{
					case 0:
						document.getElementById('gs-grounds').value='';
						document.getElementById('gs-section').value='';
						document.getElementById('gs-row').value='';
						document.getElementById('gs-site').value='';
						document.getElementById('gs-status').value='';
				  	break;
					case 1:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='001';
						document.getElementById('gs-status').value='Occupied';
				  	break;
					case 2:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='002';
						document.getElementById('gs-status').value='Occupied';
				  	break;
					case 3:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='003';
						document.getElementById('gs-status').value='Available';
				  	break;
					case 4:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='004';
						document.getElementById('gs-status').value='Available';
					  break;
					case 5:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='005';
						document.getElementById('gs-status').value='Occupied';
				  	break;
					case 6:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='006';
						document.getElementById('gs-status').value='Reserved';
				  	break;
					case 7:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='007';
						document.getElementById('gs-status').value='Available';
				  	break;
					case 8:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='3';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='008';
						document.getElementById('gs-status').value='Available';
					  break;
					case 9:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='2';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='009';
						document.getElementById('gs-status').value='Occupied';
				  	break;
					case 10:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='2';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='010';
						document.getElementById('gs-status').value='Available';
				  	break;
					case 11:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='2';
						document.getElementById('gs-row').value='A';
						document.getElementById('gs-site').value='011';
						document.getElementById('gs-status').value='Available';
					  break;
					case 12:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='2';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='012';
						document.getElementById('gs-status').value='Occupied';
				  	break;
					case 13:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='2';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='013';
						document.getElementById('gs-status').value='Reserved';
				  	break;
					case 14:
						document.getElementById('gs-grounds').value='Main';
						document.getElementById('gs-section').value='2';
						document.getElementById('gs-row').value='B';
						document.getElementById('gs-site').value='014';
						document.getElementById('gs-status').value='Reserved';
					  break;
					default:
						document.getElementById('gs-grounds').value='';
						document.getElementById('gs-section').value='';
						document.getElementById('gs-row').value='';
						document.getElementById('gs-site').value='';
						document.getElementById('gs-status').value='';
				}			
   		};
		</script>

		<script>
			function assignSite(x)
			{
				confirm('Assign Gravesite 00' + x + ' to Case?');
			}			
		</script>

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

 		<!-- Include Menu Template Code from Include File -->
		<?php include "./menu-cemetery-inc.php"; ?>

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>
    <script src="./bootstrap/js/bootstrap-tooltip.js"></script>
    <script src="./bootstrap/js/bootstrap-popover.js"></script>
    <script src="./bootstrap/js/ncamagellan-tooltip.js"></script>

		<!-- PHP Variables and Get User's Station Name-->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$ustation = $_SESSION['station_id'];
			$footername = "Chuck Sylvester";
		?>

<!-- ********** Main Area ********** -->
  	<div class="container">
	 		<h2>Cemetery Map</h2><br />
			<div class="well well-small">
				<span class="lead">Marion National Cemetery, IN</span>
				<br /><br />

				<form class="form-inline">
					<label>Grounds</label>
					<input type="text" class="span1" style="color: darkblue;" id="gs-grounds" value="" disabled>
					&nbsp;&nbsp;
					<label>Section</label>
					<input type="text" class="span1" style="color: darkblue;" id="gs-section" value="" disabled>
					&nbsp;&nbsp;
					<label>Row</label>
					<input type="text" class="span1" style="color: darkblue;" id="gs-row" value="" disabled>
					&nbsp;&nbsp;
					<label>Site</label>
					<input type="text" class="span1" style="color: darkblue;" id="gs-site" value="" disabled>
					&nbsp;&nbsp;
					<label>Status</label>
					<input type="text" class="span2" style="color: darkblue;" id="gs-status" value="" disabled>
				</form>
			</div>
			
			<img src="./image/cem817site.jpg" alt="Cemetery Structure" width="510" height="557" usemap="#cemeterymap">
			
    </div> <!-- /container -->
    
		<map name="cemeterymap">
		  <area shape="rect" coords="281,212,288,225" href="#site1" onmouseover="showSiteInfo(1)"  onmouseout="showSiteInfo(0)" onclick="assignSite(1)">
		  <area shape="rect" coords="294,212,302,225" href="#site1" onmouseover="showSiteInfo(2)" onmouseout="showSiteInfo(0)" onclick="assignSite(2)">
		  <area shape="rect" coords="308,212,317,225" href="#site1" onmouseover="showSiteInfo(3)" onmouseout="showSiteInfo(0)" onclick="assignSite(3)">
		  <area shape="rect" coords="322,212,330,225" href="#site1" onmouseover="showSiteInfo(4)" onmouseout="showSiteInfo(0)" onclick="assignSite(4)">

		  <area shape="rect" coords="285,264,292,277" href="#site1" onmouseover="showSiteInfo(5)" onmouseout="showSiteInfo(0)" onclick="assignSite(5)">
		  <area shape="rect" coords="299,264,307,277" href="#site1" onmouseover="showSiteInfo(6)" onmouseout="showSiteInfo(0)" onclick="assignSite(6)">
		  <area shape="rect" coords="313,264,320,277" href="#site1" onmouseover="showSiteInfo(7)" onmouseout="showSiteInfo(0)" onclick="assignSite(7)">
		  <area shape="rect" coords="326,264,333,277" href="#site1" onmouseover="showSiteInfo(8)" onmouseout="showSiteInfo(0)" onclick="assignSite(8)">

		  <area shape="rect" coords="292,302,298,315" href="#site1" onmouseover="showSiteInfo(9)" onmouseout="showSiteInfo(0)" onclick="assignSite(9)">
		  <area shape="rect" coords="306,302,314,315" href="#site1" onmouseover="showSiteInfo(10)" onmouseout="showSiteInfo(0)" onclick="assignSite(10)">
		  <area shape="rect" coords="322,302,330,315" href="#site1" onmouseover="showSiteInfo(11)" onmouseout="showSiteInfo(0)" onclick="assignSite(11)">

		  <area shape="rect" coords="294,347,302,359" href="#site1" onmouseover="showSiteInfo(12)" onmouseout="showSiteInfo(0)" onclick="assignSite(12)">
		  <area shape="rect" coords="310,347,317,359" href="#site1" onmouseover="showSiteInfo(13)" onmouseout="showSiteInfo(0)" onclick="assignSite(13)">
		  <area shape="rect" coords="325,347,332,359" href="#site1" onmouseover="showSiteInfo(14)" onmouseout="showSiteInfo(0)" onclick="assignSite(14)">
		</map>

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./footer-inc.php";
		?>

  </body>
</html>