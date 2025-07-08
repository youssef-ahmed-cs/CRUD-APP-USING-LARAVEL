<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class usersController extends Controller
{
    public function index(){
        $category = DB::table('users')->select('name')->get();
        return view('index' , compact('category'));
    }

    public function edit($id){
        return view('edit' , compact('id'));
    }
}
