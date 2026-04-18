
<?php
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
			
	$myServer 	= "localhost";
	$myUser 	= "zsflszw1_jitakad";
	$myPass 	= "6tGE7qcWhamXUuNbr5xC";
	$myDB 		= "zsflszw1_jitakad"; 		
			
	$con= mysqli_connect($myServer,$myUser,$myPass,$myDB) or die("Error: " . mysqli_error($con));
	mysqli_query($con, "SET NAMES 'utf8' "); 

	if ($con->connect_error) {
    	die("Connection failed: " . $con->connect_error);
	}	 
    $sql_dashboard = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = 1 GROUP BY phamacy_confirmpill.pill_id";
    $query_dashboard = mysqli_query($con,$sql_dashboard);
    while($row_dashboard = mysqli_fetch_array($query_dashboard)){
       @$pill_name .= '"'.$row_dashboard['pill_name'].'",';
       $sql_pill_num = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = 1 AND phamacy_confirmpill.pill_id = '".$row_dashboard['pill_id']."'";
       $query_pill_num = mysqli_query($con,$sql_pill_num);
       $num_pill = mysqli_num_rows($query_pill_num);
       @$pill_num .= ''.$num_pill.',';
    }
    for($i = 0;$i <= 14;$i++){
        $date = date('Y-m-d', strtotime("-$i day"));
        @$date_dash .= '"'.$date.'",';
        $sql_pill_sales = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = 1 AND phamacy_confirmpill.time_confirmpill_upd LIKE '%".$date."%'";
        $query_pill_sales = mysqli_query($con,$sql_pill_sales);
        $num_pill_sales = mysqli_num_rows($query_pill_sales);
        @$line_saled .= ''.$num_pill_sales.',';
        $sql_pill_besales = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = '' AND phamacy_confirmpill.time_confirmpill_upd LIKE '%".$date."%'";
        $query_pill_besales = mysqli_query($con,$sql_pill_besales);
        $num_pill_besales = mysqli_num_rows($query_pill_besales);
        @$line_besales .= ''.$num_pill_besales.',';
    }
?>

