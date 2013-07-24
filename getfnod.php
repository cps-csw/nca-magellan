<!DOCTYPE html>
<!-- URI based Web Service to return FNOD information -->

<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>getFNOD</title>
	</head>
	<body>

	<?php
		$accesskey=$_GET["key"];
		$startdate=$_GET["start"];
		$enddate=$_GET["end"];
		
		$continue = 0;
		
		print("key=" . $accesskey . "&start=" . $startdate . "&end=" . $enddate . "<br />");
		
		if(!$accesskey or !$startdate or !$enddate)
		{
			print("<h2>Invalid parameter string</h2>");
			print("<hr /><br />");
			print("URI must be formatted as:<br /><br />http://www.magellan.com/getfnod.php?");
			print("key=999999&start=yyyy-mm-dd&end=yyyy-mm-dd");
			print("<br ./>");
		}
		else
		{
			print("<hr />");
			print("<xmp><?xml version='1.0'?></xmp>");
			print("<xmp><fnod></xmp>");
			print("<xmp>  <decedent id='1'></xmp>");
			print("<xmp>    <firstname>Mary</firsttname></xmp>");
			print("<xmp>    <middlename>W</middlename></xmp>");
			print("<xmp>    <lastname>Jones</lastname></xmp>");
			print("<xmp>    <deathdate>2013-05-15</deathdate></xmp>");
			print("<xmp>  </decedent></xmp>");
			print("<xmp>  <decedent id='2'></xmp>");
			print("<xmp>    <firstname>Peter</firsttname></xmp>");
			print("<xmp>    <middlename>J</middlename></xmp>");
			print("<xmp>    <lastname>Martin</lastname></xmp>");
			print("<xmp>    <deathdate>2013-05-20</deathdate></xmp>");
			print("<xmp>  </decedent></xmp>");
			print("<xmp></fnod></xmp>");
		}
	?>
	
	</body>
</html>