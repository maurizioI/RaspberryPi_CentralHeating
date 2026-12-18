<!DOCTYPE html><?php include("config.php"); ?>

<?php $DEBUG = true; ?>	

<html>
<head>
    <title>Impostazioni</title>
    <meta http-equiv="refresh" content="60" >
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Central Heating">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
    <meta name="viewport" content="initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap-3.3.5.css"/ >
    <link rel="stylesheet" href="css/bootstrap-theme.css"/ >
    <link rel="stylesheet" href="css/bootstrap-toggle.min.css"/ >
    
</head>

<body>

	<nav id="myNavbar" class="navbar navbar-default navbar-inverse navbar-fixed-top" role="navigation">
		<div class="container">
			<div class="navbar-header">
				<a class="navbar-brand" href="/heating/index.php">Smart Thermostat</a>
				<a class="navbar-brand">Impostazioni</a>
			</div>
			<div class="collapse navbar-collapse" id="navbarCollapse">
			</div>
		</div>
	</nav>


	<br/><br/><br/>

	<div class="container">
	<br/>
	<iframe width="0" height="0" border="0" name="dummyframe" id="dummyframe" hidden></iframe>			
	<form class = "form-horizontal" role = "form" method="post" action="save_settings.php"
		<?php if(!$DEBUG) echo 'target="dummyframe"' ?>	
		autocomplete="off" onsubmit="showConfirmation()" id=myform>
   
	<div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Programmazione</label>
	<div class="radio col-xs-3 col-sm-3 col-md-2">
  		<label class="radio"><input type="radio" name="switch_prog" value="opt_weekly"
  			<?php if ($prog == "weekly") echo "checked"; ?> >Settimanale</label>
  		<label class="radio"><input type="radio" name="switch_prog" value="opt_holidays"
  			<?php if ($prog == "holidays") echo "checked"; ?> >Feriale/Festivi</label>
	</div>
   </div>   

	<div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Durata Modalita' Manuale (minuti)</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "boost_time" placeholder = <?php echo $boostTime; ?> >
      </div>
   </div>
   
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Temperatura MAX Modalita' Manuale</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "boost_temp" placeholder = <?php echo $boostTemp; ?> >
      </div>
   </div>
   
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Temperatura OFF</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "off_temp" placeholder = <?php echo $OffTemp; ?> >
      </div>
   </div>  

	<div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Temperatura Isteresi</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "hysteresis" placeholder = <?php echo $hysteresis; ?> >
      </div>
   </div>
   
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Temperatura da usare</label>
		
	<div class="radio col-xs-3 col-sm-3 col-md-2">
  		<label class="radio"><input type="radio" name="switch_mode" value="opt_nominal" 
  			<?php if ($temp_to_use == "nominal") echo "checked"; ?>	>Nominale</label>
  		<label class="radio"><input type="radio" name="switch_mode" value="opt_percepita"
  			<?php if ($temp_to_use == "percepita") echo "checked"; ?> >Percepita</label>
	</div>
   </div>  
 
 	<div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Campi da Visualizzare</label>
		
	<div class="checkbox col-xs-3 col-sm-3 col-md-2">
  		<label class="checkbox"><input type="checkbox" name="humidity" value="humidity" 
  			<?php if (file_exists("config/show_humidity")) echo "checked"; ?> >Umidità</label>
  		<label class="checkbox"><input type="checkbox" name="percepita" value="percepita"
  			<?php if (file_exists("config/show_percepita")) echo "checked"; ?> >Temp. Percepita</label>
	</div>
   </div>  

   <h3>Avanzate</h3>
   
   <!--Shelly caldaia address  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Indirizzo Shelly caldaia</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "shelly_address" placeholder = "<?php echo htmlspecialchars($shelly_address); ?>" >
      </div>
   </div>  
   
   <!--emoncms address  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms address</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emoncms_address" placeholder = <?php echo $emoncms_address; ?> >
      </div>
   </div>  
   
   <!--emoncms read apikey  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms read apikey</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emon_read_apikey" placeholder = <?php echo $emon_read_apikey; ?> >
      </div>
   </div>  
   
   <!--emoncms write apikey  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms write apikey</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emon_write_apikey" placeholder = <?php echo $emon_write_apikey; ?> >
      </div>
   </div>  
   
   <!--emoncms temperature feed ID  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms ID temperature feed</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emon_temperature_feed_ID" placeholder = <?php echo $emon_temperature_feed_ID; ?> >
      </div>
   </div>  
   
      <!--emoncms humidity feed ID  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms ID humidity feed</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emon_humidity_feed_ID" placeholder = <?php echo $emon_humidity_feed_ID; ?> >
      </div>
   </div>  
   
	<!--emoncms hindex feed ID  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms ID hindex feed</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emon_hindex_feed_ID" placeholder = <?php echo $emon_hindex_feed_ID; ?> >
      </div>
   </div>  
   
   	<!--emoncms boiler feed ID  --> 
   <div class = "form-group">
      <label class = "col-xs-6 col-sm-3 col-md-3 control-label">Emoncms ID boiler feed</label>
		
      <div class = "col-xs-3 col-sm-3 col-md-2">
         <input type = "text" class = "form-control" name = "emon_boiler_feed_ID" placeholder = <?php echo $emon_boiler_feed_ID; ?> >
      </div>
   </div>  
   
   
   <div class = "form-group">
      <div class = "col-sm-offset-2 col-sm-10">
         <button type = "submit" class = "btn btn-success" id="submit_button">Salva</button>
      </div>
   </div>
	
</form>

	</div>
<script>
function showConfirmation() {
    document.getElementById("submit_button").innerHTML = "Impostazioni salvate!";
}
</script>
</body>
</html>