<!DOCTYPE html>
<!-- Typical HTML file provided by the Bootstrap Getting Started site -->

<html lang="en">
  <head>
  	<meta charset="utf-8">
    <title>NCA Magellan | NGL Search</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Le styles -->
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css" media="screen">
    <link href="./bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

  	<style type="text/css">
  		body	{	padding-top: 60px;
  						padding-bottom: 20px;
  						background-color: white;	}
  	</style>
  	
		<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="./bootstrap/js/html5.js"></script>
    <![endif]-->
  	
  </head>
  <body>
		<!-- Include Menu Template Code from Include File -->
		<?php include "./menu-help-inc.php"; ?>

    <!-- jQuery and Bootstrap js Scripts -->
    <script src="http://code.jquery.com/jquery.js"></script>
    <script src="./bootstrap/js/bootstrap.js"></script>

		<div class="container">
	    <h2>Nationwide Gravesite Locator</h2>
   		<p>To search for burial locations of veterans, please provide the following:<br /><br /></p>
		</div> <!-- container -->

<!-- ********************** Search Criteria ******************** -->
		<div class="container">
			<form class="well form-horizontal" method="post" action="ngl-results.php">
			  <div class="control-group">
			    <label class="control-label">Cemetery</label>
				  <div class="controls">
						<select name="cem" title="Cemetery" class="span7" id="cemno"> 
							<option selected value="">-- All --</option> 
							<option value="M212">ABERDEEN PROVING GROUND CEMETERY, MD</option>
							<option value="N915">ABRAHAM LINCOLN NATIONAL CEMETERY, IL</option>
							<option value="N927">ALABAMA NATIONAL CEMETERY, AL</option>
							<option value="S400">ALABAMA STATE VETERANS MEMORIAL CEMETERY, AL</option>
							<option value="N088">ALBANY RURAL CEMETERY, NY</option>
							<option value="S109">ALBERT G. HORTON, JR. MEMORIAL VETERANS CEMETERY, VA</option>
							<option value="N825">ALEXANDRIA NATIONAL CEMETERY, LA</option>
							<option value="N826">ALEXANDRIA NATIONAL CEMETERY, VA</option>
							<option value="N120">ALLEGHENY CEMETERY, PA</option>
							<option value="N800">ALTON NATIONAL CEMETERY, IL</option>
							<option value="M200">AMERICAN EMBASSY - AMERICAN AMBASSADOR, NA</option>
							<option value="I942">ANDERSONVILLE NATIONAL CEMETERY, GA</option>
							<option value="I948">ANDREW JOHNSON NATIONAL CEMETERY, TN</option>
							<option value="N801">ANNAPOLIS NATIONAL CEMETERY, MD</option>
							<option value="I944">ANTIETAM NATIONAL BATTLEFIELD SITE, MD</option>
							<option value="S091">ARKANSAS STATE VETERANS CEMETERY, AR</option>
							<option value="S396">ARKANSAS STATE VETERANS CEMETERY-BIRDEYE, AR</option>
							<option value="S106">ARLINGTON CEMETERY, NJ</option>
							<option value="N121">ASHLAND CEMETERY, PA</option>
							<option value="N929">BAKERSFIELD NATIONAL CEMETERY, CA</option>
							<option value="N827">BALLS BLUFF NATIONAL CEMETERY, VA</option>
							<option value="N802">BALTIMORE NATIONAL CEMETERY, MD</option>
							<option value="N828">BARRANCAS NATIONAL CEMETERY, FL</option>
							<option value="N803">BATH NATIONAL CEMETERY, NY</option>
							<option value="N829">BATON ROUGE NATIONAL CEMETERY, LA</option>
							<option value="I941">BATTLEGROUND NATIONAL CEMETERY, DC</option>
							<option value="N042">BAXTER SPRINGS, KS</option>
							<option value="N830">BAY PINES NATIONAL CEMETERY, FL</option>
							<option value="N831">BEAUFORT NATIONAL CEMETERY, SC</option>
							<option value="Z045">BENICICI BARRACKS POST CEMETERY, NA</option>
							<option value="N804">BEVERLY NATIONAL CEMETERY, NJ</option>
							<option value="S025">BG WILLIAM C DOYLE VET'S MEM CEM, NJ</option>
							<option value="N832">BILOXI NATIONAL CEMETERY, MS</option>
							<option value="N884">BLACK HILLS NATIONAL CEMETERY, SD</option>
							<option value="Z001">BOISE BARRACKS, NA</option>
							<option value="N805">CALVERTON NATIONAL CEMETERY, NY</option>
							<option value="N806">CAMP BUTLER NATIONAL CEMETERY, IL</option>
							<option value="N075">CAMP CHASE CONFEDERATE CEMETERY, OH</option>
							<option value="Z002">CAMP JACKSON, NA</option>
							<option value="M208">CAMP JOHN HAY POST CEMETERY, NA</option>
							<option value="Z037">CAMP KEITGLEY P.I. POST CEMETERY, NA</option>
							<option value="N833">CAMP NELSON NATIONAL CEMETERY, KY</option>
							<option value="Z003">CARLISLE BARRACKS, NA</option>
							<option value="N834">CAVE HILL NATIONAL CEMETERY, KY</option>
							<option value="S397">CENTRAL LOUISIANA VETERANS CEMETERY, LA</option>
							<option value="S127">CENTRAL TEXAS STATE VETERANS CEMETERY, TX</option>
							<option value="S015">CENTRAL WISCONSIN VETERANS MEMORIAL CEMETERY, WI</option>
							<option value="I943">CHALMETTE NATIONAL HISTORICAL PARK, LA</option>
							<option value="N835">CHATTANOOGA NATIONAL CEMETERY, TN</option>
							<option value="S001">CHELTENHAM VETERANS CEMETERY, MD</option>
							<option value="Z004">CITY OF MEXICO, NA</option>
							<option value="N836">CITY POINT NATIONAL CEMETERY, VA</option>
							<option value="Z005">CLARK AFB, NA</option>
							<option value="S395">COASTAL BEND VETERANS CEMETERY, TX</option>
							<option value="S052">COASTAL CAROLINA STATE VETERANS CEMETERY, NC</option>
							<option value="N837">COLD HARBOR NATIONAL CEMETERY, VA</option>
							<option value="S010">COLONEL ROBERT F. GATES CEMETERY, CT</option>
							<option value="N073">CONFEDERATE MOUND, IL</option>
							<option value="N076">CONFEDERATE STOCKADE CEMETERY, OH</option>
							<option value="N054">CONGRESSIONAL CEMETERY, DC</option>
							<option value="S030">CONNECTICUT STATE VETERANS CEMETERY, CT</option>
							<option value="N838">CORINTH NATIONAL CEMETERY, MS</option>
							<option value="N074">CROWN HILL CONFEDERATE PLOT, IN</option>
							<option value="N807">CROWN HILL NATIONAL CEMETERY, IN</option>
							<option value="S002">CROWNSVILLE VETERANS CEMETERY, MD</option>
							<option value="N839">CULPEPER NATIONAL CEMETERY, VA</option>
							<option value="I946">CUSTER BATTLEFIELD NATIONAL MONUMENT, MT</option>
							<option value="N808">CYPRESS HILLS NATIONAL CEMETERY, NY</option>
							<option value="N916">DALLAS - FT. WORTH NATIONAL CEMETERY, TX</option>
							<option value="N809">DANVILLE NATIONAL CEMETERY, IL</option>
							<option value="N840">DANVILLE NATIONAL CEMETERY, KY</option>
							<option value="N841">DANVILLE NATIONAL CEMETERY, VA</option>
							<option value="N810">DAYTON NATIONAL CEMETERY, OH</option>
							<option value="S036">DELAWARE VETERANS MEMORIAL CEMETERY, DE</option>
							<option value="S093">DELAWARE VETERANS MEMORIAL CEMETERY-SUSSEX CO., DE</option>
							<option value="Z038">DENVER NATIONAL CEMETERY, NA</option>
							<option value="S398">DONEL KINNARD MEMORIAL STATE VETERANS CEMETERY, WV</option>
							<option value="N906">EAGLE POINT NATIONAL CEMETERY, OR</option>
							<option value="S394">EAST TENNESSEE STATE VETERANS CEMETERY, TN</option>
							<option value="S090">EASTERN MONTANA STATE VETERANS CEMETERY, MT</option>
							<option value="S004">EASTERN SHORE VETERANS CEMETERY, MD</option>
							<option value="M211">EDGEWOOD NATIONAL CEMETERY, MD</option>
							<option value="Z006">EL CAREY, NA</option>
							<option value="N055">EVERGREEN CEMETERY, KY</option>
							<option value="M207">F.E. WARREN AFB CEMETERY, WY</option>
							<option value="Z007">FAIRMOUNT, NA</option>
							<option value="N842">FAYETTEVILLE NATIONAL CEMETERY, AR</option>
							<option value="N811">FINN'S POINT NATIONAL CEMETERY, NJ</option>
							<option value="N843">FLORENCE NATIONAL CEMETERY, SC</option>
							<option value="N911">FLORIDA NATIONAL CEMETERY, FL</option>
							<option value="N123">FOREST HILL CEMETERY, WI</option>
							<option value="N122">FOREST HOME CEMETERY, WI</option>
							<option value="N058">FOREST LAWN CEMETERY, NE</option>
							<option value="I952">FREDERICKSBURG & SPOTSYLVANIA NMP, VA</option>
							<option value="S391">FT LEONARD WOOD STATE VETERANS CEMETERY, MO</option>
							<option value="Z008">FT. ADAMS, NA</option>
							<option value="Z009">FT. APACHE POST, NA</option>
							<option value="N885">FT. BAYARD NATIONAL CEMETERY, NM</option>
							<option value="M911">FT. BENNING POST CEMETERY, GA</option>
							<option value="N886">FT. BLISS NATIONAL CEMETERY, TX</option>
							<option value="M920">FT. BRAGG POST CEMETERY, NC</option>
							<option value="Z010">FT. BROOK POST CEMETERY, NA</option>
							<option value="Z039">FT. CANBY POST CEMETERY, NA</option>
							<option value="M915">FT. CLARK POST CEMETERY, TX</option>
							<option value="N059">FT. CRAWFORD CEMETERY, WI</option>
							<option value="Z011">FT. CROOK, NA</option>
							<option value="N909">FT. CUSTER NATIONAL CEMETERY, MI</option>
							<option value="M918">FT. DES MOINES POST CEMETERY, IA</option>
							<option value="M917">FT. DEVENS POST CEMETERY, MA</option>
							<option value="I949">FT. DONELSON NATIONAL MILITARY PARK, TN</option>
							<option value="M921">FT. DOUGLAS RESERVE CENTER, UT</option>
							<option value="Z040">FT. EGBERT POST CEMETERY, NA</option>
							<option value="Z041">FT. ETHAN ALLEN, NA</option>
							<option value="Z046">FT. GEORGE G. MEADE POST CEMETERY, NA</option>
							<option value="M265">FT. GEORGE WRIGHT CEMETERY, WA</option>
							<option value="N844">FT. GIBSON NATIONAL CEMETERY, OK</option>
							<option value="N845">FT. HARRISON NATIONAL CEMETERY, VA</option>
							<option value="Z012">FT. HAYES, NA</option>
							<option value="M206">FT. HUACHUCA POST CEMETERY, AZ</option>
							<option value="N930">FT. JACKSON NATIONAL CEMETERY, SC</option>
							<option value="M925">FT. KNOX POST CEMETERY, KY</option>
							<option value="M926">FT. LAWTON POST CEMETERY, WA</option>
							<option value="N887">FT. LEAVENWORTH NATIONAL CEMETERY, KS</option>
							<option value="M928">FT. LEONARD WOOD POST CEMETERY, MO</option>
							<option value="M929">FT. LEWIS POST CEMETERY, WA</option>
							<option value="N888">FT. LOGAN NATIONAL CEMETERY, CO</option>
							<option value="N889">FT. LYON NATIONAL CEMETERY, CO</option>
							<option value="M931">FT. MCCLELLAN POST CEMETERY, AL</option>
							<option value="Z013">FT. MCKINLEY, NA</option>
							<option value="N890">FT. MCPHERSON NATIONAL CEMETERY, NE</option>
							<option value="N891">FT. MEADE NATIONAL CEMETERY, SD</option>
							<option value="Z014">FT. MILLS, NA</option>
							<option value="M934">FT. MISSOULA POST CEMETERY, MT</option>
							<option value="N908">FT. MITCHELL NATIONAL CEMETERY, AL</option>
							<option value="Z015">FT. ONTARIO POST, NA</option>
							<option value="Z016">FT. PORTER, NA</option>
							<option value="N910">FT. RICHARDSON NATIONAL CEMETERY, AK</option>
							<option value="M937">FT. RILEY POST CEMETERY, KS</option>
							<option value="N892">FT. ROSECRANS NATIONAL CEMETERY, CA</option>
							<option value="N846">FT. SAM HOUSTON NATIONAL CEMETERY, TX</option>
							<option value="N893">FT. SCOTT NATIONAL CEMETERY, KS</option>
							<option value="M938">FT. SHERIDAN POST CEMETERY, IL</option>
							<option value="Z017">FT. SHERMAN, NA</option>
							<option value="N920">FT. SILL NATIONAL CEMETERY, OK</option>
							<option value="M941">FT. SILL POST CEMETERY, OK</option>
							<option value="N847">FT. SMITH NATIONAL CEMETERY, AR</option>
							<option value="N894">FT. SNELLING NATIONAL CEMETERY, MN</option>
							<option value="M210">FT. STEVENS POST CEMETERY, NA</option>
							<option value="M910">FT. STEVENS POST CEMETERY, WA</option>
							<option value="Z018">FT. STOTSENBURG, NA</option>
							<option value="Z042">FT. THOMAS POST CEMETERY, NA</option>
							<option value="Z043">FT. WAYNE POST CEMETERY, NA</option>
							<option value="N083">FT. WINNEBAGO CEMETERY, WI</option>
							<option value="M201">FT. WORDEN POST CEMETERY, WA</option>
							<option value="S003">GARRISON FOREST VETERANS CEMETERY, MD</option>
							<option value="N922">GEORGIA NATIONAL CEMETERY, GA</option>
							<option value="S303">GEORGIA VETERANS MEMORIAL CEMETERY - GLENNVILLE, GA</option>
							<option value="S096">GEORGIA VETERANS MEMORIAL CEMETERY, GA</option>
							<option value="N917">GERALD B.H. SOLOMON SARATOGA NATIONAL CEMETERY, NY</option>
							<option value="I947">GETTYSBURG NATIONAL MILITARY PARK, PA</option>
							<option value="N848">GLENDALE NATIONAL CEMETERY, VA</option>
							<option value="N895">GOLDEN GATE NATIONAL CEMETERY, CA</option>
							<option value="Z019">GOVT HOSPITAL FOR THE INSANE, NA</option>
							<option value="N812">GRAFTON NATIONAL CEMETERY, WV</option>
							<option value="N923">GREAT LAKES NATIONAL CEMETERY, MI</option>
							<option value="N061">GREEN MOUNT CEMETERY, VT</option>
							<option value="Z047">GREENBUSH, NA</option>
							<option value="Z020">GREENLAND, NA</option>
							<option value="Z021">GREENLAWN CEMETERY, NA</option>
							<option value="N849">HAMPTON NATIONAL CEMETERY, VA</option>
							<option value="N850">HAMPTON VA NATIONAL CEMETERY, VA</option>
							<option value="Z022">HARRISBURG, NA</option>
							<option value="S043">HAWAII STATE VETERANS CEMETERY, HI</option>
							<option value="Z044">HENRY BARRACKS, NA</option>
							<option value="N896">HOT SPRINGS NATIONAL CEMETERY, SD</option>
							<option value="N851">HOUSTON NATIONAL CEMETERY, TX</option>
							<option value="S107">IDAHO STATE VETERANS CEMETERY, ID</option>
							<option value="S006">INDIANA VETERANS MEMORIAL CEMETERY, IN</option>
							<option value="N813">INDIANTOWN GAP NATIONAL CEMETERY, PA</option>
							<option value="S301">IOWA VETERANS CEMETERY AT VAN METER, IA</option>
							<option value="N928">JACKSONVILLE NATIONAL CEMETERY, FL</option>
							<option value="N852">JEFFERSON BARRACKS NATIONAL CEMETERY, MO</option>
							<option value="N853">JEFFERSON CITY NATIONAL CEMETERY, MO</option>
							<option value="Z023">JOHNSON CONFEDERATE, NA</option>
							<option value="Z024">JUNCTION CITY, NA</option>
							<option value="S094">KANSAS VETERANS CEMETERY AT FORT DODGE, KS</option>
							<option value="S277">KANSAS VETERANS CEMETERY AT FORT RILEY, KS</option>
							<option value="S110">KANSAS VETERANS CEMETERY AT WAKEENEY, KS</option>
							<option value="S128">KANSAS VETERANS CEMETERY AT WINFIELD, KS</option>
							<option value="S114">KENTUCKY VETERANS CEMETERY - NORTHEAST, KY</option>
							<option value="S134">KENTUCKY VETERANS CEMETERY CENTRAL, KY</option>
							<option value="S135">KENTUCKY VETERANS CEMETERY NORTH, KY</option>
							<option value="S105">KENTUCKY VETERANS CEMETERY-WEST, KY</option>
							<option value="N814">KEOKUK NATIONAL CEMETERY, IA</option>
							<option value="N854">KERRVILLE NATIONAL CEMETERY, TX</option>
							<option value="Z025">KEY WEST, NA</option>
							<option value="N855">KNOXVILLE NATIONAL CEMETERY, TN</option>
							<option value="N062">LAKESIDE CEMETERY, MI</option>
							<option value="N897">LEAVENWORTH NATIONAL CEMETERY, KS</option>
							<option value="N856">LEBANON NATIONAL CEMETERY, KY</option>
							<option value="N857">LEXINGTON NATIONAL CEMETERY, KY</option>
							<option value="N858">LITTLE ROCK NATIONAL CEMETERY, AR</option>
							<option value="N815">LONG ISLAND NATIONAL CEMETERY, NY</option>
							<option value="N898">LOS ANGELES NATIONAL CEMETERY, CA</option>
							<option value="N816">LOUDON PARK NATIONAL CEMETERY, MD</option>
							<option value="N970">LOUISIANA NATIONAL CEMETERY, LA</option>
							<option value="S302">M.J. DOLLY COOPER VETERANS CEMETERY, SC</option>
							<option value="N082">MACKINAC ISLAND POST CEMETERY, MI</option>
							<option value="Z026">MADISON BARRACKS, NA</option>
							<option value="S095">MAINE VETERANS' MEMORIAL CEMETERY - MT VERNON RD, ME</option>
							<option value="S012">MAINE VETERANS' MEMORIAL CEMETERY, ME</option>
							<option value="Z027">MARE ISLAND NAVAL CEMETERY, NA</option>
							<option value="N859">MARIETTA NATIONAL CEMETERY, GA</option>
							<option value="N817">MARION NATIONAL CEMETERY, IN</option>
							<option value="N818">MASSACHUSETTS NATIONAL CEMETERY, MA</option>
							<option value="S108">MASSACHUSETTS VETERAN MEMORIAL CEMETERY/WINCHENDON, MA</option>
							<option value="S034">MASSACHUSETTS VETERANS' MEMORIAL CEMETERY, MA</option>
							<option value="N860">MEMPHIS NATIONAL CEMETERY, TN</option>
							<option value="S050">MIDDLE TENNESSEE STATE VETERANS CEMETERY, TN</option>
							<option value="N861">MILL SPRINGS NATIONAL CEMETERY, KY</option>
							<option value="S053">MINNESOTA STATE VETERANS CEMETERY, MN</option>
							<option value="N992">MIRAMAR NATIONAL CEMETERY, CA</option>
							<option value="S278">MISSISSIPPI STATE VETERANS MEMORIAL CEMETERY, MS</option>
							<option value="S104">MISSOURI STATE VETERANS CEMETERY/JACKSONVILLE, MO</option>
							<option value="S056">MISSOURI VETERANS CEMETERY / SPRINGFIELD, MO</option>
							<option value="S103">MISSOURI VETERANS CEMETERY AT BLOOMFIELD, MO</option>
							<option value="S057">MISSOURI VETERANS CEMETERY/HIGGINSVILLE, MO</option>
							<option value="N862">MOBILE NATIONAL CEMETERY, AL</option>
							<option value="S040">MONTANA STATE VETERANS CEMETERY, MT</option>
							<option value="N063">MOUND CEMETERY, WI</option>
							<option value="N863">MOUND CITY NATIONAL CEMETERY - IL, IL</option>
							<option value="N064">MOUND CITY, KS</option>
							<option value="N864">MOUNTAIN HOME NATIONAL CEMETERY, TN</option>
							<option value="N065">MT MORIAH SOLDIERS LOT, PA</option>
							<option value="N066">MT. MORIAH NAVAL PLOT, PA</option>
							<option value="Z028">MT. OLIVET, NA</option>
							<option value="N067">MT. PLEASANT CEMETERY, ME</option>
							<option value="N865">NASHVILLE NATIONAL CEMETERY, TN</option>
							<option value="N866">NATCHEZ NATIONAL CEMETERY, MS</option>
							<option value="N925">NATIONAL CEMETERY OF THE ALLEGHENIES, PA</option>
							<option value="N914">NATIONAL MEMORIAL CEMETERY OF ARIZONA, AZ</option>
							<option value="N899">NATIONAL MEMORIAL CEMETERY OF THE PACIFIC, HI</option>
							<option value="Z048">NAVAL HOSPITAL, NORFOLK VA, NA</option>
							<option value="S267">NEBRASKA VETERANS CEMETERY AT ALLIANCE, NE</option>
							<option value="N867">NEW ALBANY NATIONAL CEMETERY, IN</option>
							<option value="N868">NEW BERN NATIONAL CEMETERY, NC</option>
							<option value="S087">NEW HAMPSHIRE STATE CEMETERY, NH</option>
							<option value="S037">NEW JERSEY VETERANS MEMORIAL HOME CEMETERY, NJ</option>
							<option value="N077">NORTH ALTON CONFEDERATE CEMETERY, IL</option>
							<option value="S049">NORTH DAKOTA VETERANS CEMETERY, ND</option>
							<option value="S130">NORTHERN CALIFORNIA VETERANS CEMETERY AT REDDING, CA</option>
							<option value="S099">NORTHERN MAINE VETERANS CEMETERY, ME</option>
							<option value="S046">NORTHERN NEVADA VETERANS MEMORIAL CEMETERY, NV</option>
							<option value="S102">NORTHERN WISCONSIN VETERANS MEMORIAL CEMETERY, WI</option>
							<option value="S131">NORTHWEST LOUISIANA VETERANS CEMETERY, LA</option>
							<option value="Z029">OAK HILL, NA</option>
							<option value="Z030">OAK WOOD, NA</option>
							<option value="N068">OAKDALE CEMETERY, IA</option>
							<option value="M946">OFFUTT AFB CEMETERY, NE</option>
							<option value="N918">OHIO WESTERN RESERVE NATIONAL CEMETERY, OH</option>
							<option value="S016">OREGON TRAIL STATE VETERANS CEMETERY, WY</option>
							<option value="N819">PHILADELPHIA NATIONAL CEMETERY, PA</option>
							<option value="Z031">PLATISBURG BARRACKS, NA</option>
							<option value="N078">POINT LOOKOUT CONFEDERATE CEMETERY, MD</option>
							<option value="I953">POPLAR GROVE NATIONAL CEMETERY, VA</option>
							<option value="N870">PORT HUDSON NATIONAL CEMETERY, LA</option>
							<option value="Z032">POST OF SAN JUAN, NA</option>
							<option value="N900">PRESCOTT NATIONAL CEMETERY, AZ</option>
							<option value="Z033">PRESIDIO OF MONTERY, NA</option>
							<option value="N069">PROSPECT HILL CEMETERY, PA</option>
							<option value="N070">PROSPECT HILL CEMETERY, VT</option>
							<option value="N871">PUERTO RICO NATIONAL CEMETERY, PR</option>
							<option value="N872">QUANTICO NATIONAL CEMETERY, VA</option>
							<option value="N820">QUINCY NATIONAL CEMETERY, IL</option>
							<option value="N873">RALEIGH NATIONAL CEMETERY, NC</option>
							<option value="S013">RHODE ISLAND VETERAN MEMORIAL CEMETERY, RI</option>
							<option value="N874">RICHMOND NATIONAL CEMETERY, VA</option>
							<option value="S133">RIO GRANDE VALLEY STATE VETERANS CEMETERY, TX</option>
							<option value="N901">RIVERSIDE NATIONAL CEMETERY, CA</option>
							<option value="N079">ROCK ISLAND CONFEDERATE CEMETERY, IL</option>
							<option value="N821">ROCK ISLAND NATIONAL CEMETERY, IL</option>
							<option value="S005">ROCKY GAP VETERANS CEMETERY, MD</option>
							<option value="N902">ROSEBURG NATIONAL CEMETERY, OR</option>
							<option value="N921">SACRAMENTO VALLEY NATIONAL CEMETERY, CA</option>
							<option value="N875">SAINT AUGUSTINE NATIONAL CEMETERY, FL</option>
							<option value="S132">SAIPAN VETERANS CEMETERY - CNMI, MP</option>
							<option value="N876">SALISBURY NATIONAL CEMETERY, NC</option>
							<option value="N877">SAN ANTONIO NATIONAL CEMETERY, TX</option>
							<option value="N903">SAN FRANCISCO NATIONAL CEMETERY, CA</option>
							<option value="N913">SAN JOAQUIN VALLEY NATIONAL CEMETERY, CA</option>
							<option value="S085">SANDHILLS STATE VETERANS CEMETERY, NC</option>
							<option value="N904">SANTA FE NATIONAL CEMETERY, NM</option>
							<option value="N931">SARASOTA NATIONAL CEMETERY, FL</option>
							<option value="M947">SCHOFFIELD BARRACKS POST CEMETERY, NA</option>
							<option value="M209">SCHOFIELD BARRACKS POST CEMETERY, HI</option>
							<option value="N878">SEVEN PINES NATIONAL CEMETERY, VA</option>
							<option value="I950">SHILOH NATIONAL MILITARY PARK, TN</option>
							<option value="S401">SICANGU AKICITA OWICAHE VETERANS CEMETERY, SD</option>
							<option value="N905">SITKA NATIONAL CEMETERY, AK</option>
							<option value="A955">SOLDIERS HOME NATIONAL CEMETERY, NA</option>
							<option value="M203">SOLDIERS LOT BAXTER SPRINGS, KS</option>
							<option value="M204">SOLDIERS LOT MOUND CITY, KS</option>
							<option value="N924">SOUTH FLORIDA NATIONAL CEMETERY, FL</option>
							<option value="S098">SOUTHERN ARIZONA VETERANS MEMORIAL CEMETERY, AZ</option>
							<option value="S389">SOUTHERN MAINE VETERANS CEMETERY, ME</option>
							<option value="S045">SOUTHERN NEVADA VETERANS MEMORIAL CEMETERY, NV</option>
							<option value="S060">SOUTHERN WISCONSIN VETERAN MEMORIAL CEMETERY, WI</option>
							<option value="S186">SOUTHWEST VIRGINIA VETERANS CEMETERY, VA</option>
							<option value="S009">SPRING GROVE VETERANS CEMETERY, CT</option>
							<option value="N879">SPRINGFIELD NATIONAL CEMETERY, MO</option>
							<option value="Z034">ST. ELIZABETHS, NA</option>
							<option value="N880">STAUNTON NATIONAL CEMETERY, VA</option>
							<option value="I951">STONES RIVER NATL. BATTLEFIELD, TN</option>
							<option value="N919">TAHOMA NATIONAL CEMETERY, WA</option>
							<option value="S044">TENNESSEE STATE VETERANS CEMETERY, TN</option>
							<option value="S273">TEXAS STATE VETERANS CEMETERY AT ABILENE, TX</option>
							<option value="N822">TOGUS NATIONAL CEMETERY, ME</option>
							<option value="N080">UNION CONFEDERATE MONUMENT SITE, MO</option>
							<option value="M940">US MILITARY ACADEMY CEMETERY, NY</option>
							<option value="M940">US MILITARY ACADEMY, NY</option>
							<option value="M945">US NAVAL ACADEMY, MD</option>
							<option value="M205">US NAVAL MEDICAL CENTER, GU</option>
							<option value="A170">US SOLDIERS' & AIRMEN'S HOME NATIONAL CEMETERY, DC</option>
							<option value="S038">UTAH STATE VETERANS CEMETERY, UT</option>
							<option value="M942">VANCOUVER BARRACKS, WA</option>
							<option value="S027">VERMONT VETERANS HOME WAR MEMORIAL CEMETERY, VT</option>
							<option value="S399">VERMONT VETERANS MEMORIAL CEMETERY, VT</option>
							<option value="S097">VETERANS MEMORIAL CEMETERY OF WESTERN COLORADO, CO</option>
							<option value="I945">VICKSBURG NATIONAL MILITARY PARK, MS</option>
							<option value="S084">VIRGINIA VETERANS CEMETERY AT AMELIA, VA</option>
							<option value="N926">WASHINGTON CROSSING NATIONAL CEMETERY, PA</option>
							<option value="S390">WASHINGTON STATE VETERANS CEMETERY, WA</option>
							<option value="S048">WEST TENNESSEE VETERANS CEMETERY, TN</option>
							<option value="N912">WEST VIRGINIA NATIONAL CEMETERY, WV</option>
							<option value="S051">WESTERN CAROLINA STATE VETERAN CEMETERY, NC</option>
							<option value="S388">WESTERN MONTANA STATE VETERANS CEMETERY, MT</option>
							<option value="N907">WILLAMETTE NATIONAL CEMETERY, OR</option>
							<option value="N881">WILMINGTON NATIONAL CEMETERY, NC</option>
							<option value="N882">WINCHESTER NATIONAL CEMETERY, VA</option>
							<option value="N823">WOOD NATIONAL CEMETERY, WI</option>
							<option value="N071">WOODLAND CEMETERY, OH</option>
							<option value="Z035">WOODLAND, NA</option>
							<option value="N072">WOODLAWN CEMETERY, MA</option>
							<option value="N081">WOODLAWN MONUMENT SITE, IN</option>
							<option value="N824">WOODLAWN NATIONAL CEMETERY, NY</option>
							<option value="Z036">WOODMORE POST CEMETERY, NA</option>
							<option value="S305">YELLOWSTONE COUNTY VETERAN'S CEMETERY, MT</option>
							<option value="I954">YORKTOWN BATTLEFIELD, VA</option>
							<option value="S007">YOUNTVILLE VETERANS HOME CEMETERY, CA</option>
							<option value="N883">ZACHARY TAYLOR NATIONAL CEMETERY, KY</option>
						</select> 
				  </div>
				</div>
			  <div class="control-group">
			    <label class="control-label">Last Name</label>
				  <div class="controls">
						<select name="option-lname" title="search option" class="span2"> 
							<option selected value="0">begins with</option> 
							<option value="1">contains</option>
							<option value="2">exact match</option>
						</select>
						<input type="text" name="lname" class="span4">
						<span class="text-warning">(required)</span>
					</div>
				</div>
			  <div class="control-group">
			    <label class="control-label">First Name</label>
				  <div class="controls">
						<select name="option-fname" title="search option" class="span2"> 
							<option selected value="0">begins with</option> 
							<option value="1">contains</option>
							<option value="2">exact match</option>
						</select>
						<input type="text" name="fname" class="span4">
					</div>
				</div>
			  <div class="control-group">
			    <label class="control-label">Middle Name</label>
				  <div class="controls">
						<select name="option-mname" title="search option" class="span2"> 
							<option selected value="0">begins with</option> 
							<option value="1">contains</option>
							<option value="2">exact match</option>
						</select>
						<input type="text" name="mname" class="span4">
					</div>
				</div>
			  <div class="control-group">
			    <label class="control-label">Date of Birth</label>
				  <div class="controls">
						<select name="dobmonth" title="search option" class="span2"> 
							<option selected value="0"></option> 
							<option value="1">January</option>
							<option value="2">February</option>
							<option value="3">March</option>
						</select>
						<input type="text" name="dobyear" class="span2">
						<span class="text-warning">(Month + YYYY)</span>
					</div>
				</div>
			  <div class="control-group">
			    <label class="control-label">Date of Death</label>
				  <div class="controls">
						<select name="dodmonth" title="search option" class="span2"> 
							<option selected value="0"></option> 
							<option value="1">January</option>
							<option value="2">February</option>
							<option value="3">March</option>
						</select>
						<input type="text" name="dodyear" class="span2">
						<span class="text-warning">(Month + YYYY)</span>
					</div>
				</div>
				<div class="row" style="text-align: center">
					<input class="btn btn-primary" type="submit" name="submit" value="Search">
					<input class="btn" type="reset" value="Clear">
    	  </div>
		  </div>
		</form>
						
<!-- ********************** Informational Text about NGL ******************** -->
		<div class="container">
		
			<p>The database of burial information is updated each day.</p>
			<p>Search for burial locations of veterans and their family members in VA National Cemeteries, state veterans cemeteries, various other military and Department of Interior cemeteries, and for veterans buried in private cemeteries when the grave is marked with a government grave marker.</p>
			<p>The Nationwide Gravesite Locator includes burial records from many sources. These sources provide varied data; some searches may contain less information than others.  Information on veterans buried in private cemeteries was collected for the purpose of furnishing government grave markers, and we do not have information available for burials prior to 1997.</p>
			<p>Erroneous information can be corrected, but we are unable to add to the information contained in the existing record.</p>
			<p>If your search returns incorrect information about a veteran or family member buried in a national cemetery, please contact the cemetery directly to discuss your findings.</p>
			<p>To report incorrect information about a veteran buried in a private cemetery, click on "Contact Us" at the top of this page.  Names cannot be added to the listing if a government grave marker was not furnished for the grave, or if the existing government grave marker was furnished prior to 1997.</p>
			<p>For more complete information concerning individual records, we suggest you contact the cemetery or local officials.</p>

			<hr />

			<p>The <a href="http://www.arlingtoncemetery.mil/GravesiteLocator/GravesiteLocator.aspx" title="Arlington National Cemetery" target="_blank"> Arlington National Cemetery</a> provides information on service members buried there. The <a href="http://www.abmc.gov" title="American Battle Monuments Commission" target="_blank"> American Battle Monuments Commission</a> provides information on service members buried in overseas cemeteries.</p>
			<p>If you cannot locate the person you are searching for, please provide the following information on each individual:</p>
			<ul>
				<li>Full name, including any alternate spellings</li>
				<li>Date and place of birth</li>
				<li>Date and place of death</li>
				<li>State from which the individual entered active duty</li>
				<li>Military service branch</li>
			</ul>
			<p>Most requests take approximately four weeks for a reply. Be sure to include your return mailing address, phone number or Internet e-mail address with your request and send it to:
			<ul style="list-style-type:none">
				<li>U.S. Department of Veterans Affairs</li>
				<li>National Cemetery Administration (43A1)</li>
				<li>Burial Location Request</li><li>810 Vermont Ave., NW</li>
				<li>Washington, DC  20420</li>
			</ul>

		</div>

		<!-- New HTML5 tag: footer -->
		<div class="container">
			<hr />
			<footer>
  			<p>Copyright (c) 2013 by Chuck Sylvester</p>
			</footer>
		</div>
		
  </body>
</html>