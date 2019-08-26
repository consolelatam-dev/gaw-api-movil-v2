<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Facades\DocumentTypes;

class PrintDocumentos extends Model
{
   	protected $table = 'print_documentos';

   	protected $fillable = ['cod_documento','descripcion'];

	protected $primaryKey = 'cod_documento';
	   
	public $incrementing = false;
	
}
