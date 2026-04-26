<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function first_code()
    {
        return "Welcome To Tuwaiq Academy";
    }
public function products()
    {
        return view("products");
    }
    public function items()
    {
        return view("items");
    }
public function add ($num1,$num2)
    {
        $add = $num1 + $num2;
         return "The sum of " . $num1 . " and " . $num2 . " is " . $add;
    }
   public function print_data ($name,$id)
   {
    return "Welcome " . $name . " Your id is " . $id;
   }
   public function Student_data ($name,$phone,$bus_no)
   {
    return "Welcome " . $name . " Your phone number is " . $phone . " Your bus number is " . $bus_no;
   }
   public function cmp()
   {
    $name="طويق";
    $year=2019;
    return view ('company')
    ->with('companyName', $name)
    ->with('companyYear', $year);
   }
   public function my_depts()
   {
    $depts1 = "IT";
    $depts2 = "HR";
    $depts3 = "Finance";
    $depts4 = "Marketing";
    $count="15";
    return view('depts',compact('depts1','depts2','depts3','depts4','count'));
   }
   public function show($id)
   {
    return "The id is " . $id;
   }
}



