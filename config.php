<?php

// How many mins we want to boost feature to run for
//$boostTime = 60;
$boostTime = intval(file_get_contents("config/boostTime"));

// Max temperature for boost feature
//$boostTemp = 25;
$boostTemp = intval(file_get_contents("config/boostTemp"));

// API key for open wheater map
$WeatherAPIKey = "9752b0621f60200b862579593a99424f";

// The City id of Celenza Valfortore
$WeatherCityID = "3179212";

// Location of log file
$logFile ="schedule/log";

// GPIO pin that controls central heating. If you change this, also update /etc/rc.local
//$gpioFile = "/sys/class/gpio/gpio4/value";
//$gpioFile = "/var/www/html/heating/schedule/gpio_file.txt";

// Shelly 1 Mini Gen4 che comanda la caldaia (API RPC locali, Gen2+)
// Indirizzo: file config/shelly_address (es. 192.168.5.21), altrimenti il valore di default qui sotto
$shelly_address = file_exists("config/shelly_address") ? trim(file_get_contents("config/shelly_address")) : "192.168.5.21";
// Utente per l'autenticazione digest dello Shelly: e' sempre "admin"
$shelly_user = "admin";
// Password: file config/shelly_password (non versionato). Se il file non c'e', niente autenticazione
$shelly_password = file_exists("config/shelly_password") ? trim(file_get_contents("config/shelly_password")) : "";
// Canale del relè (lo Shelly 1 Mini ne ha uno solo: 0)
$shelly_switch_id = 0;
// Timeout delle chiamate allo Shelly, in secondi
$shelly_timeout = 5;

// OFF temperature
//$OffTemp = 10;
$OffTemp = intval(file_get_contents("config/offTemp"));

// Hysteresis
$hysteresis = floatval(file_get_contents("config/hysteresis"));

// Temperatura da usare per attivare / disattivare il riscaldamento
$temp_to_use = file_get_contents("config/switch_mode");

// Tipo di programmazione: weekly o holidays
$prog = file_get_contents("config/prog");

// file con la stringa JSON delle vacanze
//$FILE_HOLIDAYS_ITA = "schedule/holidays_ita";

// file con le festività nel formato yyyy-mm-dd
$HOLIDAYS_ITA = "schedule/holidays_ita.txt";

// file con le ferie nel formato yyyy-mm-dd
$MY_HOLIDAYS = "schedule/my_holidays.txt";

// Contex for http request to Arduino
$context = stream_context_create(array('http'=>array('protocol_version'=>'1.1')));

//emoncms read api key
$emon_read_apikey = file_get_contents("config/emon_read_apikey");

//emoncms read and write api key
$emon_write_apikey = file_get_contents("config/emon_write_apikey");

// Emoncms address
$emoncms_address = file_get_contents("config/emoncms_address");

// emoncmcs IDs

if (file_exists("config/emon_temperature_feed_ID")) {
	$emon_temperature_feed_ID = intval(file_get_contents("config/emon_temperature_feed_ID"));
} else {
	$emon_temperature_feed_ID = 0;
}

if (file_exists("config/emon_humidity_feed_ID")) {
	$emon_humidity_feed_ID = intval(file_get_contents("config/emon_humidity_feed_ID"));
} else {
	$emon_humidity_feed_ID = 0;
}

if (file_exists("config/emon_hindex_feed_ID")) {
	$emon_hindex_feed_ID = intval(file_get_contents("config/emon_hindex_feed_ID"));
} else {
	$emon_hindex_feed_ID = 0;
}

// URL get heating status (vecchio dispositivo, sostituito dallo Shelly)
//$URL_GET_STATUS = 'http://192.168.5.20/password/get_status';

// URL get temperature
//$URL_GET_TEMP = 'http://192.168.5.20/password/get_hindex';
$URL_GET_TEMP = 'http://' . $emoncms_address . '/emoncms/feed/fetch.json?ids=' .$emon_temperature_feed_ID. '&apikey=' .$emon_read_apikey;

$URL_GET_HUMIDITY = 'http://' . $emoncms_address . '/emoncms/feed/fetch.json?ids=' .$emon_humidity_feed_ID. '&apikey=' .$emon_read_apikey;

$URL_GET_HINDEX = 'http://' . $emoncms_address . '/emoncms/feed/fetch.json?ids=' .$emon_hindex_feed_ID. '&apikey=' .$emon_read_apikey;

// URL switch on/off heating (vecchio dispositivo, sostituito dallo Shelly)
//$URL_SWITCH_ON = 'http://192.168.5.20/password/on';
//$URL_SWITCH_OFF = 'http://192.168.5.20/password/off';

// URL get all
//$URL_GET_ALL = 'http://192.168.5.20/password/get_all';



//if (file_exists("config/emon_boiler_feed_ID")) {
//	$emon_boiler_feed_ID = intval(file_get_contents("config/emon_boiler_feed_ID"));
//} else {
//	$emon_boiler_feed_ID = 0;
//}

// URL get all: IDs of temperature, humidity, hindex, boiler
$URL_GET_ALL = 'http://' . $emoncms_address . '/emoncms/feed/fetch.json?ids=' .$emon_temperature_feed_ID. ',' .$emon_humidity_feed_ID. ',' .$emon_hindex_feed_ID. '&apikey=' .$emon_read_apikey;

//$URL_GET_ALL = "fake/get_all";
?>
