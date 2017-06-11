<?php


return [
	'query' 	=> [
		'no_records' 	=> 'La consulta en :model no tiene registros disponibles.',
		'success' 		=> 'Registros del :model consultados exitosamente.',
		'one_record'  	=> 'El registro :id se consulto con éxito.'
	],
	'error' 	=> [
		'emergency' 	=> 'El sistema es inutilizable.', //Emergency, Codigo => 600. 
        'alert'     	=> 'Actuar inmediatamente, todo el sistema esta presentando fallas.', //Alert, Codigo => 550. 
        'critical'  	=> 'Condiciones criticas, algun componente de la aplicación no esta dispnible, ocurrio una excepcion inesperada.', //Critical, Codigo => 500. 
        'error'     	=> 'Error en el sistema, el administrador solucionara el problema.', //Error, Codigo => 400. 
        'warning'   	=> 'Acontecimientos o excepciones inesperada.', //Warning, Codigo => 300. 
        'notice'    	=> 'Eventos normales pero significativos.', //Notice, Codigo => 250. 
        'info'      	=> 'Acontecimientos interesantes.', //Info, Codigo => 200. 
        'debug'     	=> 'Ocurrio un error del sistema.' //Debug, Codigo => 100. 
	],
	'save'		=> [
		'success' 		=> 'El registro :id se almaceno correctamente en :model.',
		'error' 		=> 'No fue posible crear el registro.'
	],
	'update' 	=> [
		'success' 		=> 'El registro :id se actualizó correctamente.',
		'error'  		=> 'No fue posible editar el registro :id',
		'id_not_exist' 	=> 'El registro :id no existe.'
	],
	'delete' 	=> [
		'success'		=> 'El registro :id se elimino correctamente',
		'id_not_exist' 	=> 'El registro :id no existe.',
		'error'			=> 'No fue posible eliminar el registro :id'
	],
];