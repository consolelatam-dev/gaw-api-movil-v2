<?php

namespace App\Traits;

use App\LogFicha;
use Auth;

trait LogFichaStoreTrait{
    public function setLog($data){
        return \DB::transaction( function() use ($data){
            $log = LogFicha::create([
                'ficha_inscripcion_id' => $data['id'],
                'user_id' => Auth::user()->id,
                'description' => $data['description'],
                'file' => null,
                'system' => $data['system']
            ]);

            if(!$log){
                throw new \Exception("No se registro el log.");
            }
    	});
    }
}