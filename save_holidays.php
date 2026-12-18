<?php 
	require("config.php");
	if (isset($_GET['myHolidays'])) {
   		$myHolidays = $_GET['myHolidays'];
   		$file = fopen($MY_HOLIDAYS,"w");
   		echo fwrite($file,$myHolidays);
   		fclose($file);
   	}
   	
	if (isset($_GET['holidays_ita'])) {
   		$holidays_ita = $_GET['holidays_ita'];
   		$file = fopen($HOLIDAYS_ITA,"w");
   		echo fwrite($file,$holidays_ita);
   		fclose($file);
   	}
?>
