<!DOCTYPE html><?php include("functions.php"); ?>
<html>
<head>
    <title>Smart Thermostat</title>
    <meta http-equiv="refresh" content="60" >
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Central Heating">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
    <meta name="viewport" content="initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap-3.3.5.css"/ >
    <link rel="stylesheet" href="css/bootstrap-theme.css"/ >
    <link rel="stylesheet" href="css/bootstrap-toggle.min.css"/ >
    <link rel="stylesheet" href="css/datepicker.css"/>
    <script src="js/jquery-2.0.0.min.js"></script>
    <script src="js/bootstrap-3.3.5.min.js"></script>
    <script src="js/bootstrap-toggle-3.3.5.min.js"></script>
    <!-- datepicker -->
    <script type="text/javascript" src="js/datepicker.js"></script>
    <script type="text/javascript" src="js/i18n/datepicker.it.js"></script>
    <script type="text/javascript" src="js/i18n/datepicker.en.js"></script>
    <script type="text/javascript">            
            var myHolidays;
            var holidays_ita;
            
            function saveHolidays(variableName,data){
            	//document.getElementById("demo").innerHTML = "variableName: " + variableName + " data: " + data;
                var xmlhttp = new XMLHttpRequest();
                var PageToSendTo = "save_holidays.php?";
				var VariablePlaceholder = variableName + "=";
				var UrlToSend = PageToSendTo + VariablePlaceholder + data;

                xmlhttp.open("GET", UrlToSend, true);
                xmlhttp.send();
            }
        </script>
    
</head>

<body>

	<nav id="myNavbar" class="navbar navbar-default navbar-inverse navbar-fixed-top" role="navigation">
		<div class="container">
			<div class="navbar-header">
				<a class="navbar-brand">Smart Thermostat</a>
				<a class="navbar-brand" href="/heating/settings.php">Impostazioni</a>
			</div>
			<div class="collapse navbar-collapse" id="navbarCollapse">
			</div>
		</div>
	</nav>

	<br/><br/><br/>

	<div class="container">

		<div class="row">
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Termostato:</h4></div>
				<form action="status.php">
				<div class="checkbox col-xs-6 col-sm-3 col-md-2">
				<input name="stato_termostato" type="checkbox" data-toggle="toggle" data-on="On" data-off="Off" data-onstyle="primary" data-offstyle="default" onchange="this.form.submit()" <?php if (isThermostatActive()) echo "checked" ?>>
				</div>	
				</form>
		</div>
		
		<?php
		// data initialization
		// temp = $data[0], humidity = $data[1], hindex = $data[2], status = $data[3], mode = $data[4]
		$data = getAll();
		?>
		
		<div class="row">
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Riscaldamento:</h4></div>
			<div class="col-xs-6 col-sm-3 col-md-2"><h4><span class="label <?= getHeatingColor($data[3]); ?> col-xs-12 col-md-12"><?= getHeatingStatus($data[3]); ?></span></h4></div>
			<div class="col-xs-0 col-sm-6 col-md-8"></div>
		</div>
		<div class="row">
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Modalità Manuale:</h4></div>
			<div class="col-xs-6 col-sm-3 col-md-2"><h4><span class="label <?= getBoostColor(); ?> col-xs-12 col-md-12"><?= getBoostStatus($data[4]); ?></span></h4></div>
			<div class="col-xs-0 col-sm-6 col-md-8"></div>
		</div>


		<div class="row">
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Temperatura:</h4></div>
			<div class="col-xs-6 col-sm-3 col-md-2"><h4><span class="label label-primary col-xs-12 col-md-12"><?= $data[0]; ?>&deg;C</span></h4></div>
			<div class="col-xs-0 col-sm-6 col-md-8"></div>
		</div>
		<div class="row" <?php if (!file_exists("config/show_humidity")) echo "hidden"; ?> >
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Umidità:</h4></div>
			<div class="col-xs-6 col-sm-3 col-md-2"><h4><span class="label label-primary col-xs-12 col-md-12"><?= $data[1]; ?>%</span></h4></div>
			<div class="col-xs-0 col-sm-6 col-md-8"></div>
		</div>
		<div class="row" <?php if (!file_exists("config/show_percepita")) echo "hidden"; ?> >
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Temp Percepita:</h4></div>
			<div class="col-xs-6 col-sm-3 col-md-2"><h4><span class="label label-primary col-xs-12 col-md-12"><?= $data[2]; ?>&deg;C</span></h4></div>
			<div class="col-xs-0 col-sm-6 col-md-8"></div>
		</div>
		<div class="row">
			<div class="col-xs-6 col-sm-3 col-md-2"><h4>Temp Esterna:</h4></div>
			<div class="col-xs-6 col-sm-3 col-md-2"><h4><span class="label label-primary col-xs-12 col-md-12"><?= getExtTemp(); ?>&deg;C</span></h4></div>
			<div class="col-xs-0 col-sm-6 col-md-8"></div>
		</div>
		
		<div class="row">
			<div class="col-xs-12"><br/></div>
		</div>

		<div class="row">
			<div class="col-xs-12 col-sm-6 col-md-4">
				<form action="boost.php">
				<?php

				$tempCold = getTempCold();
				// if the thermostat is off then the manual option will be disabled
				if (!isThermostatActive() or intval($data[4]) == 1)
					$disabled = "disabled";
				else	$disabled = "";

				if (isBoostActive())
				        echo ("\t<button type=\"submit\" class=\"btn-danger btn-lg btn-block btn-default\" $disabled>
						Disattiva Modalità Manuale</button>\n");
				else
				        echo ("\t<button type=\"submit\" class=\"btn-success btn-lg btn-block btn-default\" $disabled>
						Attiva Modalità Manuale</button>\n");
				?>
				</form>
			</div>
		</div>

		<div class="row hidden-xs">
			<div class="col-xs-12">
				<h3>Programmazione in uso:
					<?php if ($prog == "weekly") echo " Settimanale";
							else echo "Feriale / Festivi";
					?>
				</h3>
				
            
	
 
			</h4>Per modificare la programmazione:</h4>
			<p>1) Selezionare la temperatura desiderata dal menù a tendina<br/>
			2) Selezionare l'intervallo di accensione (1/2 ora)</p>
			
			<h4>Legenda:</h4>
			<table cellpadding="10" cellspacing="10">
			<tr>
			<td class=<?php echo (getColor(25)); ?> border: 1px solid white'>&nbsp;25°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(24)); ?> border: 1px solid white'>&nbsp;24°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(23)); ?> border: 1px solid white'>&nbsp;23°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(22)); ?> border: 1px solid white'>&nbsp;22°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(21)); ?> border: 1px solid white'>&nbsp;21°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(20)); ?> border: 1px solid white'>&nbsp;20°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(19)); ?> border: 1px solid white'>&nbsp;19°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor(18)); ?> border: 1px solid white'>&nbsp;18°&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td class=<?php echo (getColor("OFF")); ?> border: 1px solid white'>&nbsp;OFF&nbsp;</td>
			<td>&nbsp;&nbsp;</td>
			<td style="border: 2px dotted black">&nbsp;Adesso&nbsp;</td>
			</tr>
			</table>
		</div>
		
		<div class="row hidden-xs">
			<div class="col-xs-12"><br/></div>
		</div>
	
		<div class="row hidden-xs">
			<div class="col-xs-12 col-sm-6 col-md-4">
				<form action="temp.php">
					<label for="activation">Temperatura desiderata:</label>
					<select name="temperature" class="form-control" onchange="this.form.submit()">
					<?php
					        for($i=25;$i>=18;$i--)
					                if($i==$tempCold)
					                        echo ("\t\t\t\t\t\t<option selected value=\"$i\">$i&deg;C</option>\n");
					                else
					                        echo ("\t\t\t\t\t\t<option value=\"$i\">$i&deg;C</option>\n");
						if($OffTemp==$tempCold)
					        	echo ("\t\t\t\t\t\t<option selected value=\"$OffTemp\">OFF</option>\n");
					        else
					                echo ("\t\t\t\t\t\t<option value=\"$OffTemp\">OFF</option>\n"); 
					?>
					</select>
				</form>
			</div>
		</div>

		<div class="row">
			<div class="col-xs-12"><br/></div>
		</div>

		<div class="row hidden-xs">
		<table cellpadding="0" cellspacing="0">
		<?php
		
		if ($prog == "weekly")
			$dayName = array("Lun", "Mar", "Mer", "Gio", "Ven", "Sab", "Dom");
		else $dayName = array("Feriali", "Pre-Festivi", "Festivi");

		echo "\t<tr>\n\t\t\t\t<td></td>\n";

		for ($hr = 0; $hr <= 9; $hr++)
			echo "\t\t\t\t<td colspan='2' align='left' style='background:silver;border: 1px solid white' >&nbsp;&nbsp;&nbsp;&nbsp;$hr&nbsp;&nbsp;&nbsp;&nbsp;</td>";
		for ($hr = 10; $hr <= 23; $hr++)
			echo "\t\t\t\t<td colspan='2' align='left' style='background:silver;border: 1px solid white' >&nbsp;&nbsp;&nbsp;$hr&nbsp;&nbsp;&nbsp;</td>\n";
		echo "\t\t\t</tr>\n";
		
		// get temperature from the select list
		$targetTemp = getTargetTemp();
		//$now = date("N")-1 . "-" . date("G") . "-" . floor(date("i")/30)*30;
		$now = now($prog);
	
		$size = count($dayName);
		for ($dy = 0; $dy < $size; $dy++) { //dayrow loop
		  echo "\t\t\t<tr>\n\t\t\t\t<td>$dayName[$dy]&nbsp;</td>\n";
		  for ($hr = 0; $hr <= 23; $hr++) { //hour loop
		    for ($mi = 0; $mi <= 30; $mi=$mi+30) { // half hour loops
			$file = "schedule/" . $prog . "/" . $dy . "-" . $hr . "-" . $mi;
			if (file_exists($file)) {
				$readTemp = intval(file_get_contents($file));
				$color = getColor($readTemp);
				if ($readTemp < 22) $readTemp = "&nbsp;";
			}
			else {
				$color = getColor("OFF");
				$readTemp = "&nbsp;";
			}
			$current_file = $dy . "-" . $hr . "-" . $mi;
			if ($now == $current_file)
					$border = "2px dotted black";
			else	$border = "1px solid white";
			echo "\t\t\t\t<td class='$color' onclick=\"window.location='toggle.php?day=$dy&hour=$hr&min=$mi&temp=$targetTemp'\" style='cursor:pointer;border: $border'>$readTemp</td>\n";
		    }
		  }
		  echo "\t\t\t</tr>\n";
		}
		?>
		</table>
		</div>
		
		<div class="row">
			<div class="col-xs-12"> &nbsp;</div>
		</div>
				
		<div id="calendar" <?php if ($prog == "weekly") echo ("hidden") ?> >
			<div class="col-xs-12">
				<h3>Gestione Calendario</h3>
			</div>
		
		
		
                <div class="row">
                <div class="col-sm-4">
                	<div class="vt-tile">
                        <!-- DatePicker Ferie -->
                        <p>Calendario Ferie</p>
                        <div class="datepicker-here" id="dp-3"  data-language='it' data-multiple-dates="true">
                        <script type="text/javascript">
                            $('#dp-3').datepicker({
                                dateFormat: "yyyy-mm-dd",
                                
                                onSelect: function (fd) {          
                                    myHolidays = fd
                                }
                            })
                            
                            var data = <?php echo json_encode(getHolidays($MY_HOLIDAYS), JSON_HEX_TAG); ?>;
                            if (data != "") {
		                        var dates = data.split(",");
		                        var arrayDate = [];
		                        for (i = 0; i < dates.length; i++) {
		                        	arrayDate.push(new Date(dates[i]));
		                        }
                            }
                            
                            $('#dp-3').data('datepicker').selectDate(arrayDate)    
                        </script>
                    	</div>
                	</div> <!-- close div vt-title -->
                	<button onclick="saveHolidays('myHolidays',myHolidays)" class="btn-success">Salva</button> 
            	</div> <!-- close left column -->
<!--  				<div class="col-sm-4">
  						<div class="vt-tile">
		                    <!-- DatePicker Festività Nazionali ###
		                     <p>Calendario Festivi</p>
		                    <div class="datepicker-here" id="dp-festivi"  data-language='it' data-multiple-dates="true">
		                    <script type="text/javascript">
		                        $('#dp-festivi').datepicker({
		                            dateFormat: "yyyy-mm-dd",
		                            
		                            onSelect: function (fd) {          
		                                holidays_ita = fd
		                            }
		                        })
		                        
		                        var data = <?php echo json_encode(getHolidays($HOLIDAYS_ITA), JSON_HEX_TAG); ?>;
		                        if (data != "") {
				                    var dates = data.split(",");
				                    var arrayDate = [];
				                    for (i = 0; i < dates.length; i++) {
				                    	arrayDate.push(new Date(dates[i]));
				                    }
		                        }
		                        $('#dp-festivi').data('datepicker').selectDate(arrayDate)    
		                    </script>
		                	</div>
		            	</div> <!-- close div vt-title ###
	            	<button onclick="saveHolidays('holidays_ita',holidays_ita)" class="btn-success">Salva</button> 
            	</div> <!-- close right column ###
-->
                    
		
            	<div class="row">
					<div class="col-xs-12"> &nbsp;</div>
				</div>
				
        	</div>
		<p id="demo"></p>
		</div> <!-- close calendar -->


		<div class="panel panel-default">
			<div class="panel-body">
<?php
$file = file("schedule/log");
$file = array_reverse($file);

if (sizeOf($file) > 10)
        $size = 10;
else
        $size = sizeOf($file);

for ($i = 0; $i < $size; $i++)
    echo $file[$i]."<br />";

?>
			</div>
		</div>


	</div> <!-- close hidden div -->

</body>
</html>
