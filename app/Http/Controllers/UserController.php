<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
  //show register/create
  public function create()
  {
    return view('users.register');
  }

  public function store()
  {
    $formFields = request()->validate([
      'name' => 'required',
      'email' => ['required', 'email'],
      'password' => ['required', 'confirmed'],
      // 'password_confirmation'=>['required','confirmed']
    ]);

    //Hashing Password
    $formFields['password'] = bcrypt($formFields['password']);

    //Creating user
    $user = User::create($formFields);

    auth()->login($user);

    return redirect('/')->with('message', 'User Registered Successfully!');
  }


  public function login()
  {

    return view('users.login');
  }

  public function auth()
  {

    $formFields = request()->validate([
      'email' => ['required', 'email'],
      'password' => ['required'],
      //'password_confirmation'=>['required','confirmed']
    ]);

    if (auth()->attempt($formFields)) {
      request()->session()->regenerate();

      return redirect('/')->with('message', 'User Logged In Successfully!');
    }

    return back()->withErrors(['email' => 'Invalid credential!'])->onlyInput('email');
  }
  public function logout()
  {

    auth()->logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/')->with('message', 'You have been logged out!');
  }
}
