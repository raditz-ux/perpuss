<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

public function loginForm()
{
return view('auth.login');
}

public function registerForm()
{
return view('auth.register');
}

public function login(Request $request)
{

$data = [

'Username' => $request->Username,
'password' => $request->Password

];

if(Auth::attempt($data)){

$user = Auth::user();

if($user->role == 'administrator'){
return redirect('/admin/dashboard');
}

if($user->role == 'petugas'){
return redirect('/petugas/dashboard');
}

if($user->role == 'peminjam'){
return redirect('/peminjam/dashboard');
}

}

return back()->with('error','Login gagal');

}

public function register(Request $request)
{

User::create([

'Username'=>$request->Username,
'Password'=>Hash::make($request->Password),
'Email'=>$request->Email,
'NamaLengkap'=>$request->NamaLengkap,
'Alamat'=>$request->Alamat,
'role'=>$request->role

]);

return redirect('/login');

}

public function logout()
{

Auth::logout();

return redirect('/login');

}

}