<?php
	// manager.php
	// Called every minuite via cron. Performs the logic to decide if heating should be turned on or off

	chdir(dirname(__FILE__));

	include("functions.php");

	// temp = $data[0], humidity = $data[1], hindex = $data[2], status = $data[3], mode = $data[4]
	$data = getAll();
	
	// stato del relè letto dallo Shelly: true / false, null se non raggiungibile
	if ($data[3] === null) {
		file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE: Shelly caldaia non raggiungibile, nessuna azione\n", FILE_APPEND);
		exit();
	}
	$heatingActive = $data[3];

	// Thermostat Status
	if (isThermostatActive()) $status = true;
	else 	$status = false;

	// Boost
	$boostExit = "cancelled";
	if(isBoostActive()) {
		$heatingBoost = true;
		if(getBoostRemaining() <= 0) {
			file_put_contents($logFile, date("d/m/y @ H:i") . " Modalità Manuale Finita\n", FILE_APPEND);
			$boostExit = "expired";
			unlink("schedule/boost");
			$heatingBoost = false;
		}

	}
	else {
		$heatingBoost = false;
	}


	// Timer
	//$now = date("N")-1 . "-" . date("G") . "-" . floor(date("i")/30)*30;
	$now = now($prog);
	
	$tempFromSchedule = 0;
	if(file_exists("schedule/" . $prog . "/" . $now)) {
		$tempFromSchedule = intval(file_get_contents("schedule/" . $prog . "/" . $now));		
		$heating = true;
	}
	else {
		$tempFromSchedule = $OffTemp;
		$heating = false;
	}


	// Weather
	// check if nominal or perceived temp
	if ($temp_to_use == "nominal")
		$tempNow = floatval($data[0]);
	else
		$tempNow = floatval($data[2]);

	if ($heatingActive) $weatherCold = true;
	else $weatherCold = false;

	if($tempNow < ($tempFromSchedule - $hysteresis) ) {
		$weatherCold = true;
	}
	else if ($tempNow > ($tempFromSchedule + $hysteresis)) {
		$weatherCold = false;
	}

	// Logic
	if(intval($data[4]) == 1) {
		// emergency mode set on arduino
		file_put_contents($logFile, date("d/m/y @ H:i") . " Modalità emergenza ON\n", FILE_APPEND);
		exit();
	}

	if(!$status) {
		// MODE: OFF
		if($heatingActive) {
			switchHeatingOff();
			file_put_contents($logFile, date("d/m/y @ H:i") . " Termostato Off\n", FILE_APPEND);
		}
		exit();
	}
	if($heatingBoost) {
		// MODE: MANUAL (boost)
		if(!$heatingActive) {
			if($tempNow < $boostTemp) { 
				switchHeatingOn();
				file_put_contents($logFile, date("d/m/y @ H:i") . " Riscaldamento On (Modalità Manuale)\n", FILE_APPEND);
			}
		} else if ($heatingActive) {
			if($tempNow > $boostTemp) { 
				switchHeatingOff();
				file_put_contents($logFile, date("d/m/y @ H:i") . " Riscaldamento OFF (Modalità Manuale, temp attuale $tempNow C)\n", FILE_APPEND);
			}
		}
		exit();
	}
	if($heating && $weatherCold) {
		// MODE: AUTO --> switch on due to clock and temp
		if(!$heatingActive) {
			switchHeatingOn();
			file_put_contents($logFile, date("d/m/y @ H:i") . " Riscaldamento On (Orologio attivo + temp attuale $tempNow C)\n", FILE_APPEND);
		}
		exit();
	}
	if(!$heating) {
		// MODE: AUTO --> switch off due to clock
		if($heatingActive) {
			switchHeatingOff();
			file_put_contents($logFile, date("d/m/y @ H:i") . " Riscaldamento Off (Orologio inattivo)\n", FILE_APPEND);
		}
		exit();
	}	
	if(!$weatherCold && $heating) {
		// MODE: AUTO --> switch off due to high temp
		if($heatingActive) {
			switchHeatingOff();
			file_put_contents($logFile, date("d/m/y @ H:i") . " Riscaldamento Off (Temp attuale $tempNow C)\n", FILE_APPEND);
		}
		exit();
	}
	if(!$heatingBoost) { // not sure if this ever gets triggered?
		if($heatingActive) {
			switchHeatingOff();
			file_put_contents($logFile, date("d/m/y @ H:i") . " Riscaldamento Off (Manuale $boostExit)\n", FILE_APPEND);
		}
		exit();
	}

	file_put_contents($logFile, date("d/m/y @ H:i") . "ERROR: We shouldn't get here!... heatingboost=$heatingBoost / heatingActive=$heatingActive /  weatherCold=$weatherCold / heating=$heating ", FILE_APPEND);


?>
