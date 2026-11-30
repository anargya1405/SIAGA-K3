<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Asset extends Model {
    protected $guarded=[];
    public function supplies(){return $this->hasMany(Supply::class);}
    public function entries(){return $this->hasMany(Entry::class);}
}