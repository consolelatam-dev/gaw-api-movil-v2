<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrintDocumentos extends Model
{
   	protected $table = 'PTINT_DOCUMENTOS';

   	protected $fillable = ['cod_documento','descripcion'];

   	protected $primaryKey = 'cod_documento';
}
