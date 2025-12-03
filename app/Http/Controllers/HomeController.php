<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Welcome to Laravel',
            'message' => 'Your perfect Laravel application is ready!',
            'features' => [
                'Modern PHP Framework',
                'Elegant Syntax',
                'Powerful ORM',
                'Built-in Testing',
                'Rich Ecosystem'
            ]
        ];
        
        return view('home', $data);
    }
}