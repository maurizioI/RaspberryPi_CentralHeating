<?php
	// boost.php
	// Activate or cancel the heating boost feature

	include("functions.php");

	if(isBoostActive()) {
		unlink("schedule/boost");
		file_put_contents($logFile, date("d/m/y @ H:i") . " Modalità Manuale Disattivata\n", FILE_APPEND);
		//file_put_contents($gpioFile, $gpioOff);
		// instead of switch off, run the manager in order to follow the schedule
		//shell_exec('php manager.php');
		switchHeatingOff();
	}
	else {
		file_put_contents("schedule/boost", date("U"));
		file_put_contents($logFile, date("d/m/y @ H:i") . " Modalità Manuale Attivata\n", FILE_APPEND);
		switchHeatingOn();
	}

	header("Location: /heating/index.php");

?>
