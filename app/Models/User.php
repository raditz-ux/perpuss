<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

protected $table = 'user';   // penting

protected $primaryKey = 'UserID';

protected $fillable = [

'Username',
'Password',
'Email',
'NamaLengkap',
'Alamat',
'role'

];

protected $hidden = [
'Password'
];

public function getAuthPassword()
{
return $this->Password;
}

}