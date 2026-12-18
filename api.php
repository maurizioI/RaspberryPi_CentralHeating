<?php

// API service: telegram bot will use this as API service
// key (password) not required up to now
// Response protocol: [success,fail,already_set] for set, or [on,off] for get
// provided API:
//      set_status: switch thermostat on or off
//      allowed values: [on,off]
//      get_status: return thrmostat status
//      returned values: [on,off]
//      set_boost: switch boost mode on or off
//      allowed values: [on,off]
//      get_boost: return boost status
//      returned values: [on,off]


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("functions.php");

$logFile = "log/api.log";

if (isset($_GET["set_status"])) {
        file_put_contents($logFile, date("d/m/y @ H:i") . " set_status: " . $_GET["set_status"] . "\n", FILE_APPEND);
        if ($_GET["set_status"] == "off") {
                if(isThermostatActive()) {
                        shell_exec('php status.php');
                        echo "success";
                } else echo "already_set";
        } else if ($_GET["set_status"] == "on") {
                if(!isThermostatActive()) {
                        shell_exec('php status.php');
                        echo "success";
                } else echo "already_set";
        }
        else echo "fail";
} else if (isset($_GET["get_status"])) {
        file_put_contents($logFile, date("d/m/y @ H:i") . " get_status\n", FILE_APPEND);
        if(isThermostatActive()) echo "on";
        else echo "off";
        }
else if (isset($_GET["set_boost"])) {
        file_put_contents($logFile, date("d/m/y @ H:i") . " set_boost: " . $_GET["set_boost"] . "\n", FILE_APPEND);
        if(!isThermostatActive()) {
                echo "fail";
                exit();
        }
        if ($_GET["set_boost"] == "off") {
                if(isBoostActive()) {
                        shell_exec('php boost.php');
                        echo "success";
                } else echo "already_set";
        }
        else if ($_GET["set_boost"] == "on") {
                if(!isBoostActive()) {
                        shell_exec('php boost.php');
                        echo "success";
                } else echo "already_set";
        }
        else echo "fail";
} else if (isset($_GET["get_boost"])) {
        file_put_contents($logFile, date("d/m/y @ H:i") . " get_boost\n", FILE_APPEND);
        if(isBoostActive()) echo "on";
        else echo "off";
}

else echo "fail";

?>
