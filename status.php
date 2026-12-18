<?php
// status.php
// Set the Thermostat status. If OFF, then everything will be off

	include("functions.php");

	if(isThermostatActive()) {
		unlink("schedule/status");
		file_put_contents($logFile, date("d/m/y @ H:i") . " Termostato OFF\n", FILE_APPEND);
		switchHeatingOff();
		//disable also manual mode, if enabled
		if(isBoostActive()) {
			unlink("schedule/boost");
			file_put_contents($logFile, date("d/m/y @ H:i") . " Modalità Manuale Disattivata\n", FILE_APPEND);
		}
	}
	else {
		file_put_contents("schedule/status", date("U"));
		file_put_contents($logFile, date("d/m/y @ H:i") . " Termostato ON\n", FILE_APPEND);
		shell_exec('php manager.php');
	}

	header("Location: /heating/index.php");



?>
