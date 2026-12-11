<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
        public function index(): string
    {
        return 'Lista de usuarios';
    }
 
    public function show(int $id): string
    {
        return "Usuario: $id";
    }
}
