<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrintDocumentos extends Model
{
   	protected $table = 'print_documentos';

   	protected $fillable = ['cod_documento','descripcion'];

   	protected $primaryKey = 'cod_documento';
}
