<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserParents extends Model
{

    protected $table = 'user_parents';

    protected $fillable = [
        'user_id',
        'parent_id',
        'parentesco',
        'es_encargado',
        'observaciones',
    ];

    protected $primaryKey = 'user_id, parent_id';

    protected $appends = [
        'relationship'
    ];

    public $incrementing = false;

    public function parent(){
        return $this->hasOne('App\User','id','parent_id');
    }

    public function student(){
        return $this->hasOne('App\User','id','user_id');
    }

    public function getRelationshipAttribute(){
        switch($this->parentesco){
            case 1:
                return 'Padre';
            break;
            case 2:
                return 'Madre';
            break;
            case 3:
                return 'Hermano(a)';
            break;
            case 4:
                return 'Tio(a)';
            break;
            case 5:
                return 'Primo(a)';
            break;
            case 6:
                return 'Abuelo(a)';
            break;
            case 7:
                return 'Tutor(a)';
            break;
            default:
                return 'N/D';
        }
    }

    public function isMother(){
        return $this->parentesco === 1;
    }

    public function isFather(){
        return $this->parentesco === 2;
    }
}
