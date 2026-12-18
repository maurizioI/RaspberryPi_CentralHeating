<?php
// toggle.php
// When schedule is being updated this will enable or disable heating in one of the given 30 min timeslots

include("config.php");

if (!is_numeric($_GET['day']) OR !is_numeric($_GET['hour']) OR !is_numeric($_GET['min']) OR !is_numeric($_GET['temp']))
  die("Error");


$file = "schedule/" . $prog . "/" . $_GET['day'] . "-" . $_GET['hour'] . "-" . $_GET['min'];

if ($_GET['temp'] == $OffTemp) {
	// the file will be removed, if exists
	if (file_exists($file))	unlink($file);
} else {
	file_put_contents($file, $_GET['temp']);
}

header("location: index.php");


?>
