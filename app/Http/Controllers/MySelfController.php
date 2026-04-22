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
}
