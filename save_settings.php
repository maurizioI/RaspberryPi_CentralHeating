<?php
// Settings

include("config.php");

if ($_POST["boost_time"] != "")
	file_put_contents("config/boostTime", intval($_POST["boost_time"]));

if ($_POST["boost_temp"] != "")
	file_put_contents("config/boostTemp", intval($_POST["boost_temp"]));

if ($_POST["off_temp"] != "")
	file_put_contents("config/offTemp", intval($_POST["off_temp"]));
	
if ($_POST["hysteresis"] != "")
	file_put_contents("config/hysteresis", floatval($_POST["hysteresis"]));

if (isset($_POST["switch_mode"])) {
	if ($_POST["switch_mode"] == "opt_nominal") {
		echo "  opt_nominal  ";
		file_put_contents("config/switch_mode", "nominal");
	} else {
		echo "   opt_percepita";
		file_put_contents("config/switch_mode", "percepita");
	}
}

if (isset($_POST["humidity"]))
	file_put_contents("config/show_humidity", " ");
else
	unlink("config/show_humidity");

if (isset($_POST["percepita"]))
	file_put_contents("config/show_percepita", " ");
else
	unlink("config/show_percepita");

if (isset($_POST["switch_prog"])) {
	if ($_POST["switch_prog"] == "opt_weekly") {
		echo "  opt_weekly  ";
		file_put_contents("config/prog", "weekly");
	} else {
		echo "   opt_holidays";
		file_put_contents("config/prog", "holidays");
	}
}

if (isset($_POST["emoncms_address"])) {
	if ($_POST["emoncms_address"] != "")
		file_put_contents("config/emoncms_address", $_POST["emoncms_address"]);
}

if (isset($_POST["emon_read_apikey"])) {
	if ($_POST["emon_read_apikey"] != "")
		file_put_contents("config/emon_read_apikey", $_POST["emon_read_apikey"]);
}

if (isset($_POST["emon_write_apikey"])) {
	if ($_POST["emon_write_apikey"] != "")
		file_put_contents("config/emon_write_apikey", $_POST["emon_write_apikey"]);
}

if (isset($_POST["emon_temperature_feed_ID"])) {
	if ($_POST["emon_temperature_feed_ID"] != "")
		file_put_contents("config/emon_temperature_feed_ID", intval($_POST["emon_temperature_feed_ID"]));
}

if (isset($_POST["emon_humidity_feed_ID"])) {
	if ($_POST["emon_humidity_feed_ID"] != "")
		file_put_contents("config/emon_humidity_feed_ID", intval($_POST["emon_humidity_feed_ID"]));
}

if (isset($_POST["emon_hindex_feed_ID"])) {
	if ($_POST["emon_hindex_feed_ID"] != "")
		file_put_contents("config/emon_hindex_feed_ID", intval($_POST["emon_hindex_feed_ID"]));
}

if (isset($_POST["emon_boiler_feed_ID"])) {
	if ($_POST["emon_boiler_feed_ID"] != "")
		file_put_contents("config/emon_boiler_feed_ID", intval($_POST["emon_boiler_feed_ID"]));
}

foreach ($_POST as $key => $value) {
	echo '<p>'.$key.'</p>';
	foreach($value as $k => $v) {
	echo '<p>'.$k.'</p>';
	echo '<p>'.$v.'</p>';
	echo '<hr />';
	}
}
?>
