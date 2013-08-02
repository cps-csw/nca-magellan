<?php
	session_start();
?>

<!DOCTYPE html>
<!-- NCA Magellan Change Password Screen -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Schedule Structure</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Le styles -->
    <link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

    <style type="text/css">
      body
      {
        padding-top: 20px;
        padding-bottom: 20px;
        background-color: white;
      }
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

<!-- ********** Main Area ********** -->
  	<div class="container">
	 		<h2>Schedule Structure</h2>
   		<p>This diagram shows the Entities and Relationships that comprise the Scheduling Module.</p>
			<img src="./image/ScheduleStructure.png" alt="Schedule Structure" width="720" height="540"">
    </div> <!-- /container -->

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./include/footer-inc.php";
		?>

  </body>
</html>
