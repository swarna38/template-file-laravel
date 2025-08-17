<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homeController extends Controller
{
    public function index(){
        $label = "<h1 style='color:red;'>user inforfation</h1>";
         $users = [

             [
                'name' => 'user1',
                'email' => 'user1@gmail.com',
                'contact' => '01741099443',
                'role' => 'admin',
                'status' => 'active'
            ],
            [
                'name' => 'user2',
                'email' => 'user2@gmail.com',
                'contact' => '01742099443',
                'role' => 'general',
                'status' => 'active'
            ],
            [
                'name' => 'user3',
                'email' => 'user3@gmail.com',
                'contact' => '0174099443',
                'role' => 'general',
                'status' => 'active'
            ],
            [
                'name' => 'user4',
                'email' => 'user4@gmail.com',
                'contact' => '0173099443',
                'role' => 'operator',
                'status' => 'inactive'
            ]

        ];

        // return view('general.welcome', ['user' => $users]);
        return view('general.welcome', compact('users', 'label'));
    }
}
