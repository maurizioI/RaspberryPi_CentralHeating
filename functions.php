<?php

// functions.php
// Bulk of code and functions used throughout the system
// Le temperature arrivano da emoncms (getAll), la caldaia e' comandata dallo Shelly (shellyRpc).


require("config.php");


// Enable debugging
error_reporting(E_ALL);
ini_set('display_errors', true);

function getExtTemp() {
	global $WeatherAPIKey;
	global $WeatherCityID;
	$url = "http://api.openweathermap.org/data/2.5/weather?id=" . $WeatherCityID . "&appid=" . $WeatherAPIKey . "&units=metric";
	$str = file_get_contents($url);
	if ($str == false) {
		$temp = "Non disponibile";
	} else {
		$json = json_decode($str, true); // decode the JSON into an associative array
		$temp = $json['main']['temp'];
	}
	
	//echo '<pre>' . print_r($json, true) . '</pre>';
	return $temp;
}

function isBoostActive() {
	if (file_exists("schedule/boost"))
		return true;
	else
		return false;
}


function getNextChange($schedule) {
	// schedule can be: weekly or holidays
	
	if (!isThermostatActive()) return "Non Disponibile";

	if (isBoostActive())
		return "Fine manuale " . getBoostRemaining() . " min";
	
	$dowMap = array('Lun', 'Mar', 'Mer', 'Gio', 'Ven', 'Sab', 'Dom');	
		
	$now = date("N")-1 . "-" . date("G") . "-" . floor(date("i")/30)*30;
	if(file_exists("schedule/" . $now)) $timer_status = true;	
	else $timer_status = false;

	// Start from current point to end of week
	$minskip = date("i");
	$hourskip = date("G");
	$dayskip = date("N")-1;
	//echo "skip: ". $dayskip . "-" . $hourskip . "-" . $minskip , "\r\n";
	for ($day = 0; $day < 7; $day++)
		for ($hour = 0; $hour <= 23; $hour++)
			for ($min = 0; $min <= 60; $min=$min+30)
				if ($day >= $dayskip && $hour >= $hourskip && $min >= $minskip){ 
					$minskip=0;
					$hourskip=0;
					$dayskip=0;
					if($min==60) {
						$hour = $hour+1;
						$min = 0;
					}
					$file = "schedule/" . $schedule . "/" . $day . "-" . $hour . "-" . $min;
					//echo $file , "\n";
					if ($timer_status) {
						if (!file_exists($file)) {
							if ($min==0) $min="00";
							return "Off alle $hour:$min";
							}
					}
					else {
						if (file_exists($file)) {
							if ($min==0) $min="00";
							return "On alle $hour:$min";
							}
					}
				}

	// Start from beginning of week to current point
	$minskip = date("i");
	$hourskip = date("G");
	$dayskip = date("N")-1;
	for ($day = 0; $day < 7; $day++)
		for ($hour = 0; $hour <= 23; $hour++)
			for ($min = 0; $min <= 30; $min=$min+30)
				if ($day <= $dayskip && $hour <= $hourskip && $min <= $minskip) {
					$minskip=0;
					$hourskip=0;
					$dayskip=0;
					if($min==60) {
						$hour = $hour+1;
						$min = 0;
					}
					$file = "schedule/" . $schedule . "/" . $day . "-" . $hour . "-" . $min;
					//echo $file . "\n";
					if ($timer_status) {
						if (!file_exists($file)) {
							if ($min==0) $min="00";
							return "Off alle $hour:$min (" . $dowMap[$day] . ")";
						}
					}
					else {
						if (file_exists($file)) {
							if ($min==0) $min="00";
							return "On alle $hour:$min (" . $dowMap[$day] . ")";
						}
					}
				}
	// if no match
	return "Non disponibile";
}

// Chiamata RPC allo Shelly (Gen2+): POST JSON-RPC su http://<shelly>/rpc
// Ritorna l'array "result" della risposta, oppure null se lo Shelly non risponde o risponde con un errore
function shellyRpc($method, $params = array()) {
	global $shelly_address, $shelly_user, $shelly_password, $shelly_timeout, $logFile;

	if (!function_exists("curl_init")) {
		file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE: manca l'estensione php-curl, impossibile comandare lo Shelly\n", FILE_APPEND);
		return null;
	}

	$body = json_encode(array("id" => 1, "method" => $method, "params" => (object)$params));

	$ch = curl_init("http://" . $shelly_address . "/rpc");
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $shelly_timeout);
	curl_setopt($ch, CURLOPT_TIMEOUT, $shelly_timeout);
	if ($shelly_password != "") {
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_DIGEST);
		curl_setopt($ch, CURLOPT_USERPWD, $shelly_user . ":" . $shelly_password);
	}
	$raw = curl_exec($ch);
	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$curlError = curl_error($ch);
	curl_close($ch);

	if ($raw === false || $httpCode != 200) {
		file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE Shelly $method: HTTP $httpCode $curlError\n", FILE_APPEND);
		return null;
	}
	$json = json_decode($raw, true);
	if (!is_array($json) || isset($json["error"]) || !isset($json["result"])) {
		file_put_contents($logFile, date("d/m/y @ H:i") . " ERRORE Shelly $method: risposta non valida: $raw\n", FILE_APPEND);
		return null;
	}
	return $json["result"];
}

// Stato del relè caldaia: true = acceso, false = spento, null = Shelly non raggiungibile
function isHeatingActive() {
	global $shelly_switch_id;
	$result = shellyRpc("Switch.GetStatus", array("id" => $shelly_switch_id));
	if ($result === null || !isset($result["output"])) return null;
	return ($result["output"] === true);
}

function getHeatingStatus($status) {
	if ($status === null)
		return "Non disponibile";
	else if ($status)
		return "On";
	else
		return "Off";
}

function getHeatingColor($status) {
	if ($status === null)
		return "label-danger";
	else if ($status)
		return "label-warning";
	else
		return "label-default";
}

function getBoostStatus() {
	if (isBoostActive())
		return "Attivo";
	else
		return "Non Attivo";
}

function getBoostColor() {
	if (isBoostActive())
		return "label-warning";
	else
		return "label-default";
}

function getBoostRemaining() {
	if (file_exists("schedule/boost")) {
		$startTime = file_get_contents("schedule/boost");
		$now = date("U");
		$runtime = $now - $startTime;
		global $boostTime;
		$boostTime = $boostTime*60;
		$result = ($boostTime - $runtime)/60;
		return round($result);
	}
	else
		return 0;
}

function getTempCold() {
	$temp = file_get_contents("schedule/tempCold");
	return $temp;
}

function getTargetTemp() {
	$temp = file_get_contents("schedule/tempCold");
	return $temp;
}

function getColor($temp) {
	switch ($temp) {
		case 21:
			$color = "label-21";
			break;
		case 20:
			$color = "label-success";
			break;
		case 19:
			$color = "label-warning";
			break;
		case 18:
			$color = "label-primary";
			break;
		case "OFF":
			$color = "label-info";
			break;
		default:
			$color = "label-danger";
			break;
	}
	return $color;
}

function isThermostatActive() {
	if (file_exists("schedule/status"))
		return true;
	else
		return false;
}

// Accende il relè caldaia. Ritorna true se lo Shelly ha eseguito il comando
function switchHeatingOn() {
	global $shelly_switch_id;
	return shellyRpc("Switch.Set", array("id" => $shelly_switch_id, "on" => true)) !== null;
}

// Spegne il relè caldaia. Ritorna true se lo Shelly ha eseguito il comando
function switchHeatingOff() {
	global $shelly_switch_id;
	return shellyRpc("Switch.Set", array("id" => $shelly_switch_id, "on" => false)) !== null;
}

function getAll() {
	global $URL_GET_ALL, $context;
	// temp = $data[0], humidity = $data[1], hindex = $data[2], status = $data[3]
	// Valori da emoncms: float se validi, "Non disponibile" se emoncms non risponde o il feed e' vuoto
	$data = ["Non disponibile", "Non disponibile", "Non disponibile"];
	$rawdata = @file_get_contents($URL_GET_ALL, false, $context);
	if ($rawdata !== false) {
		$values = json_decode($rawdata, true);	// es. [21.3,60.1,21.0]
		if (is_array($values))
			for ($i = 0; $i < 3; $i++)
				if (isset($values[$i]) && is_numeric($values[$i]))
					$data[$i] = floatval($values[$i]);
	}
	$data[3] = isHeatingActive();	// true = acceso, false = spento, null = Shelly non raggiungibile
	return $data;
}

function isHoliday($holidays_file, $context) {
	$today = date("Y") . "-" . date("m") . "-" . date("d");				// yyyy-mm-dd
	//$today = date("m") . "-" . date("d");				// mm-dd
	$holidays = file_get_contents($holidays_file, false, $context);
	$split = explode(",", $holidays);
	if (in_array($today,$split)) return true;	// festivo
	else return false;
}

function isPreHoliday($holidays_file, $context) {
	// controllo se domani è nella lista
	$holidays = file_get_contents($holidays_file, false, $context);
	$split = explode(",", $holidays);
	$datetime = new DateTime('tomorrow');
	$tomorrow = $datetime->format('YY-mm-DD');		// yyyy-mm-dd
	if (in_array($tomorrow,$split)) return true;
	else return false;
}

function now($schedule) {
	if ($schedule == "weekly")
		$now = date("N")-1 . "-" . date("G") . "-" . floor(date("i")/30)*30;
	else {
		// 0 - feriale, 1 - prefestivo, 2 - festivo
		$weekday = date("N");
		if ($weekday == 7)
			// Domenica
			$day = 2;
		else if ($weekday == 6)
			// Sabato
			$day = 1;
		else {
			// Giorno infrasettimanale - cercare nella lista dei giorni di festa
			// Cerca nelle ferie
			global $HOLIDAYS_ITA, $MY_HOLIDAYS, $context;
			
			if (isHoliday($MY_HOLIDAYS, $context) == true) $day = 2;	// ferie
			else {
				// non è un giorno di ferie, cerco nelle festività nazionali
				if (isHoliday($HOLIDAYS_ITA, $context) == true) $day = 2;	// festivo
				else {
					// non è festivo, controllo se è prefestivo
					if (isPreHoliday($HOLIDAYS_ITA, $context) == true) $day = 1;	// pre-festivo
					else $day = 0;	//feriale
				}
			}
		}
		$now = $day . "-" . date("G") . "-" . floor(date("i")/30)*30;
	}
	
	return $now;
}

function getHolidays($holidays_file) {
	//read holidays already saved
	global $context;
	$holidays = file_get_contents($holidays_file, false, $context);
	return $holidays;
	
}

?>
