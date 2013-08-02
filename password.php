<?php
	session_start();
?>

<!DOCTYPE html>
<!-- NCA Magellan Change Password Screen -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Sign In</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Le styles -->
    <link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

    <style type="text/css">
      body
      {
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: white;
      }
      .form-signin
      {
        max-width: 300px;
        padding: 19px 29px 29px;
        margin: 0 auto 20px;
        background-color: #fff;
        border: 1px solid #e5e5e5;
        -webkit-border-radius: 5px;
           -moz-border-radius: 5px;
                border-radius: 5px;
        -webkit-box-shadow: 0 1px 2px rgba(0,0,0,.05);
           -moz-box-shadow: 0 1px 2px rgba(0,0,0,.05);
                box-shadow: 0 1px 2px rgba(0,0,0,.05);
      }
      .form-signin .form-signin-heading,
      .form-signin .checkbox
      {
        margin-bottom: 10px;
      }
      .form-signin input[type="text"],
      .form-signin input[type="password"]
      {
        font-size: 16px;
        height: auto;
        margin-bottom: 15px;
        padding: 7px 9px;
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
 		<!-- Check for valid session -->
		<?php include "./session-inc.php"; ?>

		<!-- ********** PHP Code Section ********** -->
		<?php
			$uname = $_SESSION['user_name'];
			$name = $uname;
		?>

<!-- ********** Main Area ********** -->
  	<div class="container">
	  	<div class="row">
  			<div class="span12">
  				<div class="well">
			  		<h1>NCA Magellan</h1>
  					This is a restricted website for authorized use only.
  		
			  		<!-- ********** Change Password Form ********** -->
			      <form class="form-signin" method="post" action="passwordsave.php">

							<!-- *********************** Hidden Fields *************************** -->
							<input type="hidden" name="user-name" value="<?php print($name); ?>">
							<!-- *********************** Hidden Fields *************************** -->

			        <h2 class="form-signin-heading">Change Password</h2>
			        <label>Name
	      			  <input type="text" name="user-name-ro" class="input-block-level" value="<?php print($name); ?>" disabled>
      			  </label>
							<label>Current Password
				        <input type="password" name="user-current-password" class="input-block-level" autofocus>
				      </label>
							<label>New Password
				        <input type="password" name="user-new-password1" class="input-block-level">
				      </label>
							<label>Re-enter New Password
				        <input type="password" name="user-new-password2" class="input-block-level">
				      </label>
							<input class="btn btn-primary" type="submit" name="submit" value="Save">
							<input class="btn" type="submit" name="submit" value="Cancel">
      			</form>
			    </div> <!-- well -->
		    </div> <!-- span12 -->
    	</div> <!-- row -->
    </div> <!-- /container -->

 		<!-- Include footer Template Code from Include File -->
		<?php
			include "./include/footer-inc.php";
		?>

  </body>
</html>
