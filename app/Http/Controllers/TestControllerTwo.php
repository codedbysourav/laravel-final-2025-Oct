<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestControllerTwo extends Controller
{
    public function testTwo(Request $req)
    {
        echo $req->id;
        echo $req->name;

        print_r($req->all());
    }

    
    


}