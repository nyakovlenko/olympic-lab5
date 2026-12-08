<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
class RegisteredUserController extends Controller {
 public function create(){return view('auth.register');}
 public function store(Request $request){
  $data=$request->validate(['name'=>'required|string|max:255','username'=>'required|alpha_dash:ascii|max:40|unique:users,username','email'=>'required|string|lowercase|email|max:255|unique:users,email','password'=>['required','confirmed',Password::defaults()]]);
  $user=User::create($data); event(new Registered($user)); Auth::login($user); $request->session()->regenerate();
  return redirect()->route('dashboard');
 }
}
