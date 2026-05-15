<?php


namespace App\Http\Controllers;


use App\Http\Controllers\Controller;


use Illuminate\Http\Request;


class HomeController extends Controller
{
public function index()
{
return view('home', ['active' => 'home']);
}


public function library()
{
return view('home', ['active' => 'library']);
}


public function learn()
{
return view('home', ['active' => 'learn']);
}


public function about()
{
return view('home', ['active' => 'about']);
}
}