<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class AuthController extends Controller{
    public function login(){
        return view('auth.login');
    }

    public function send(Request $req){
        $password = trim((string)$req->query('pass', ''));
        $email = trim((string)$req->query('email', ''));

        //return view('auth.send');
        return back()->with('ok', 'usuário logado');

    }
}
