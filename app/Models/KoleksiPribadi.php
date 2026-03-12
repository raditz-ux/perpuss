<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KoleksiPribadi extends Model
{

protected $table='koleksipribadi';

protected $primaryKey='KoleksiID';

protected $fillable=[

'UserID',
'BukuID'

];

}