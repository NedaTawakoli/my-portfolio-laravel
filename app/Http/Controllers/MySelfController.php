<?php

namespace App\Http\Controllers;

use App\Models\mySelf;
use Illuminate\Http\Request;

class MySelfController extends Controller
{
    //
    public function index(){
       $myself = mySelf::all();
       return $myself;
    }
    public function create(Request $request){
     $request->validate([
        "name"=>"required|min:3|max:20|string",
        "lastName"=>"required|min:5|string",
        ""
     ]);
    }
}
