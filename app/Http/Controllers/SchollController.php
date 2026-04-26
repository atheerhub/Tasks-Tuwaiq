<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SchollController extends Controller
{
    public function StudentInfo($name,$age,$degree)
    {
        return ("Name is"   .$name .   "Age is"    .$age.  "Grade is"   .$degree);
    }
}
