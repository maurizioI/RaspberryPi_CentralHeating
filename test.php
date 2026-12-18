<?php
$context = stream_context_create(array('http'=>array('protocol_version'=>'1.1')));

	
$datetime = new DateTime('tomorrow');
print( $datetime->format('d-m'));
	
?>
