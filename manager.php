<?php
	// manager.php
	// Called every minuite via cron. Performs the logic to decide if heating should be turned on or off

	chdir(dirname(__FILE__));

	include("functions.php");

	// Comandi alla caldaia: il messaggio va nel log solo se lo Shelly ha eseguito il comando
	function heatingOn($msg) {
		global $logFile;
		if (switchHeatingOn())
			file_put_contents($logFile, date("d/m/y @ H:i") . $msg, FILE_APPEND);
		else
			file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE: accensione non riuscita -" . $msg, FILE_APPEND);
	}

	function heatingOff($msg) {
		global $logFile;
		if (switchHeatingOff())
			file_put_contents($logFile, date("d/m/y @ H:i") . $msg, FILE_APPEND);
		else
			file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE: spegnimento non riuscito -" . $msg, FILE_APPEND);
	}

	// temp = $data[0], humidity = $data[1], hindex = $data[2], status = $data[3]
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
		$tempNow = $data[0];
	else
		$tempNow = $data[2];
	// temperatura valida solo se emoncms ha risposto con un numero
	$tempValid = is_float($tempNow);
	if (!$tempValid) $tempNow = 0;

	if ($heatingActive) $weatherCold = true;
	else $weatherCold = false;

	if($tempNow < ($tempFromSchedule - $hysteresis) ) {
		$weatherCold = true;
	}
	else if ($tempNow > ($tempFromSchedule + $hysteresis)) {
		$weatherCold = false;
	}

	// Logic

	if(!$status) {
		// MODE: OFF
		if($heatingActive) {
			heatingOff(" Termostato Off\n");
		}
		exit();
	}
	if(!$tempValid) {
		// temperatura non disponibile (emoncms giu' o feed vuoto): nessuna azione
		file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE: temperatura non disponibile, nessuna azione\n", FILE_APPEND);
		exit();
	}
	if($heatingBoost) {
		// MODE: MANUAL (boost)
		if(!$heatingActive) {
			if($tempNow < $boostTemp) { 
				heatingOn(" Riscaldamento On (Modalità Manuale)\n");
			}
		} else if ($heatingActive) {
			if($tempNow > $boostTemp) { 
				heatingOff(" Riscaldamento OFF (Modalità Manuale, temp attuale $tempNow C)\n");
			}
		}
		exit();
	}
	if($heating && $weatherCold) {
		// MODE: AUTO --> switch on due to clock and temp
		if(!$heatingActive) {
			heatingOn(" Riscaldamento On (Orologio attivo + temp attuale $tempNow C)\n");
		}
		exit();
	}
	if(!$heating) {
		// MODE: AUTO --> switch off due to clock
		if($heatingActive) {
			heatingOff(" Riscaldamento Off (Orologio inattivo)\n");
		}
		exit();
	}	
	if(!$weatherCold && $heating) {
		// MODE: AUTO --> switch off due to high temp
		if($heatingActive) {
			heatingOff(" Riscaldamento Off (Temp attuale $tempNow C)\n");
		}
		exit();
	}
	if(!$heatingBoost) { // not sure if this ever gets triggered?
		if($heatingActive) {
			heatingOff(" Riscaldamento Off (Manuale $boostExit)\n");
		}
		exit();
	}

	file_put_contents($logFile, date("d/m/y @ H:i") . "ERROR: We shouldn't get here!... heatingboost=$heatingBoost / heatingActive=$heatingActive /  weatherCold=$weatherCold / heating=$heating ", FILE_APPEND);


?>
