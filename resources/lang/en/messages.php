<?php


return [
	'query' 	=> [
		'no_records' 	=> 'The query in :model no records available.',
		'success' 		=> 'Records :model successfully consulted.',
		'one_record'  	=> 'Registration :id is successfully consulted.'
	],
	'error' 	=> [
		'emergency' 	=> 'The system is unusable.', //Emergency, Codigo => 600. 
        'alert'     	=> 'Act immediately, the entire system is presenting failures.', //Alert, Codigo => 550. 
        'critical'  	=> 'critical conditions, any component of the application is not available, an unexpected exception occurred.', //Critical, Codigo => 500. 
        'error'     	=> 'System error, the administrator fixes the problem.', //Error, Codigo => 400. 
        'warning'   	=> 'Unexpected events or exceptions.', //Warning, Codigo => 300. 
        'notice'    	=> 'Normal but significant events.', //Notice, Codigo => 250. 
        'info'      	=> 'Interesting events.', //Info, Codigo => 200. 
        'debug'     	=> 'A system error occurred.' //Debug, Codigo => 100. 
	],
	'save'		=> [
		'success' 		=> 'Registration :id stored correctly in :model.',
		'error' 		=> 'You can not create the record.'
	],
	'update' 	=> [
		'success' 		=> 'Registration :id updated correctly.',
		'error'  		=> 'It was not possible to edit the registry :id',
		'id_not_exist' 	=> 'The record :id does not exist.'
	],
	'delete' 	=> [
		'success'		=> 'The records :id was removed correctly',
		'id_not_exist' 	=> 'The record :id does not exist.',
		'error'			=> 'It was not possible to delete the record :id'
	],
];