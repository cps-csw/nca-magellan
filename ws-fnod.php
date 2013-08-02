<?php
	session_start();
?>

<!DOCTYPE html>
<!-- Web Service Diagram - FNOD -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | FNOD Service</title>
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
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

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
	 		<h2>First Notice of Death - Provider Service</h2>
   		<p>UML Sequence Diagram showing consumer/provider interaction to request/receive FNOD information.</p>
			<img src="./image/WebServiceFNOD.png" alt="Cemetery Structure" width="720" height=" width=540"">
    </div> <!-- /container -->

 		<!-- Include Footer Template Code from Include File -->
 		<?php
		  include "./include/footer-inc.php";
		?>

  </body>
</html>
