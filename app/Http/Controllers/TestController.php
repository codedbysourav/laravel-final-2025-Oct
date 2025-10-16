<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function fun1()
    {
        return ("This function is connected with basic route.");
    }

    public function fun2($name,$id)
    {
        echo $id;
        echo $name;
        return ("Param Route");
    }

    public function fun3($name="No Name")
    {
        echo $name;
        return ("Param Route");
    }
    public function fun4()
    {
        echo route('testRoute4');
        return ("<br>Named Route");
    }
}
