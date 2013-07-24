<?php session_start(); ?>

<!DOCTYPE html>
<!-- Save Password to Database -->

<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Magellan | Save Profile</title>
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
  
  	<div class="container">
  	
		<!-- ********** PHP Code Section ********** -->
		<?php
			$uid = $_SESSION['user_id'];
			$uname = $_SESSION['user_name'];
			$name = $_POST['user-name'];
			$curpass = $_POST['user-current-password'];
			$newpass1 = $_POST['user-new-password1'];
			$newpass2 = $_POST['user-new-password2'];
			$action = $_POST['submit'];
			$continue = 0;

			if($action == "Save")
			{
				// build SELECT query for username
				$query_username = "SELECT * FROM user_account WHERE username='" . $name . "'";

		 		// Include MySQL server and Magellan database connection Include File
				include "./dbconnect-inc.php";
		
				// Run SELECT query	against user_account
				$result = mysql_query($query_username, $connection);
				if (!$result)
				{
		    	die ('Select Query Failed: ' . mysql_error());
				}
				else
				{
//					print("Select Query Successful <br /><br />");
				}			
	
				// Get Value from selected row		
				$row1 = mysql_fetch_array($result);
				if (!$row1)
				{
//		    	print("No Rows Found" . mysql_error());
		    	print("<br /><br />");
				}
				else
				{
	//				print("Row Found <br />");
				}			

				// Verify Username
				if ($name == $row1['username'] and $name != "")
				{
					$continue += 1;
				}
				else
				{
//					print("name: " . $name . "<br />");
				}

				// Verify Password
				if ($curpass == $row1['password'] and $curpass != "")
				{
					$continue +=1;
				}
				else
				{
//					print("curpass: " . $curpass . "<br />");
				}
	
				if ($continue == 2)
				{
					// Verify new password was keyed the same for 1 and 2 
					if($newpass1 == $newpass2)
					{
//						print("New Password1 same as New Password 2, nice job! <br />");
	
						// build UPDATE query for username
						$query_update_password = "UPDATE user_account SET password='" . $newpass1 . "' WHERE username='" . $name . "'";

						// Run UPDATE query	
						$result = mysql_query($query_update_password, $connection);
						if (!$result)
						{
	  			  	die ('Select Query Failed: ' . mysql_error());
						}
						else
						{
//							print("Select Query Successful... ");
						}

				  	print("<div class='hero-unit'>");
					  print("<h1>Password Saved</h1>");
					  print("<hr />");
					  print("<p>");
		  	  	print("<a href='./home.php' class='btn btn-primary btn-large'>Home</a>");
	  				print("</p>");
						print("</div>");
					}
					else
					{
//						print("NewPass1: " . $newpass1 . "<br />");
//						print("NewPass2: " . $newpass2 . "<br />");
						print("<h2>New Password Re-entry Incorrect</h2><br />");
						print("<hr />");
						print("<h3>");
						print("<a class='btn' href='./password.php' >Try Again</a>");
						print("</h3>");
			    }
					mysql_close($connection);
				}
				else
				{
//					print("Continue: " . $continue . "<br />");
					print("<h2>Invalid Name/Password</h2><br />");
					print("<hr />");
					print("<h3>");
					print("<a class='btn' href='./password.php' >Try Again</a>");
					print("</h3>");
					mysql_close($connection);
				}
	    }
			else
			{
		  	print("<div class='hero-unit'>");
			  print("<h1>Canceled</h1>");
			  print("<hr />");
			  print("<p>");
  	  	print("<a href='./home.php' class='btn btn-primary btn-large'>Home</a>");
	  		print("</p>");
				print("</div>");
			}
		?>
		
	</div> <!-- /container -->
  </body>
</html>