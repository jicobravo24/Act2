<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    //Home page
    public function index()
    {
        return view('Home');
    }

    //About Page
    public function About()
    {
        return view('About');
    }

    //Contact Page
    public function Contact()
    {
        return view('Contact');
    }

    //Login Page
    public function Login()
    {
        return view('Login');
    }
}
