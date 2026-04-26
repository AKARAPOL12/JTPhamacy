
<?php
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
	date_default_timezone_set('UTC');
			
	$myServer 	= "localhost";
	$myUser 	= "zupglszw_phamacy";
	$myPass 	= "z2HsQcUEaQXGvwZYnWrh";
	$myDB 		= "zupglszw_phamacy"; 		
	// $myServer 	= "localhost";
	// $myUser 	= "root";
	// $myPass 	= "";
	// $myDB 		= "phamacy_db"; 		
			
	$con= mysqli_connect($myServer,$myUser,$myPass,$myDB) or die("Error: " . mysqli_error($con));
	mysqli_query($con, "SET NAMES 'utf8' "); 

	if ($con->connect_error) {
    	die("Connection failed: " . $conn->connect_error);
	}	 
 
?>

